<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(
            Order::where('user_id', auth()->id())->with('orderItems')->latest()->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'delivery_address' => 'required|string',
            'phone' => 'required|string',
        ]);

        DB::transaction(function () use ($validated, &$order) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'restaurant_id' => 1, // single restaurant app
                'delivery_address' => $validated['delivery_address'],
                'phone' => $validated['phone'],
                'status' => 'pending',
            ]);

            $total = 0;
            foreach ($validated['items'] as $item) {
                $menu = MenuItem::findOrFail($item['menu_item_id']);
                $subtotal = $menu->price * $item['qty'];
                $order->orderItems()->create([
                    'menu_item_id' => $menu->id,
                    'name' => $menu->name,
                    'qty' => $item['qty'],
                    'unit_price' => $menu->price,
                    'subtotal' => $subtotal,
                ]);
                $total += $subtotal;
            }

            $order->update(['total_amount' => $total]);
        });

        return response()->json(['message' => 'Order placed successfully!', 'order' => $order->load('orderItems')]);
    }
}
?>