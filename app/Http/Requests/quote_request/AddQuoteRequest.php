<?php

namespace App\Http\Requests\quote_request;

use Illuminate\Foundation\Http\FormRequest;

class AddQuoteRequest extends FormRequest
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

    public function rules(): array
    {
        return [
            'quoteReqFullName'        => ['required', 'string', 'max:100'],
            'quoteReqMobilePhone'     => ['required', 'digits:9'],
            'quoteReqCompanyName'     => ['nullable', 'string', 'max:150'],
            'quoteReqEmail'           => ['nullable', 'email', 'max:150'],
            'quoteReqServiceInterest' => ['required', 'string', 'max:50'],
            'quoteReqMonthlyInvoices' => ['nullable', 'string', 'max:200'],
            'quoteReqMessage'         => ['nullable', 'string'],
            'quoteReqDataConsent'     => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'quoteReqFullName.required'        => 'Ingresa tu nombre completo.',
            'quoteReqMobilePhone.required'     => 'Ingresa tu número de celular.',
            'quoteReqMobilePhone.digits'       => 'El celular debe tener 9 dígitos.',
            'quoteReqEmail.email'              => 'Ingresa un correo válido.',
            'quoteReqServiceInterest.required' => 'Selecciona el servicio de tu interés.',
            'quoteReqDataConsent.accepted'     => 'Debes aceptar el tratamiento de tus datos personales.',
        ];
    }
}
