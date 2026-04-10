<?php

declare(strict_types=1);

namespace App\Http\Requests\v1\MailProviderConfig;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMailProviderConfigRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            // smtp is the only provider for now, but we can easily add more in the future
            'provider' => 'required|string|max:255|in:smtp',

            'label' => 'required_with:provider|string|max:255',
            'host' => 'required_if:provider,smtp|string|max:255',
            'port' => 'required_if:provider,smtp|integer',
            'username' => 'required_if:provider,smtp|string|max:255',
            'password' => 'required_if:provider,smtp|string|max:255',
            'encryption' => 'required_if:provider,smtp|string|max:255|in:none,ssl,tls',

            // for future providers
            'api_key' => 'nullable|string|max:255',
            'api_secret' => 'nullable|string|max:255',
            'domain' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',

            'from_email' => 'required_with:provider|email|max:255',
            'from_name' => 'required_with:provider|string|max:255',
            'reply_to' => 'sometimes|email|max:255',

            'is_active' => 'sometimes|boolean',
        ];
    }
}
