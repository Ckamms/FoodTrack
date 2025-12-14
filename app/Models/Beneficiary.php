<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Beneficiary extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'beneficiary_id',
        'first_name',
        'last_name',
        'middle_name',
        'date_of_birth',
        'gender',
        'contact_number',
        'email',
        'address',
        'city',
        'barangay',
        'postal_code',
        'household_size',
        'household_members',
        'dietary_restrictions',
        'special_needs',
        'status',
        'registered_by',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'household_size' => 'integer',
    ];

    // Relationships
    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function distributions()
    {
        return $this->hasMany(Distribution::class);
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('beneficiary_id', 'like', "%{$search}%")
              ->orWhere('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('contact_number', 'like', "%{$search}%");
        });
    }
}