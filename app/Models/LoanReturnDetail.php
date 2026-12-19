<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanReturnDetail extends Model
{
    public const CONDITION_LABELS = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
    ];

    protected $fillable = ['loan_return_id', 'inventory_id', 'quantity', 'condition', 'damage_note'];

    public function loanReturn(): BelongsTo
    {
        return $this->belongsTo(LoanReturn::class);
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }
}
