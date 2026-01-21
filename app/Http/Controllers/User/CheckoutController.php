<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Tiket;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'items' => 'required|array|min:1',
            'items.*.tiket_id' => 'required|exists:tikets,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'event_id' => $request->event_id,
                'status' => 'pending',
                'total' => 0,
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $tiket = Tiket::findOrFail($item['tiket_id']);

                if ($item['jumlah'] > $tiket->stok) {
                    throw new \Exception('Stok tiket tidak mencukupi');
                }

                $subtotal = $tiket->harga * $item['jumlah'];
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'tiket_id' => $tiket->id,
                    'jumlah' => $item['jumlah'],
                    'harga' => $tiket->harga,
                ]);

                $tiket->decrement('stok', $item['jumlah']);
            }

            $order->update(['total' => $total]);

            DB::commit();

            return response()->json([
                'redirect' => route('admin.orders.show', $order->id),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
