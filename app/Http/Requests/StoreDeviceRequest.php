<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'in:pc,laptop,mobile,tablet,other'],
            'brand' => ['nullable', 'string', 'max:80'],
            'model' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['required', 'string', 'max:120', 'unique:devices,serial_number'],
            'asset_tag' => ['required', 'string', 'max:80', 'unique:devices,asset_tag'],
            'status' => ['nullable', 'string', 'in:available,assigned,maintenance,retired'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
