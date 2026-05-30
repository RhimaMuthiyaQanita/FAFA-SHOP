<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'customer_name', 'customer_phone',
        'address', 'delivery_type', 'notes', 'total_price', 'status'
    ];

    public function items()    { return $this->hasMany(OrderItem::class); }
    public function user()     { return $this->belongsTo(User::class); }

    public function getWhatsappMessageAttribute(): string
    {
        $items = $this->items->map(fn($i) =>
            "• {$i->product_name} ({$i->size} / {$i->color}) x{$i->quantity} = Rp " .
            number_format($i->subtotal, 0, ',', '.')
        )->join("\n");

        return urlencode(
            "Halo Fafa Shop! 👋\n\n" .
            "Saya ingin memesan:\n{$items}\n\n" .
            "*Total: Rp " . number_format($this->total_price, 0, ',', '.') . "*\n" .
            "Nama: {$this->customer_name}\n" .
            "HP: {$this->customer_phone}\n" .
            "Alamat: {$this->address}\n" .
            "Pengiriman: {$this->delivery_type}\n" .
            ($this->notes ? "Catatan: {$this->notes}" : "")
        );
    }
}
