<?php

namespace App\Http\Requests;

use App\Services\YtDlp\FormatCatalog;
use App\Support\DomainGuard;
use App\Support\UrlGuard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StartDownloadRequest extends FormRequest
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
            'format' => ['required', 'string', 'max:32'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                UrlGuard::assertPublicUrl((string) $this->input('url'));
                DomainGuard::assertDomainAllowed((string) $this->input('url'));

                $catalog = app(FormatCatalog::class);

                if ($catalog->selectorFor((string) $this->input('format')) === null) {
                    $validator->errors()->add('format', 'الصيغة دي مش متاحة.');
                }
            },
        ];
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
