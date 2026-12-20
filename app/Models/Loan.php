<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_SEBAGIAN_DIKEMBALIKAN = 'sebagian_dikembalikan';
    public const STATUS_SEBAGIAN = self::STATUS_SEBAGIAN_DIKEMBALIKAN;
    public const STATUS_SELESAI = 'selesai';

    public const STATUS_LABELS = [
        self::STATUS_MENUNGGU => 'Menunggu Persetujuan',
        self::STATUS_DISETUJUI => 'Disetujui',
        self::STATUS_DITOLAK => 'Ditolak',
        self::STATUS_SEBAGIAN_DIKEMBALIKAN => 'Sebagian Dikembalikan',
        self::STATUS_SELESAI => 'Selesai',
    ];

    protected $fillable = [
        'loan_number',
        'borrower_type',
        'borrower_name',
        'nim',
        'nip',
        'contact',
        'loan_date',
        'expected_return_date',
        'purpose',
        'status',
        'rejection_reason',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'loan_date' => 'date',
            'expected_return_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function details(): HasMany
    {
        return $this->hasMany(LoanDetail::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => self::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status)),
        );
    }

    protected function borrowerIdentity(): Attribute
    {
        return Attribute::make(
            get: function () {
                $identifier = $this->nim ?: $this->nip;

                return $identifier
                    ? "{$this->borrower_name} ({$identifier})"
                    : $this->borrower_name;
            },
        );
    }

    public static function generateNumber(): string
    {
        $prefix = 'PJM-' . now()->format('Ymd') . '-';
        $lastLoan = static::where('loan_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($lastLoan && preg_match('/(\d+)$/', $lastLoan->loan_number, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
