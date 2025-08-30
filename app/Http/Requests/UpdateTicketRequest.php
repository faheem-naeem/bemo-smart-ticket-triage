<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'status' => ['sometimes', Rule::in(['open','in_progress','closed'])],
            'category' => ['sometimes','nullable','string','max:120'],
            'note' => ['sometimes','nullable','string'],
        ];
    }
}
