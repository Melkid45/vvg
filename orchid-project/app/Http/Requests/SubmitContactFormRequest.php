<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Cache;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class SubmitContactFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['required', 'string', 'email:rfc', 'max:120'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'company' => ['nullable', 'max:0'],
            'form_started_at' => ['required', 'integer'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->sanitizeLine($this->input('name')),
            'phone' => $this->sanitizeLine($this->input('phone')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'subject' => $this->sanitizeLine($this->input('subject')),
            'message' => $this->sanitizeText($this->input('message')),
            'company' => trim((string) $this->input('company')),
            'form_started_at' => (int) $this->input('form_started_at'),
        ]);
    }

    public function after(): array
    {
        return [
            function (): void {
                if ($this->input('company') !== '') {
                    throw ValidationException::withMessages([
                        'company' => 'Spam protection triggered.',
                    ]);
                }

                $startedAt = (int) $this->input('form_started_at');
                $elapsed = time() - $startedAt;

                if ($startedAt <= 0 || $elapsed < 3 || $elapsed > 7200) {
                    throw ValidationException::withMessages([
                        'form' => 'Please refresh the page and try again.',
                    ]);
                }

                $fingerprint = hash('sha256', implode('|', [
                    $this->ip(),
                    $this->input('email'),
                    $this->input('message'),
                ]));

                $lockAcquired = Cache::add(
                    'contact-form:'.$fingerprint,
                    true,
                    now()->addMinutes(10),
                );

                if (! $lockAcquired) {
                    throw ValidationException::withMessages([
                        'form' => 'This message was already submitted recently.',
                    ]);
                }
            },
        ];
    }

    private function sanitizeLine(mixed $value): string
    {
        $value = trim(strip_tags((string) $value));
        $value = preg_replace('/\s+/u', ' ', $value) ?? $value;

        return str_replace(["\r", "\n"], ' ', $value);
    }

    private function sanitizeText(mixed $value): string
    {
        $value = trim(strip_tags((string) $value));

        return preg_replace("/\r\n|\r/u", "\n", $value) ?? $value;
    }
}
