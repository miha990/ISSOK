<?php

namespace App\Http\Requests\Trail;

use App\Enums\TrailDifficultyEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TrailUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'difficulty' => ['required', Rule::enum(TrailDifficultyEnum::class)],
            'recommended_equipment' => 'required|string',
            'mountain_id' => 'required|exists:mountains,id',
        ];
    }
}
