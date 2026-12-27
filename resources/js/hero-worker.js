// Keychain scene (three and rapier). Runs in a module worker on an OffscreenCanvas where
// supported, otherwise on the main thread via createScene. Only the worker entry at the
// bottom touches worker globals; createScene reads no document or window state.

import gsap from 'gsap';

export async function createScene(canvas, env) {
  const [THREE, { RoomEnvironment }, { RoundedBoxGeometry }, { FontLoader }, { TextGeometry }, RAPIER, fontData] = await Promise.all([
    import('three'),
    import('three/examples/jsm/environments/RoomEnvironment.js'),
    import('three/examples/jsm/geometries/RoundedBoxGeometry.js'),
    import('three/examples/jsm/loaders/FontLoader.js'),
    import('three/examples/jsm/geometries/TextGeometry.js'),
    import('@dimforge/rapier3d-compat').then(m => m.default),
    import('three/examples/fonts/helvetiker_bold.typeface.json')
  ]);

  const reducedMotion = env.reducedMotion;
  const size = { w: env.width, h: env.height, head: env.head };
  const frames = env.frames;

  const renderer = new THREE.WebGLRenderer({
    canvas,
    antialias: true,
    alpha: true,
    preserveDrawingBuffer: true
  });
  renderer.setPixelRatio(Math.min(env.dpr || 1, 1.5));
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  // Set once the scene is built. Only reduced motion uses it: the still frame is re-rendered on resize and theme change.
  let renderStill = null;
  let isDark = env.isDark;
  const syncClearColor = () => {
    renderer.setClearColor(isDark ? 0x111520 : 0xe3e9f2, 0);
  };
  syncClearColor();

  const scene = new THREE.Scene();
  const pmrem = new THREE.PMREMGenerator(renderer);
  scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
  scene.environmentIntensity = 1.05;

  const rimTarget = new THREE.Object3D();
  rimTarget.position.set(0, 2.2, 0);
  scene.add(rimTarget);

  const rimLight = new THREE.DirectionalLight(0xffffff, 1.6);
  rimLight.position.set(-29, -14.8, -35);
  rimLight.target = rimTarget;
  scene.add(rimLight);

  const keyLight = new THREE.DirectionalLight(0xffffff, 1.1);
  keyLight.position.set(6, 10, 12);
  scene.add(keyLight);

  const cameraRig = new THREE.Group();
  const startCamY = reducedMotion ? 0 : -4;
  cameraRig.position.set(0, startCamY, 10);
  scene.add(cameraRig);

  const camera = new THREE.PerspectiveCamera(35, 1, 0.1, 500);
  cameraRig.add(camera);

  // Keychain extents at rest (world units): ring top about 3.74, key bottom about 0.5, sideways swing about 0.8 either side.
  const restBox = new THREE.Box3(new THREE.Vector3(-0.8, 0.5, -0.4), new THREE.Vector3(0.8, 3.74, 0.4));
  const restCenter = restBox.getCenter(new THREE.Vector3());
  const restSize = restBox.getSize(new THREE.Vector3());
  const FIT_MARGIN = 1.08;

  // The canvas is CANVAS_SCALE times the fitted box, plus size.head above it, so swinging and dropping parts are
  // not clipped. The fitted box keeps its old framing: the view is widened to a full frame around the box centre,
  // and the canvas shows the part of that frame it covers.
  const CANVAS_SCALE = 1.5;
  const BASE_FOV = 35;
  // Side walls for the charms (set up with the physics world), placed on the left and right edges of the view.
  const WALL_HALF = 1;
  let walls = null;
  let viewTanX = 0;

  function placeWalls() {
    if (!walls || !viewTanX) return;
    const angle = Math.atan(viewTanX);
    const camZ = camera.position.z + cameraRig.position.z;
    walls.forEach((wall, i) => {
      const side = i ? 1 : -1;
      wall.setTranslation({
        x: restCenter.x + side * (camZ * viewTanX + WALL_HALF * Math.cos(angle)),
        y: restCenter.y,
        z: WALL_HALF * Math.sin(angle)
      });
      wall.setRotation({ x: 0, y: Math.sin((-side * angle) / 2), z: 0, w: Math.cos((-side * angle) / 2) });
    });
  }

  function resizeRenderer() {
    const w = size.w;
    const h = size.h;
    if (!w || !h) return;
    renderer.setSize(w, h, false);
    const boxH = (h - size.head) / CANVAS_SCALE;
    const aspect = w / boxH;
    camera.fov = BASE_FOV;
    camera.aspect = aspect;
    // Centre on the whole keychain and back off just far enough that its height and width both fit, plus margin.
    const tanHalfFov = Math.tan((BASE_FOV * Math.PI) / 360);
    const distH = (restSize.y / 2) * FIT_MARGIN / tanHalfFov;
    const distW = (restSize.x / 2) * FIT_MARGIN / (tanHalfFov * aspect);
    const dist = Math.max(distH, distW);
    camera.position.set(restCenter.x, restCenter.y, restCenter.z + dist - cameraRig.position.z);
    // The full frame is centred on the optical axis and reaches the further canvas edge. Scaling tan(fov/2) by
    // frameH / boxH keeps pixels per world unit equal to the old box, and the view offset puts the axis at the old
    // box centre.
    const axisY = size.head + boxH / 2;
    const frameH = 2 * Math.max(axisY, h - axisY);
    camera.fov = (2 * Math.atan(tanHalfFov * (frameH / boxH)) * 180) / Math.PI;
    camera.aspect = w / frameH;
    camera.setViewOffset(w, frameH, 0, frameH / 2 - axisY, w, h);
    viewTanX = (tanHalfFov * w) / boxH;
    placeWalls();
  }
  resizeRenderer();

  await RAPIER.init();
  const world = new RAPIER.World({ x: 0, y: -9.81, z: 0 });
  world.timestep = 1 / 60;

  const grp = (memberBits, filterBits) => ((memberBits & 0xffff) << 16) | (filterBits & 0xffff);
  const G_NONE = 0;
  const G_TAGS = 1 << 1;
  const G_CHAIN = 1 << 2;

  walls = [0, 1].map(() => world.createCollider(
    RAPIER.ColliderDesc.cuboid(WALL_HALF, 20, 20).setCollisionGroups(grp(G_TAGS, G_TAGS))
  ));
  placeWalls();

  const steelMat = new THREE.MeshStandardMaterial({
    color: 0xa9afba,
    metalness: 1,
    roughness: 0.2
  });

  const loopSteelMat = new THREE.MeshStandardMaterial({
    color: 0xcfd3da,
    metalness: 1,
    roughness: 0.18
  });

  const keyChainMat = new THREE.MeshPhysicalMaterial({
    color: 0x64748b,
    metalness: 0.85,
    roughness: 0.28,
    clearcoat: 0.5
  });

  const mainRing = new THREE.Mesh(new THREE.TorusGeometry(0.5, 0.04, 24, 64), steelMat);
  mainRing.position.set(0, 3.2, 0);
  scene.add(mainRing);

  function makeLoop(r = 0.075, tube = 0.0225, mat = loopSteelMat) {
    const m = new THREE.Mesh(new THREE.TorusGeometry(r, tube, 16, 36), mat);
    m.rotation.y = Math.PI / 2;
    return m;
  }

  function makeHoloTexture() {
    const c = typeof document === 'undefined' ? new OffscreenCanvas(256, 320) : document.createElement('canvas');
    c.width = 256;
    c.height = 320;
    const ctx = c.getContext('2d');
    const g = ctx.createLinearGradient(0, 0, 256, 320);
    ['#b8f1ff', '#c9b8ff', '#ffc2ec', '#fff1b8', '#b8ffd9', '#9fc4ff', '#e2b8ff'].forEach((col, idx, arr) => {
      g.addColorStop(idx / (arr.length - 1), col);
    });
    ctx.fillStyle = g;
    ctx.fillRect(0, 0, 256, 320);
    for (let i = 0; i < 26; i++) {
      ctx.save();
      ctx.globalAlpha = 0.18;
      ctx.fillStyle = i % 2 === 0 ? '#ffffff' : '#8fa0ff';
      ctx.beginPath();
      ctx.ellipse(
        Math.random() * 256,
        Math.random() * 320,
        14 + Math.random() * 34,
        6 + Math.random() * 18,
        Math.random() * Math.PI,
        0,
        Math.PI * 2
      );
      ctx.fill();
      ctx.restore();
    }
    const tex = new THREE.CanvasTexture(c);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
  }

  const font = new FontLoader().parse(fontData.default);

  // Charm 1: Architectural Apartment Tower
  function buildApartmentTower() {
    const g = new THREE.Group();

    // Main frosted glass tower
    const tower = new THREE.Mesh(
      new RoundedBoxGeometry(0.56, 0.96, 0.34, 4, 0.045),
      new THREE.MeshPhysicalMaterial({
        color: 0xdbe6ff,
        roughness: 0.12,
        transmission: 0.85,
        thickness: 0.4,
        ior: 1.45,
        iridescence: 0.85,
        iridescenceIOR: 1.6,
        iridescenceThicknessRange: [180, 720],
        clearcoat: 1,
        clearcoatRoughness: 0.06
      })
    );
    g.add(tower);

    // Stepped architectural crown
    const crown = new THREE.Mesh(
      new RoundedBoxGeometry(0.4, 0.16, 0.24, 3, 0.03),
      new THREE.MeshPhysicalMaterial({
        color: 0x1e293b,
        metalness: 0.7,
        roughness: 0.22,
        clearcoat: 0.8
      })
    );
    crown.position.y = 0.52;
    g.add(crown);

    // Warm lit apartment windows grid (front & back)
    const winMat = new THREE.MeshPhysicalMaterial({
      color: 0xfbbf24,
      emissive: 0xf59e0b,
      emissiveIntensity: 0.55,
      roughness: 0.18,
      clearcoat: 1
    });
    const winGeo = new RoundedBoxGeometry(0.085, 0.095, 0.03, 2, 0.01);
    for (let row = 0; row < 4; row++) {
      for (let col = 0; col < 3; col++) {
        const x = (col - 1) * 0.145;
        const y = 0.28 - row * 0.18;
        const wFront = new THREE.Mesh(winGeo, winMat);
        wFront.position.set(x, y, 0.172);
        g.add(wFront);
        const wBack = new THREE.Mesh(winGeo, winMat);
        wBack.position.set(x, y, -0.172);
        g.add(wBack);
      }
    }

    // Lobby entrance
    const lobby = new THREE.Mesh(
      new RoundedBoxGeometry(0.16, 0.14, 0.36, 2, 0.02),
      new THREE.MeshPhysicalMaterial({ color: 0x0f172a, metalness: 0.5, roughness: 0.25 })
    );
    lobby.position.y = -0.41;
    g.add(lobby);

    const loop = makeLoop();
    loop.position.y = 0.66;
    g.add(loop);
    return g;
  }

  // Charm 2: Cobalt Smart Key Fob (on bead strand)
  function buildKeyFob() {
    const g = new THREE.Group();
    const beadMat = new THREE.MeshPhysicalMaterial({
      color: 0x1430e0,
      roughness: 0.12,
      clearcoat: 1,
      clearcoatRoughness: 0.04
    });

    const body = new THREE.Mesh(
      new RoundedBoxGeometry(0.32, 0.48, 0.12, 5, 0.06),
      beadMat
    );
    body.position.y = -0.18;
    g.add(body);

    const sensorRing = new THREE.Mesh(
      new THREE.TorusGeometry(0.085, 0.018, 16, 36),
      new THREE.MeshPhysicalMaterial({
        color: 0xe2e8f0,
        metalness: 0.95,
        roughness: 0.14,
        clearcoat: 0.6
      })
    );
    sensorRing.position.set(0, -0.22, 0.062);
    g.add(sensorRing);

    const led = new THREE.Mesh(
      new THREE.SphereGeometry(0.026, 16, 16),
      new THREE.MeshPhysicalMaterial({
        color: 0xff5512,
        emissive: 0xff5512,
        emissiveIntensity: 0.6,
        roughness: 0.15
      })
    );
    led.position.set(0, -0.05, 0.062);
    g.add(led);

    const topBead = new THREE.Mesh(new THREE.SphereGeometry(0.075, 24, 24), beadMat);
    topBead.position.y = 0.08;
    g.add(topBead);

    return { group: g, beadMat };
  }

  // Charm 3: Pearlescent Sculpted 3D House Emblem
  function buildHouseEmblem() {
    const g = new THREE.Group();
    const hs = new THREE.Shape();
    hs.moveTo(0, 0.46);
    hs.lineTo(0.46, 0.08);
    hs.lineTo(0.36, 0.08);
    hs.lineTo(0.36, -0.36);
    hs.lineTo(-0.36, -0.36);
    hs.lineTo(-0.36, 0.08);
    hs.lineTo(-0.46, 0.08);
    hs.closePath();

    const houseGeo = new THREE.ExtrudeGeometry(hs, {
      depth: 0.18,
      bevelEnabled: true,
      bevelThickness: 0.045,
      bevelSize: 0.04,
      bevelSegments: 5
    });
    houseGeo.center();

    const houseMesh = new THREE.Mesh(
      houseGeo,
      new THREE.MeshPhysicalMaterial({
        color: 0xf7f4f2,
        metalness: 0.05,
        roughness: 0.22,
        iridescence: 0.9,
        iridescenceIOR: 1.38,
        iridescenceThicknessRange: [280, 720],
        sheen: 1,
        sheenColor: new THREE.Color(0xffe6f6),
        sheenRoughness: 0.35,
        clearcoat: 1,
        clearcoatRoughness: 0.1
      })
    );
    g.add(houseMesh);

    // Architectural door & skylight accent
    const door = new THREE.Mesh(
      new RoundedBoxGeometry(0.16, 0.26, 0.29, 3, 0.03),
      new THREE.MeshPhysicalMaterial({
        color: 0x1e293b,
        metalness: 0.55,
        roughness: 0.24,
        clearcoat: 0.8
      })
    );
    door.position.set(0, -0.22, 0);
    g.add(door);

    const loop = makeLoop();
    loop.position.y = 0.54;
    g.add(loop);
    return g;
  }

  // Charm 4: Glossy Tangerine Rent Coin / Medallion
  function buildRentCoin() {
    const g = new THREE.Group();
    const coinMat = new THREE.MeshPhysicalMaterial({
      color: 0xff5512,
      roughness: 0.2,
      clearcoat: 1,
      clearcoatRoughness: 0.05
    });
    const disc = new THREE.Mesh(
      new THREE.CylinderGeometry(0.42, 0.42, 0.11, 48),
      coinMat
    );
    disc.rotation.x = Math.PI / 2;
    g.add(disc);

    const rim = new THREE.Mesh(
      new THREE.TorusGeometry(0.41, 0.032, 18, 48),
      new THREE.MeshPhysicalMaterial({
        color: 0xf6c959,
        metalness: 0.9,
        roughness: 0.18,
        clearcoat: 0.7
      })
    );
    g.add(rim);

    const dollarGeo = new TextGeometry('Rs', {
      font,
      size: 0.48,
      depth: 0.04,
      curveSegments: 10,
      bevelEnabled: true,
      bevelThickness: 0.02,
      bevelSize: 0.015,
      bevelSegments: 4
    });
    dollarGeo.center();
    const dollarMat = new THREE.MeshPhysicalMaterial({
      color: 0xffffff,
      roughness: 0.12,
      clearcoat: 1
    });
    const dFront = new THREE.Mesh(dollarGeo, dollarMat);
    dFront.position.z = 0.065;
    g.add(dFront);

    const dBack = new THREE.Mesh(dollarGeo, dollarMat);
    dBack.rotation.y = Math.PI;
    dBack.position.z = -0.065;
    g.add(dBack);

    const loop = makeLoop();
    loop.position.y = 0.51;
    g.add(loop);
    return g;
  }

  function buildHouseKey() {
    const g = new THREE.Group();
    const s = new THREE.Shape();
    s.absarc(0, 0.36, 0.21, -0.32 * Math.PI, 1.32 * Math.PI, false);
    s.lineTo(-0.06, 0.12);
    s.lineTo(-0.06, -0.62);
    s.lineTo(0.01, -0.7);
    s.lineTo(0.06, -0.66);
    const teeth = [
      [0.11, -0.6], [0.065, -0.52], [0.11, -0.45], [0.065, -0.37],
      [0.11, -0.3], [0.065, -0.22], [0.11, -0.14]
    ];
    teeth.forEach(([tx, ty]) => s.lineTo(tx, ty));
    s.lineTo(0.06, -0.08);
    s.lineTo(0.06, 0.12);
    s.closePath();

    const hole = new THREE.Path();
    hole.absarc(0, 0.44, 0.055, 0, Math.PI * 2, true);
    s.holes.push(hole);

    const geo = new THREE.ExtrudeGeometry(s, {
      depth: 0.045,
      bevelEnabled: true,
      bevelThickness: 0.012,
      bevelSize: 0.012,
      bevelSegments: 3,
      curveSegments: 28
    });
    geo.translate(0, 0.065, -0.0225);

    const keyMesh = new THREE.Mesh(
      geo,
      new THREE.MeshPhysicalMaterial({
        color: 0xe4e6ea,
        metalness: 1,
        roughness: 0.16,
        clearcoat: 0.4
      })
    );
    g.add(keyMesh);

    const loop = makeLoop(0.085, 0.026, keyChainMat);
    loop.position.y = 0.69;
    g.add(loop);
    return g;
  }

  const { group: fobCharmGroup, beadMat } = buildKeyFob();
  const charmSpecs = [
    { theta: -50, phi: -64, z: -0.2, shape: 'box', hx: 0.3, hy: 0.52, hz: 0.2, density: 1.4, offset: 0.72, links: 8, L: 0.06, twist: true, mesh: buildApartmentTower() },
    { theta: -18, phi: -16, z: 0.4,  shape: 'box', hx: 0.18, hy: 0.26, hz: 0.08, density: 16, offset: 0.22, links: 9, L: 0.135, twist: false, mesh: fobCharmGroup },
    { theta: 14,  phi: 10,  z: 0.8,  shape: 'box', hx: 0.48, hy: 0.48, hz: 0.16, density: 1.4, offset: 0.6, links: 9, L: 0.06, twist: true, mesh: buildHouseEmblem() },
    { theta: 40,  phi: 46,  z: 0.15, shape: 'box', hx: 0.44, hy: 0.44, hz: 0.1, density: 1.6, offset: 0.58, links: 10, L: 0.06, twist: true, mesh: buildRentCoin() },
    { theta: 72,  phi: 76,  z: 0.35, shape: 'box', hx: 0.22, hy: 0.64, hz: 0.05, density: 4, offset: 0.76, links: 13, L: 0.068, twist: true, mesh: buildHouseKey() }
  ];

  const metalLinkGeo = new THREE.TorusGeometry(0.062, 0.02, 10, 22);
  metalLinkGeo.scale(1, 1.5, 1);
  const beadLinkGeo = new THREE.SphereGeometry(0.068, 18, 18);

  const startRingGeo = new THREE.TorusGeometry(0.12, 0.0144, 10, 28);
  startRingGeo.rotateY(Math.PI / 2);
  const endRingGeo = new THREE.TorusGeometry(0.08, 0.012, 10, 24);
  endRingGeo.rotateY(Math.PI / 2);

  const allBodies = [];
  const charmBodies = [];
  const chains = [];

  charmSpecs.forEach((spec, specIdx) => {
    const chainSteelMat = specIdx === 4 ? keyChainMat : steelMat;
    const rad = ((spec.theta - 90) * Math.PI) / 180;
    const base = {
      x: 0.5 * Math.cos(rad),
      y: 3.2 + 0.5 * Math.sin(rad),
      z: 0
    };

    const anchor = world.createRigidBody(RAPIER.RigidBodyDesc.fixed().setTranslation(base.x, base.y, 0));

    const startRingBody = world.createRigidBody(
      RAPIER.RigidBodyDesc.dynamic()
        .setTranslation(base.x, base.y, 0)
        .setLinearDamping(2.3)
        .setAngularDamping(2.9)
    );
    world.createCollider(
      RAPIER.ColliderDesc.cuboid(0.12 * 0.12, 0.12, 0.12)
        .setDensity(5)
        .setCollisionGroups(grp(G_CHAIN, G_TAGS | G_CHAIN)),
      startRingBody
    );
    world.createImpulseJoint(
      RAPIER.JointData.spherical({ x: 0, y: 0, z: 0 }, { x: 0, y: 0, z: 0 }),
      anchor,
      startRingBody,
      true
    );
    const startRingMesh = new THREE.Mesh(startRingGeo, chainSteelMat);
    startRingMesh.frustumCulled = false;
    scene.add(startRingMesh);
    allBodies.push(startRingBody);

    const linkBodies = [];
    let prevBody = startRingBody;
    for (let i = 0; i < spec.links; i++) {
      const lb = world.createRigidBody(
        RAPIER.RigidBodyDesc.dynamic()
          .setTranslation(base.x + 0.5, base.y, 0)
          .setLinearDamping(2.3)
          .setAngularDamping(2.9)
      );
      world.createCollider(
        RAPIER.ColliderDesc.ball(0.1)
          .setDensity(1)
          .setCollisionGroups(grp(G_CHAIN, G_NONE)),
        lb
      );
      if (i === 0) {
        world.createImpulseJoint(
          RAPIER.JointData.spherical({ x: 0, y: -0.12, z: 0 }, { x: 0, y: 0, z: 0 }),
          prevBody,
          lb,
          true
        );
      } else {
        world.createImpulseJoint(
          RAPIER.JointData.rope(spec.L, { x: 0, y: 0, z: 0 }, { x: 0, y: 0, z: 0 }),
          prevBody,
          lb,
          true
        );
      }
      linkBodies.push(lb);
      allBodies.push(lb);
      prevBody = lb;
    }

    const endRingBody = world.createRigidBody(
      RAPIER.RigidBodyDesc.dynamic()
        .setTranslation(base.x, base.y, 0)
        .setLinearDamping(2.3)
        .setAngularDamping(2.9)
    );
    world.createCollider(
      RAPIER.ColliderDesc.cuboid(0.08 * 0.08, 0.08, 0.08)
        .setDensity(5)
        .setCollisionGroups(grp(G_CHAIN, G_TAGS | G_CHAIN)),
      endRingBody
    );
    world.createImpulseJoint(
      RAPIER.JointData.spherical({ x: 0, y: -0.08, z: 0 }, { x: 0, y: 0, z: 0 }),
      prevBody,
      endRingBody,
      true
    );
    const endRingMesh = new THREE.Mesh(endRingGeo, chainSteelMat);
    endRingMesh.frustumCulled = false;
    scene.add(endRingMesh);
    allBodies.push(endRingBody);

    const charmBody = world.createRigidBody(
      RAPIER.RigidBodyDesc.dynamic()
        .setTranslation(base.x, base.y, spec.z)
        .setLinearDamping(2.3)
        .setAngularDamping(2.9)
    );
    const cDesc = spec.shape === 'ball'
      ? RAPIER.ColliderDesc.ball(spec.r)
      : RAPIER.ColliderDesc.cuboid(spec.hx, spec.hy, spec.hz);
    world.createCollider(
      cDesc.setDensity(spec.density).setCollisionGroups(grp(G_TAGS, G_TAGS)),
      charmBody
    );
    world.createImpulseJoint(
      RAPIER.JointData.fixed(
        { x: 0, y: 0, z: 0 },
        { x: 0, y: 0, z: 0, w: 1 },
        { x: 0, y: spec.offset, z: 0 },
        { x: 0, y: 0, z: 0, w: 1 }
      ),
      endRingBody,
      charmBody,
      true
    );

    const phiRad = ((spec.phi - 90) * Math.PI) / 180;
    charmBody.addForce({ x: 0.7 * Math.cos(phiRad), y: 0.7 * Math.sin(phiRad), z: spec.z }, true);

    scene.add(spec.mesh);
    allBodies.push(charmBody);
    charmBodies.push(charmBody);

    const inst = new THREE.InstancedMesh(
      spec.twist ? metalLinkGeo : beadLinkGeo,
      spec.twist ? chainSteelMat : beadMat,
      spec.links
    );
    inst.frustumCulled = false;
    scene.add(inst);

    chains.push({
      spec,
      startRingBody,
      startRingMesh,
      endRingBody,
      endRingMesh,
      charmBody,
      charmMesh: spec.mesh,
      linkBodies,
      inst,
      dirs: linkBodies.map(() => new THREE.Vector3(0, -1, 0))
    });
  });

  const tmpQ = new THREE.Quaternion();
  const tmpZ = new THREE.Vector3();
  const yAxis = new THREE.Vector3(0, 1, 0);
  const idQ = new THREE.Quaternion();
  const corrQ = new THREE.Quaternion();

  function clampYaw(body, maxDeg, slerpIdentity) {
    if (body.isSleeping()) return;
    const r = body.rotation();
    tmpQ.set(r.x, r.y, r.z, r.w);
    tmpZ.set(0, 0, 1).applyQuaternion(tmpQ);
    const yaw = Math.atan2(tmpZ.x, tmpZ.z);
    const limit = (maxDeg * Math.PI) / 180;
    if (Math.abs(yaw) > limit) {
      const diff = Math.sign(yaw) * limit - yaw;
      corrQ.setFromAxisAngle(yAxis, diff);
      tmpQ.premultiply(corrQ);
      const av = body.angvel();
      body.setAngvel({ x: av.x, y: 0, z: av.z }, false);
    }
    if (slerpIdentity) {
      tmpQ.slerp(idQ, 0.001);
    }
    body.setRotation({ x: tmpQ.x, y: tmpQ.y, z: tmpQ.z, w: tmpQ.w }, false);
  }

  let pointerInside = false;
  const ndc = new THREE.Vector2();
  const raycaster = new THREE.Raycaster();
  const planeZ0 = new THREE.Plane(new THREE.Vector3(0, 0, 1), 0);
  const hitPoint = new THREE.Vector3();

  // Pointer state arrives as 'pointer' messages (see handle at the end of createScene).

  if (reducedMotion) {
    for (let i = 0; i < 240; i++) world.step();
  } else {
    // Camera drop, run once the scene is built.
    const proxy = { p: 0 };
    const tl = gsap.timeline({ defaults: { duration: 1.5, delay: 0.5, ease: 'elastic.out(1, 1)' } });
    tl.to(cameraRig.position, { y: 0 }, 0);
    tl.to(proxy, {
      p: 1,
      onUpdate: () => {
        const gScale = proxy.p >= 1 ? 1 : -0.25;
        allBodies.forEach(b => b.setGravityScale(gScale, true));
      },
      onComplete: () => {
        allBodies.forEach(b => b.setGravityScale(1, true));
      }
    }, 0);
  }

  const dummyObj = new THREE.Object3D();
  const upVec = new THREE.Vector3(0, 1, 0);
  const dirVec = new THREE.Vector3();
  const twistQ = new THREE.Quaternion();

  function syncVisuals(dt) {
    chains.forEach(ch => {
      const srPos = ch.startRingBody.translation();
      const srRot = ch.startRingBody.rotation();
      ch.startRingMesh.position.set(srPos.x, srPos.y, srPos.z);
      ch.startRingMesh.quaternion.set(srRot.x, srRot.y, srRot.z, srRot.w);

      const erPos = ch.endRingBody.translation();
      const erRot = ch.endRingBody.rotation();
      ch.endRingMesh.position.set(erPos.x, erPos.y, erPos.z);
      ch.endRingMesh.quaternion.set(erRot.x, erRot.y, erRot.z, erRot.w);

      const cPos = ch.charmBody.translation();
      const cRot = ch.charmBody.rotation();
      ch.charmMesh.position.set(cPos.x, cPos.y, cPos.z);
      ch.charmMesh.quaternion.set(cRot.x, cRot.y, cRot.z, cRot.w);

      const positions = ch.linkBodies.map(lb => {
        const p = lb.translation();
        return new THREE.Vector3(p.x, p.y, p.z);
      });

      for (let i = 0; i < positions.length; i++) {
        if (i < positions.length - 1) {
          dirVec.subVectors(positions[i + 1], positions[i]);
        } else if (i > 0) {
          dirVec.subVectors(positions[i], positions[i - 1]);
        } else {
          dirVec.set(0, -1, 0);
        }
        if (dirVec.lengthSq() > 1e-6) {
          dirVec.normalize();
          ch.dirs[i].lerp(dirVec, Math.min(1, 10 * dt)).normalize();
        }

        dummyObj.position.copy(positions[i]);
        dummyObj.quaternion.setFromUnitVectors(upVec, ch.dirs[i]);
        if (ch.spec.twist) {
          const angle = (i * 16 + (i % 2) * 90) * (Math.PI / 180);
          twistQ.setFromAxisAngle(upVec, angle);
          dummyObj.quaternion.multiply(twistQ);
        }
        dummyObj.updateMatrix();
        ch.inst.setMatrixAt(i, dummyObj.matrix);
      }
      ch.inst.instanceMatrix.needsUpdate = true;
    });
  }

  // A full step, so the first frame already has every chain link aligned.
  syncVisuals(0.1);
  renderer.render(scene, camera);

  let accumulator = 0;
  let lastPhysTime = performance.now();
  let rafId = 0;

  // One loop at a time: startLoop is a no-op while a frame is already scheduled.
  function startLoop() {
    if (rafId || reducedMotion) return;
    accumulator = 0;
    lastPhysTime = performance.now();
    rafId = frames.request(animate);
  }

  function stopLoop() {
    if (rafId) frames.cancel(rafId);
    rafId = 0;
  }

  function animate(now) {
    rafId = 0;

    const dt = Math.max(0, Math.min(0.1, (now - lastPhysTime) / 1000));
    lastPhysTime = now;
    accumulator += dt;

    while (accumulator >= 1 / 60) {
      if (pointerInside && dt <= 0.1) {
        raycaster.setFromCamera(ndc, camera);
        if (raycaster.ray.intersectPlane(planeZ0, hitPoint)) {
          charmBodies.forEach(cb => {
            const p = cb.translation();
            const dx = p.x - hitPoint.x;
            const dy = p.y - hitPoint.y;
            const dz = p.z - hitPoint.z;
            const d = Math.hypot(dx, dy, dz);
            if (d > 0 && d < 2) {
              const mag = 4.4 * Math.pow(1 - d / 2, 2) * (1 / 60) / d;
              cb.applyImpulse({ x: dx * mag, y: dy * mag, z: dz * mag }, true);
            }
          });
        }
      }
      world.step();
      accumulator -= 1 / 60;
    }

    chains.forEach(ch => {
      clampYaw(ch.startRingBody, 15, false);
      clampYaw(ch.endRingBody, 12, false);
      clampYaw(ch.charmBody, 12, true);
    });

    syncVisuals(dt);
    renderer.render(scene, camera);
    rafId = frames.request(animate);
  }

  if (reducedMotion) {
    // Settled and still: one render, re-rendered on resize and theme change (see renderStill).
    renderStill = () => renderer.render(scene, camera);
    renderStill();
  }

  return {
    handle(msg) {
      if (msg.type === 'pointer') {
        pointerInside = msg.inside;
        if (msg.inside) {
          ndc.x = (msg.x / msg.w) * 2 - 1;
          ndc.y = -(msg.y / msg.h) * 2 + 1;
        }
      } else if (msg.type === 'theme') {
        isDark = msg.isDark;
        syncClearColor();
        if (renderStill) renderStill();
      } else if (msg.type === 'resize') {
        size.w = msg.width;
        size.h = msg.height;
        size.head = msg.head;
        resizeRenderer();
        if (renderStill) renderStill();
      } else if (msg.type === 'visibility') {
        if (msg.visible) startLoop();
        else stopLoop();
      }
    }
  };
}

// Frame scheduling for the scene: worker scopes without requestAnimationFrame use a timer.
function workerFrames() {
  if (typeof self.requestAnimationFrame === 'function') {
    return { request: cb => self.requestAnimationFrame(cb), cancel: id => self.cancelAnimationFrame(id) };
  }
  return { request: cb => setTimeout(() => cb(performance.now()), 16), cancel: id => clearTimeout(id) };
}

if (typeof WorkerGlobalScope !== 'undefined' && self instanceof WorkerGlobalScope) {
  let scene = null;
  const queued = [];
  self.onmessage = async ({ data: msg }) => {
    if (msg.type !== 'init') {
      if (scene) scene.handle(msg);
      else queued.push(msg);
      return;
    }
    const frames = workerFrames();
    try {
      scene = await createScene(msg.canvas, { ...msg, frames });
      queued.splice(0).forEach(m => scene.handle(m));
      frames.request(() => self.postMessage({ type: 'ready' }));
    } catch (err) {
      self.postMessage({ type: 'error', message: String(err) });
    }
  };
}
