<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $distribution_code
 * @property int $beneficiary_id
 * @property string|\Illuminate\Support\Carbon $distribution_date
 * @property string $status
 * @property string|null $notes
 * @property string|null $cancellation_reason
 * @property int|null $distributed_by
 * @property int|null $cancelled_by
 * @property \Illuminate\Support\Carbon|null $cancelled_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * Relationships
 * @property \App\Models\Beneficiary $beneficiary
 * @property \App\Models\User $distributedBy
 * @property \App\Models\User $cancelledBy
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\DistributionItem[] $distributionItems
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\Item[] $items
 */
class Distribution extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'distribution_code',
        'beneficiary_id',
        'distribution_date',
        'status',
        'notes',
        'cancellation_reason',
        'distributed_by',
        'cancelled_at',
        'cancelled_by',
    ];

    protected $casts = [
        'distribution_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    // Relationships
    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function distributedBy()
    {
        return $this->belongsTo(User::class, 'distributed_by');
    }

    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'distribution_items')
                    ->withPivot('quantity', 'unit', 'notes')
                    ->withTimestamps();
    }

    public function distributionItems()
    {
        return $this->hasMany(DistributionItem::class);
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('distribution_date', now()->month)
                     ->whereYear('distribution_date', now()->year);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('distribution_date', 'desc')
                     ->orderBy('created_at', 'desc')
                     ->limit($limit);
    }
}
