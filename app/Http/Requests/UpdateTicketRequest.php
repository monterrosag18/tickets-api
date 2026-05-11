<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'device_id' => ['sometimes', 'nullable', 'integer', 'exists:devices,id'],
            'title' => ['sometimes', 'string', 'max:160'],
            'description' => ['sometimes', 'string'],
            'category' => ['sometimes', 'string', 'in:incident,assignment,control'],
            'priority' => ['sometimes', 'string', 'in:low,medium,high,critical'],
            'status' => ['sometimes', 'string', 'in:open,in_progress,resolved,closed,cancelled'],
            'comment' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
