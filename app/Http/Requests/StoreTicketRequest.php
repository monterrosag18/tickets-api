<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'device_id' => ['nullable', 'integer', 'exists:devices,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'in:incident,assignment,control'],
            'priority' => ['nullable', 'string', 'in:low,medium,high,critical'],
        ];
    }
}
