<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attribute extends Model
{
	use HasFactory;

	protected $fillable = [
		'name',
		'slug',
		'type',
		'unit',
		'is_filterable',
		'is_required',
		'metadata',
		'subcategory_id'
	];

	protected $casts = [
		'is_filterable' => 'boolean',
		'is_required' => 'boolean',
		'metadata' => 'array',
		'subcategory_id' => 'integer'
	];

	public function options(): HasMany
	{
		return $this->hasMany(AttributeOption::class);
	}

	public function values(): HasMany
	{
		return $this->hasMany(ProductAttributeValue::class);
	}

	public function subcategory(): BelongsTo
	{
		return $this->belongsTo(Subcategory::class);
	}
}
