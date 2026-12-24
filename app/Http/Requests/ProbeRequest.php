<?php

namespace App\Http\Requests;

use App\Support\DomainGuard;
use App\Support\UrlGuard;
use Illuminate\Foundation\Http\FormRequest;

class ProbeRequest extends FormRequest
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
            'url' => ['required', 'string', 'max:2048', 'url'],
        ];
    }

    protected function passedValidation(): void
    {
        UrlGuard::assertPublicUrl((string) $this->input('url'));
                DomainGuard::assertDomainAllowed((string) $this->input('url'));
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'url.required' => 'حط لينك الأول.',
            'url.url' => 'اللينك مش شكله صح. الصق لينك كامل يبدأ بـ https://',
        ];
    }
}
