<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClearanceLetter extends Model
{
    protected $fillable = [
        'letter_number', 'year', 'sequence', 'student_name', 'nim', 'issued_by', 'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * Format nomor surat.
     * SESUAIKAN dengan format pada template resmi dari asisten laboratorium.
     * Contoh hasil: 001/SBL/PTIK/XII/2026
     */
    public static function formatNumber(int $sequence, Carbon $date): string
    {
        $roman = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

        return sprintf('%03d/SBL/PTIK/%s/%d', $sequence, $roman[$date->month], $date->year);
    }
}
