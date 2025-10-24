<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductAttributeValue extends Model
{
	use HasFactory;

	protected $fillable = [
		'product_id', 'attribute_id', 'attribute_option_id', 'value', 'value_json'
	];

	protected $casts = [
		'value_json' => 'array'
	];

	public function product(): BelongsTo
	{
		return $this->belongsTo(Product::class);
	}

	public function attribute(): BelongsTo
	{
		// Attribute definitions are now stored in category_attributes.
		// Keep this relation pointed at the new CategoryAttribute model so
		// eager-loading in controllers returns the attribute definition.
		return $this->belongsTo(\App\Models\CategoryAttribute::class);
	}

	public function option(): BelongsTo
	{
		return $this->belongsTo(AttributeOption::class, 'attribute_option_id');
	}
}

