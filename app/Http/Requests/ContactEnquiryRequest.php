<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ContactEnquiryRequest extends FormRequest
{
    /** Enquiry categories accepted from the public form, keyed by stored value. */
    public const CATEGORIES = [
        'general' => 'General enquiry',
        'onboarding' => 'Getting started',
        'billing' => 'Billing',
        'technical' => 'Technical help',
        'complaint' => 'Complaint',
        'other' => 'Other',
    ];

    /** Top-level input fields that held invalid UTF-8, keyed by their scrubbed name. */
    private array $invalidUtf8Fields = [];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reject an undecodable JSON body before any field validation, then scrub invalid UTF-8
     * from every input bag. Laravel flashes old input into a JSON-serialised session, so the
     * invalid bytes must not survive in the input. The scrubbed bags are applied to both this
     * request and the container's incoming request, because old input is flashed from the latter.
     *
     * @throws HttpResponseException
     */
    protected function prepareForValidation(): void
    {
        if ($this->isJson() && $this->getContent() !== '' && ! json_validate($this->getContent())) {
            $message = 'The request body must be valid JSON.';

            throw new HttpResponseException(
                response()->json(['message' => $message, 'errors' => ['body' => [$message]]], 422)
            );
        }

        $this->invalidUtf8Fields = [];

        $query = $this->scrubBag($this->query->all());
        $body = $this->scrubBag($this->request->all());
        $json = $this->isJson() ? $this->scrubBag($this->json()->all()) : null;

        foreach ([$this, $this->container->make('request')] as $target) {
            $target->query->replace($query);
            $target->request->replace($body);

            if ($json !== null) {
                $target->json()->replace($json);
            }
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $checked): void {
            foreach (array_keys($this->invalidUtf8Fields) as $field) {
                $checked->errors()->add((string) $field, 'The '.$field.' field must contain valid UTF-8 text.');
            }
        });
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:180'],
            'category' => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }

    /**
     * Scrub every key and value of a top-level input bag, recording each top-level field
     * that contained invalid UTF-8 under its scrubbed name.
     *
     * @param  array<array-key, mixed>  $bag
     * @return array<array-key, mixed>
     */
    private function scrubBag(array $bag): array
    {
        $clean = [];

        foreach ($bag as $key => $value) {
            $invalid = false;
            $cleanKey = is_string($key) ? $this->scrubString($key, $invalid) : $key;
            $clean[$cleanKey] = $this->scrubValue($value, $invalid);

            if ($invalid) {
                $this->invalidUtf8Fields[(string) $cleanKey] = true;
            }
        }

        return $clean;
    }

    /**
     * Scrub a nested value, its strings and its array keys, setting $invalid when any part failed.
     */
    private function scrubValue(mixed $value, bool &$invalid): mixed
    {
        if (is_string($value)) {
            return $this->scrubString($value, $invalid);
        }

        if (! is_array($value)) {
            return $value;
        }

        $clean = [];

        foreach ($value as $key => $item) {
            $cleanKey = is_string($key) ? $this->scrubString($key, $invalid) : $key;
            $clean[$cleanKey] = $this->scrubValue($item, $invalid);
        }

        return $clean;
    }

    private function scrubString(string $text, bool &$invalid): string
    {
        if (mb_check_encoding($text, 'UTF-8')) {
            return $text;
        }

        $invalid = true;

        return mb_scrub($text, 'UTF-8');
    }
}
