<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('orderItems.menu')->get();
        return view('order.index', compact('orders'));
    }

    public function printReceipt(Order $order)
    {
        $order->load('orderItems.menu');
        $pdf = PDF::loadView('order.receipt', compact('order'));
        return $pdf->stream('receipt_order_' . $order->id . '.pdf');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = \App\Models\Menu::all();
        return view('order.create', compact('menus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number' => 'required|integer',
            'menus' => 'required|array|min:1',
            'menus.*.menu_id' => 'required|exists:menus,id',
            'menus.*.quantity' => 'required|integer|min:1',
        ]);

        $totalPrice = 0;
        foreach ($validated['menus'] as $item) {
            $menu = \App\Models\Menu::find($item['menu_id']);
            $totalPrice += $menu->price * $item['quantity'];
        }

        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'table_number' => $validated['table_number'],
            'total_price' => $totalPrice,
        ]);

        foreach ($validated['menus'] as $item) {
            $menu = \App\Models\Menu::find($item['menu_id']);
            $order->orderItems()->create([
                'menu_id' => $menu->id,
                'quantity' => $item['quantity'],
                'subtotal' => $menu->price * $item['quantity'],
            ]);
        }

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        // Delete related order items first
        $order->orderItems()->delete();

        // Delete the order
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}
