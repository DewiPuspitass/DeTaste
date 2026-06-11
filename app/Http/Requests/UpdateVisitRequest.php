<?php

namespace App\Http\Requests;

use App\Enum\PlaceCategoryEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVisitRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'visit.visit_date' => ['required', 'date'],
            'visit.notes' => ['nullable', 'string'],

            // visit photo
            'visit.image_url' => ['nullable', 'array', 'min:1'],
            'visit.image_url.*' => [
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ],

            // participants
            'participants' => ['nullable', 'array', 'min:1'],
            'participants.*.is_owner' => ['nullable', 'boolean'],
            'participants.*.companion_id' => ['nullable', 'exists:companions,id'],
            'participants.*.companion_name' => ['nullable', 'string'],
            'participants.*.notes' => ['nullable', 'string'],

            // menus
            'participants.*menus' => ['required', 'array', 'min:1'],
            'participants.*menus.*.name' => ['required', 'string'],
            'participants.*menus.*.description' => ['nullable', 'string'],
            'participants.*menus.*.photo' => ['nullable', 'string'],
            'participants.*menus.*.price' => ['required', 'numeric'],
            'participants.*menus.*.rating' => ['required', 'numeric', 'between:1,5'],
            'participants.*menus.*.notes' => ['nullable', 'string'],
        ];
    }
}
