<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class updateItemsRequest extends FormRequest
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
            'item_type_id' => 'required',
            'item_name_id' => 'required',
            'model' => 'required',
            'active' => 'required',
            'photo' => ['image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
    }

    public function messages()
    {
        return [
            'item_name_id.required' => 'عفوا هذا الحقل مطلوب',
            'item_type_id.required' => 'عفوا هذا الحقل مطلوب',
            'model.required' => 'عفوا هذا الحقل مطلوب',
            'active.required' => 'عفوا هذا الحقل مطلوب',
            'photo.mimes' => 'مسموح بالصور فقط',
            'photo.image' => 'مسموح بالصور فقط',
        ];
    }
}
