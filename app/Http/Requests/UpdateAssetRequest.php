<?php

namespace App\Http\Requests;

use App\Models\Asset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'asset_tag' => ['sometimes', 'string', 'max:50', Rule::unique('assets', 'asset_tag')->ignore($this->route('asset'))],
            'name' => ['sometimes', 'string', 'max:255'],
            'type' => ['sometimes', Rule::in(Asset::TYPES)],
            'status' => ['sometimes', Rule::in(Asset::STATUSES)],
            'assigned_to' => ['nullable', 'string', 'max:255'],
        ];
    }
}
