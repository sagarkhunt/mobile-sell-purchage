<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_no',
        'purchase_id',
        'customer_name',
        'customer_mobile',
        'address',
        'mobile_model',
        'sell_price',
        'purchase_price',
        'profit_loss',
        'imei_no',
        'invoice_bill_photo',
        'exchange_model',
        'exchange_imei',
        'exchange_price',
        'exchange_condition',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sell_price'     => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'profit_loss'    => 'decimal:2',
        'exchange_price' => 'decimal:2',
    ];

    /**
     * A sale belongs to a purchase (optional).
     */
    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }

    /**
     * Generate unique invoice number
     */
    public static function generateInvoiceNumber(): string
    {
        $prefix = 'SAL';
        $year = date('Y');
        $month = date('m');

        $lastSale = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastSale) {
            $lastNumber = (int) substr($lastSale->invoice_no, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the total selling amount
     */
    public static function getTotalAmount(): float
    {
        return self::sum('sell_price');
    }

    /**
     * Get the total selling count
     */
    public static function getTotalCount(): int
    {
        return self::count();
    }

    /**
     * Get total profit/loss across all sales
     */
    public static function getTotalProfitLoss(): float
    {
        return (float) self::whereNotNull('profit_loss')->sum('profit_loss');
    }

    /**
     * Check if this sale has exchange details
     */
    public function hasExchange(): bool
    {
        return !empty($this->exchange_model) && !empty($this->exchange_price);
    }

    /**
     * Check if this sale is linked to a purchase
     */
    public function hasPurchaseLink(): bool
    {
        return !is_null($this->purchase_id);
    }
}
