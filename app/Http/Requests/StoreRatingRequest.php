<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRatingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ratable_type' => [
                'required',
                'string',
                Rule::in([
                    'App\Models\BeautyAndCareCategory\BeautyProduct',
                    'App\Models\BeautyAndCareCategory\Brand',
                    'App\Models\GeneralHealthCategory\Hospital',
                    'App\Models\GeneralHealthCategory\Doctor',
                    'App\Models\FashionAndEleganceCategory\FashionProduct',
                    'App\Models\FashionAndEleganceCategory\FashionBrand',
                ])
            ],
            'ratable_id' => 'required|integer',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'التقييم مطلوب',
            'rating.min' => 'التقييم يجب أن يكون بين 1 و 5',
            'rating.max' => 'التقييم يجب أن يكون بين 1 و 5',
            'ratable_type.required' => 'نوع التقييم مطلوب',
            'ratable_id.required' => 'معرف العنصر مطلوب',
        ];
    }

    /**
     * تحقق من وجود العنصر المراد تقييمه
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $type = $this->input('ratable_type');
            $id = $this->input('ratable_id');

            if ($type && $id) {
                if (!class_exists($type)) {
                    $validator->errors()->add('ratable_type', 'النوع المحدد غير صحيح');
                    return;
                }

                $model = $type::find($id);
                if (!$model) {
                    $validator->errors()->add('ratable_id', 'العنصر المحدد غير موجود');
                }
            }
        });
    }
}