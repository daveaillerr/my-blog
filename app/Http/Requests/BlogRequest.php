<?php

namespace App\Http\Requests;

use App\Support\BlogHtmlSanitizer;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $categoryId = $this->input('category_id');

        $this->merge([
            'body' => app(BlogHtmlSanitizer::class)->sanitize((string) $this->input('body')),
            'category_id' => ($categoryId === '' || $categoryId === '0') ? null : $categoryId,
            'tags' => $this->input('tags', []),
        ]);
    }

    public function rules(): array
    {
        return [
            'author' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'body' => ['required', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $text = trim(html_entity_decode(strip_tags((string) $this->input('body')), ENT_QUOTES, 'UTF-8'));

            if ($text === '') {
                $validator->errors()->add('body', 'The body field is required.');
            }
        });
    }
}
