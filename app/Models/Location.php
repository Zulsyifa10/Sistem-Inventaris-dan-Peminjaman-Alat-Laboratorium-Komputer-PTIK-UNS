<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Location extends Model
{
    protected $fillable = ['name', 'description'];

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    /**
     * True jika lokasi masih dipakai inventaris.
     * Aman dipanggil di BL-03 walaupun tabel inventories belum ada.
     */
    public function isInUse(): bool
    {
        if (! class_exists(Inventory::class) || ! Schema::hasTable('inventories')) {
            return false;
        }

        return $this->inventories()->exists();
    }
}
