<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Schema;

class ProductSaveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization is handled elsewhere (admin middleware); allow for now
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * Supports both store and update (route param id may be present).
     */
    public function rules(): array
    {
        $id = $this->route('id') ?? null;

        $rules = [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug' . ($id ? ',' . $id : ''),
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            // Require vendor on create to satisfy DB constraint; allow nullable on update when some schemas permit null
            'vendor_id' => ($id ? 'nullable' : 'required') . '|exists:vendors,id',
            'status' => 'nullable|string|in:pending,approved,rejected',
            'quantity' => 'required|integer|min:0',
            'featured' => 'nullable|boolean',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'cashback_enabled' => 'nullable|boolean',
            'cashback_percentage' => 'nullable|numeric|min:0|max:100',
            'miles_enabled' => 'nullable|boolean',
            // per-product numeric miles is not persisted; only the enabled flag is used
            'tags' => 'nullable',
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable',
            'new_images.*' => 'nullable|image|max:2048',
            'delete_images.*' => 'nullable|exists:product_images,id',
            'image_files.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            // Accept absolute or relative paths; controller will only persist valid http(s) URLs
            'image_urls.*' => 'nullable|string|max:2048',
        ];

        if (Schema::hasColumn('products', 'sku')) {
            $rules['sku'] = 'nullable|string|max:255|unique:products,sku' . ($id ? ',' . $id : '');
        }

        if (Schema::hasColumn('products', 'product_status')) {
            $rules['product_status'] = 'nullable|string|in:active,inactive';
        }

        return $rules;
    }
}
