<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    protected $fillable = [
        'code', 'name', 'category_id', 'location_id', 'description', 'photo', 'is_active',
        'qty_baik', 'qty_rusak_ringan', 'qty_rusak_berat', 'qty_perbaikan', 'qty_dipinjam',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function loanDetails(): HasMany
    {
        return $this->hasMany(LoanDetail::class);
    }

    /** Total seluruh unit (dipakai di view sebagai $inventory->total) */
    public function getTotalAttribute(): int
    {
        return $this->qty_baik + $this->qty_rusak_ringan + $this->qty_rusak_berat
            + $this->qty_perbaikan + $this->qty_dipinjam;
    }
}
