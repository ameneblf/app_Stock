<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'type',
        'bon_number',
        'delivery_note_number',
        'order_note_number',
        'block_number',
        'customer_name',
        'image_bon_entree',
        'image_bon_sortie',
        'date_entre_stock',
        'date_sortee_stock',
        'price_total',
        'price_paid',
        'price_rest',
        'quantity',
        'out_length',
        'out_width',
        'piece_count',
        'stock_before',
        'stock_after',
        'reason',
    ];

    protected $casts = [
        'date_entre_stock' => 'date',
        'date_sortee_stock' => 'date',
        'quantity' => 'decimal:2',
        'out_length' => 'decimal:2',
        'out_width' => 'decimal:2',
        'piece_count' => 'decimal:2',
        'stock_before' => 'decimal:2',
        'stock_after' => 'decimal:2',
        'price_total' => 'decimal:2',
        'price_paid' => 'decimal:2',
        'price_rest' => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
