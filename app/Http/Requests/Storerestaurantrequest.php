<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreRestaurantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return optional(auth('admin')->user())->user_type === 'superadmin';
    }

    public function rules(): array
    {
        return [
            // Owner (new user account)
            'owner_name'       => ['required', 'string', 'max:255'],
            'owner_email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'owner_phone'      => ['nullable', 'string', 'max:30'],

            // Restaurant
            'name'             => ['required', 'string', 'max:255'],
            'slug'             => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:restaurants,slug'],
            'logo'             => ['nullable', 'image', 'max:2048'],
            'primary_color'    => ['nullable', 'string', 'max:20'],
            'secondary_color'  => ['nullable', 'string', 'max:20'],
            'currency'         => ['required', 'string', 'size:3'],
            'default_locale'   => ['required', 'string', 'max:5'],
            'status'           => ['required', 'in:active,suspended'],

            // Languages
            'languages'        => ['required', 'array', 'min:1'],
            'languages.*'      => ['integer', 'distinct', 'exists:languages,id'],
            'default_language' => ['required', 'integer', 'exists:languages,id'],

            // Branches (dynamic rows)
            'branches'                   => ['required', 'array', 'min:1'],
            'branches.*.name'            => ['required', 'string', 'max:255'],
            'branches.*.address'         => ['nullable', 'string', 'max:255'],
            'branches.*.city'            => ['nullable', 'string', 'max:120'],
            'branches.*.state'           => ['nullable', 'string', 'max:120'],
            'branches.*.country'         => ['nullable', 'string', 'max:120'],
            'branches.*.phone'           => ['nullable', 'string', 'max:30'],
            'branches.*.whatsapp_number' => ['required', 'string', 'max:30'],
            'branches.*.email'           => ['nullable', 'email', 'max:255'],
            'branches.*.status'          => ['nullable', 'in:active,inactive'],
        ];
    }

    /**
     * Make sure the chosen default_language is actually one of the selected languages.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $languages = $this->input('languages', []);
            $default = $this->input('default_language');

            if ($default && ! in_array((int) $default, array_map('intval', $languages), true)) {
                $validator->errors()->add(
                    'default_language',
                    'The default language must be one of the selected languages.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'branches.*.whatsapp_number.required' => 'Each branch needs a WhatsApp number.',
            'languages.min' => 'Select at least one language for this restaurant.',
            'branches.min' => 'Add at least one branch for this restaurant.',
        ];
    }
}
