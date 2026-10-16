<?php

namespace App\Http\Requests\page_interaction;

use Illuminate\Foundation\Http\FormRequest;

class AddPageInteraction extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            "pagIntEventName" => ['required', 'string', 'max:100'],
            "pagIntOccurredAt" => ['required', 'date'],
            "pagIntSessionId" => ['required', 'string', 'max:100'],
            "pagIntPath" => ['required', 'string', 'max:200'],
            "pagIntElementOrigin" => ['nullable', 'string', 'max:100'],
            "pagIntService" => ['nullable', 'string', 'max:100'],
            "pagIntUtmSource" => ['nullable', 'string', 'max:100'],
            "pagIntUtmMedium" => ['nullable', 'string', 'max:100'],
            "pagIntUtmCampaign" => ['nullable', 'string', 'max:100'],
            "pagIntReferrerDomain" => ['nullable', 'string', 'max:100'],
            "pagIntConsent" => ['required', 'boolean'],
            "pagIntDurationSeconds" => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'pagIntEventName.required' => 'El nombre del evento es obligatorio.',
            'pagIntOccurredAt.required' => 'La fecha y hora del evento es obligatoria.',
            'pagIntSessionId.required' => 'El ID de sesión es obligatorio.',
            'pagIntPath.required' => 'La ruta de la página es obligatoria.',
            'pagIntConsent.required' => 'El consentimiento es obligatorio.',
        ];
    }
}

