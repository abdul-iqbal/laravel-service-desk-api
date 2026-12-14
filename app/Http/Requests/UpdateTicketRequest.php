<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject' => ['sometimes', 'string', 'max:160'],
            'description' => ['sometimes', 'string', 'max:5000'],
            'requester_email' => ['sometimes', 'email:rfc', 'max:255'],
            'priority' => ['sometimes', Rule::in(['low', 'normal', 'high', 'urgent'])],
        ];
    }
}
