<?php

namespace App\Http\Requests\FashionAndEleganceCategory\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreFashionProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fashion_brand_id' => 'required|exists:fashion_brands,id',
            'category_id' => 'required|exists:categories,id',
            'fashion_subcategory_id' => 'nullable|exists:fashion_subcategories,id',
            
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:fashion_products,slug',
            'description' => 'required|string',
            
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'discount_percentage' => 'nullable|integer|min:0|max:100',
            
            'rating' => 'nullable|numeric|min:0|max:5',
            'reviews_count' => 'nullable|integer|min:0',
            
            'is_new' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'fashion_brand_id.required' => 'العلامة التجارية مطلوبة',
            'category_id.required' => 'التصنيف مطلوب',
            'name.required' => 'اسم المنتج مطلوب',
            'slug.unique' => 'هذا الرابط مستخدم من قبل',
            'price.required' => 'السعر مطلوب',
            'discount_price.lt' => 'سعر الخصم يجب أن يكون أقل من السعر الأصلي',
        ];
    }
}