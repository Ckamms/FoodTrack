<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'item_code',
        'name',
        'description',
        'category',
        'unit_of_measure',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    // Relationships
    public function distributionItems()
    {
        return $this->hasMany(DistributionItem::class);
    }

    public function distributions()
    {
        return $this->belongsToMany(Distribution::class, 'distribution_items')
                    ->withPivot('quantity', 'unit', 'notes')
                    ->withTimestamps();
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Helper methods
    public function getCategoryLabelAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->category));
    }
    // Item model
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}