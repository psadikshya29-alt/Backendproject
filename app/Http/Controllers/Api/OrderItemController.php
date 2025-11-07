<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index()
    {
        return response()->json(OrderItem::with(['order', 'menuItem'])->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $subtotal = $request->quantity * $request->unit_price;

        $orderItem = OrderItem::create([
            'order_id' => $request->order_id,
            'menu_item_id' => $request->menu_item_id,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'subtotal' => $subtotal,
        ]);

        return response()->json([
            'message' => 'Order item created successfully.',
            'data' => $orderItem,
        ]);
    }

    public function show($id)
    {
        $orderItem = OrderItem::with(['order', 'menuItem'])->findOrFail($id);
        return response()->json($orderItem);
    }

    public function destroy($id)
    {
        $orderItem = OrderItem::findOrFail($id);
        $orderItem->delete();

        return response()->json(['message' => 'Order item deleted successfully.']);
    }
}
