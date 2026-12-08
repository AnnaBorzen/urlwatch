<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Валидирует textarea со списком URL.
 *
 */
final class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'parsed_urls' => $this->parseUrls((string) $this->input('urls', '')),
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $maxUrls = (int) config('collector.max_urls_per_task');

        return [
            'parsed_urls' => ['required', 'array', 'min:1', 'max:'.$maxUrls],
            'parsed_urls.*' => ['required', 'string', 'max:2048', 'url', 'regex:/^https?:\/\//i', 'distinct'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'parsed_urls' => 'список URL',
            'parsed_urls.*' => 'URL',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'parsed_urls.required' => 'Вставьте хотя бы один URL (по одному в строке).',
            'parsed_urls.min' => 'Вставьте хотя бы один URL (по одному в строке).',
            'parsed_urls.max' => 'За одну задачу можно добавить не более :max URL.',
            'parsed_urls.*.required' => 'URL не может быть пустым.',
            'parsed_urls.*.max' => 'URL длиннее :max символов.',
            'parsed_urls.*.url' => 'Допустимы только корректные http(s)-адреса.',
            'parsed_urls.*.regex' => 'Допустимы только корректные http(s)-адреса.',
            'parsed_urls.*.distinct' => 'Этот URL уже есть в списке.',
        ];
    }

    /**
     * Нормализованный и провалидированный список URL.
     *
     * @return array<int, string>
     */
    public function urls(): array
    {
        /** @var array<int, string> $urls */
        $urls = $this->validated('parsed_urls');

        return array_values($urls);
    }

    /**
     * Разбивает textarea на строки, обрезает пробелы и убирает дубликаты
     * (порядок первого вхождения сохраняется).
     *
     * @return array<int, string>
     */
    private function parseUrls(string $raw): array
    {
        $lines = preg_split('/\R/', $raw) ?: [];

        $urls = [];

        foreach ($lines as $line) {
            $url = trim($line);

            if ($url !== '' && ! in_array($url, $urls, true)) {
                $urls[] = $url;
            }
        }

        return $urls;
    }
}
