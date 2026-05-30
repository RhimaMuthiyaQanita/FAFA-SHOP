<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create()
    {
        $products = Product::active()->with('primaryImage', 'variants')->get();
        return view('order.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'address'        => 'required|string',
            'delivery_type'  => 'required|in:pickup,delivery',
            'items'          => 'required|array|min:1',
        ]);

        $items      = $request->input('items');
        $totalPrice = 0;
        $orderItems = [];

        foreach ($items as $item) {
            $product  = Product::findOrFail($item['product_id']);
            $variant  = isset($item['variant_id']) ? ProductVariant::find($item['variant_id']) : null;
            $price    = $product->price + ($variant?->extra_price ?? 0);
            $qty      = (int) $item['quantity'];
            $subtotal = $price * $qty;
            $totalPrice += $subtotal;

            $orderItems[] = [
                'product_id'         => $product->id,
                'product_variant_id' => $variant?->id,
                'product_name'       => $product->name,
                'size'               => $item['size'] ?? null,
                'color'              => $item['color'] ?? null,
                'price'              => $price,
                'quantity'           => $qty,
                'subtotal'           => $subtotal,
            ];
        }

        $order = Order::create([
            'user_id'        => auth()->id(),
            'order_number'   => 'ORD-' . date('Y') . '-' . strtoupper(Str::random(6)),
            'customer_name'  => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'address'        => $request->address,
            'delivery_type'  => $request->delivery_type,
            'notes'          => $request->notes,
            'total_price'    => $totalPrice,
        ]);

        foreach ($orderItems as $item) {
            $order->items()->create($item);
        }

        return redirect()->route('order.whatsapp', ['order' => $order->id]);
    }

    public function whatsapp(Request $request)
    {
        $order  = Order::with('items')->findOrFail($request->order);
        $waUrl  = 'https://wa.me/62XXXXXXXXXX?text=' . $order->whatsapp_message;
        return redirect()->away($waUrl);
    }
}
