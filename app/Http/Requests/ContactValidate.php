<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ContactValidate extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255' , 'min:2', 'not_regex:/[\r\n]/'],
            'subject' => ['required', 'string', 'max:255', 'min:2', 'not_regex:/[\r\n]/'],
            'email' => ['required','email', 'max:255'],
            "message" => "required|string|max:1500|min:3",
            "g-recaptcha-response" => "required|string",
        ];
    }

    public function messages(): array
    {
        return [
            'g-recaptcha-response.required' => 'Recaptcha je obavezna.',
        ];
    }
    protected function getRedirectUrl()
    {
        return self::safeReturnUrl();
    }

    /**
     * Only the pages that contain the contact form are valid return targets
     * (url()->previous() may come from the Referer header).
     */
    public static function safeReturnUrl(): string
    {
        $path = parse_url(url()->previous(), PHP_URL_PATH) ?: '/';
        $path = '/' . trim($path, '/');

        return url(in_array($path, ['/', '/kontakt'], true) ? $path : '/kontakt') . '#contact-form';
    }


}
