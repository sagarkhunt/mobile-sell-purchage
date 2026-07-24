<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_no',
        'customer_name',
        'customer_mobile',
        'address',
        'mobile_model',
        'purchase_price',
        'imei_no',
        'id_proof_front',
        'id_proof_back',
        'invoice_bill_photo',
        'live_photo',
        'is_sold',
        'sold_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'purchase_price' => 'decimal:2',
        'is_sold'        => 'boolean',
        'sold_at'        => 'datetime',
    ];

    /**
     * A purchase can have one linked sale.
     */
    public function sale()
    {
        return $this->hasOne(Sale::class, 'purchase_id');
    }

    /**
     * Scope: only unsold purchases.
     */
    public function scopeUnsold($query)
    {
        return $query->where('is_sold', false);
    }

    /**
     * Scope: only sold purchases.
     */
    public function scopeSold($query)
    {
        return $query->where('is_sold', true);
    }

    /**
     * Get unsold purchases formatted for a select dropdown.
     * Returns collection with id, label, purchase_price, mobile_model, imei_no.
     */
    public static function getUnsoldForDropdown()
    {
        return self::unsold()
            ->orderBy('created_at', 'desc')
            ->get(['id', 'invoice_no', 'mobile_model', 'imei_no', 'purchase_price', 'customer_name']);
    }

    /**
     * Generate unique invoice number
     */
    public static function generateInvoiceNumber(): string
    {
        $prefix = 'PUR';
        $year = date('Y');
        $month = date('m');

        $lastPurchase = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastPurchase) {
            $lastNumber = (int) substr($lastPurchase->invoice_no, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the total purchase amount
     */
    public static function getTotalAmount(): float
    {
        return self::sum('purchase_price');
    }

    /**
     * Get the total purchase count
     */
    public static function getTotalCount(): int
    {
        return self::count();
    }
}
