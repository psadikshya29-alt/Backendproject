<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $items = MenuItem::with('category')
            ->where('is_available', true)
            ->when($request->category, fn($q, $c) => $q->where('category_id', $c))
            ->paginate(12);

        return response()->json($items);
    }

    public function show($id)
    {
        $item = MenuItem::with('category')->findOrFail($id);
        return response()->json($item);
    }
}
?>
