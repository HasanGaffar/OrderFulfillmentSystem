<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService)
    {
    }

    /**
     * @throws \Throwable
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'buyer_id' => 'required|integer|exists:users,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $order = $this->orderService->createOrder($data);
        return response()->json(['order_id' => $order->id, 'order_number' => $order->order_number], 201);
    }


    /**
     * Show an order (policy ensures access).
     */
    public function show(int $id)
    {
        $order = $this->orderService->getOrderById($id);
        return response()->json(['data' => $order]);
    }


    /**
     * Mark an order as paid
     *
     * POST /api/orders/{order}/pay
     */
    public function pay(Request $request, int $orderId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        $order = $this->orderService->getOrderById($orderId);

        // Policy check could go here if needed
        // $this->authorize('pay', $order);

        try {
            $paidOrder = $this->orderService->markAsPaid($order, $request->amount);

            return response()->json([
                'message' => 'Order marked as paid',
                'order_id' => $paidOrder->id,
                'status' => $paidOrder->status,
                'invoiced_at' => $paidOrder->invoiced_at,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        }
    }

}
