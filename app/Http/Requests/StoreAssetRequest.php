<?php

namespace App\Http\Requests;

use App\Models\Asset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAssetRequest extends FormRequest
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
            'asset_tag' => ['required', 'string', 'max:50', 'unique:assets,asset_tag'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(Asset::TYPES)],
            'status' => ['sometimes', Rule::in(Asset::STATUSES)],
            'assigned_to' => ['nullable', 'string', 'max:255'],
        ];
    }
}
