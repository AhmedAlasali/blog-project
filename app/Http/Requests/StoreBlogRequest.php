<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlogRequest extends FormRequest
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
        // 'image' => 'required|image|mimes:jpeg,png,jpg,gif',
         'image' => 'required|mimes:jpeg,png,jpg,gif',

        'category_id' => 'required|exists:categories,id',
        'description' => 'required|string|min:10'
    ];
}

public function messages(): array
{
    return [
        'name.required' => 'اسم المدونة مطلوب',
        'name.string' => 'اسم المدونة يجب أن يكون نصاً',
        'name.max' => 'اسم المدونة يجب ألا يتجاوز 255 حرفاً',
        
        'image.required' => 'صورة المدونة مطلوبة',
        // 'image.image' => 'الملف يجب أن يكون صورة',
        'image.mimes' => 'صيغة الصورة يجب أن تكون: jpeg, png, jpg, gif',
      
        
        'category_id.required' => 'التصنيف مطلوب',
        'category_id.exists' => 'التصنيف المحدد غير موجود',
        
        'description.required' => 'وصف المدونة مطلوب',
        'description.string' => 'وصف المدونة يجب أن يكون نصاً',
        'description.min' => 'وصف المدونة يجب أن يكون على الأقل 10 أحرف'
    ];
}
}
