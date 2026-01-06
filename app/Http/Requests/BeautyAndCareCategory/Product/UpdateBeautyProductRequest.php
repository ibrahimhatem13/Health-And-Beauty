<?php

namespace App\Http\Requests\BeautyAndCareCategory\Product;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBeautyProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('beauty_product');
        
        return [
            'brand_id' => 'sometimes|required|exists:brands,id',
            'beauty_category_id' => 'sometimes|required|exists:beauty_categories,id',
            'beauty_subcategory_id' => 'nullable|exists:beauty_subcategories,id',
            
            'name_ar' => 'sometimes|required|string|max:255',
            'name_en' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:beauty_products,slug,' . $id,
            
            'description_ar' => 'sometimes|required|string',
            'description_en' => 'sometimes|required|string',
            'benefits_ar' => 'nullable|string',
            'benefits_en' => 'nullable|string',
            'ingredients_ar' => 'nullable|string',
            'ingredients_en' => 'nullable|string',
            'how_to_use_ar' => 'nullable|string',
            'how_to_use_en' => 'nullable|string',
            
            'price' => 'sometimes|required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'discount_percentage' => 'nullable|integer|min:0|max:100',
            
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            
            'rating' => 'nullable|numeric|min:0|max:5',
            'reviews_count' => 'nullable|integer|min:0',
            
            'is_new' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            
            'stock' => 'sometimes|required|integer|min:0',
            'sku' => 'sometimes|required|string|max:100|unique:beauty_products,sku,' . $id,
            
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ];
    }
}