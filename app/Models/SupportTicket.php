<?php

namespace App\Models;

use Database\Factories\SupportTicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * A support request submitted by a visitor or a signed-in user, identified by a
 * unique reference code.
 *
 * @property int $id
 * @property string $reference_code
 * @property int|null $user_id
 * @property int|null $assigned_to
 * @property string $name
 * @property string $email
 * @property string $category
 * @property string $subject
 * @property string $message
 * @property string $status
 * @property string|null $internal_notes
 * @property Carbon|null $resolved_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['reference_code', 'user_id', 'assigned_to', 'name', 'email', 'category', 'subject', 'message', 'status', 'internal_notes', 'resolved_at'])]
class SupportTicket extends Model
{
    /** @use HasFactory<SupportTicketFactory> */
    use HasFactory;

    /**
     * The model's default attribute values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'open',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    /**
     * Generate a reference code in the form SUP-YYYYMMDD-XXXXXXXX.
     */
    public static function generateReferenceCode(): string
    {
        return 'SUP-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
    }

    /**
     * Create a ticket with a unique reference code. A unique constraint violation on the
     * reference code is retried with a new code, up to 6 attempts in total; the last
     * violation is rethrown.
     *
     * @param  array<string, mixed>  $attributes
     * @param  (callable(): string)|null  $generator
     */
    public static function createWithUniqueReference(array $attributes, ?callable $generator = null): self
    {
        $generator ??= static fn (): string => static::generateReferenceCode();
        $maxAttempts = 6;

        for ($attempt = 1; $attempt < $maxAttempts; $attempt++) {
            try {
                return static::create([...$attributes, 'reference_code' => $generator()]);
            } catch (UniqueConstraintViolationException) {
                // Retry with a newly generated reference code.
            }
        }

        return static::create([...$attributes, 'reference_code' => $generator()]);
    }
}
