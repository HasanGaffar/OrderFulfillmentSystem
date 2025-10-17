<?php
// Developer: Hasan | Reviewed: 2025-10-17
namespace App\Services;

use App\Events\OrderPaid;
use App\Jobs\GenerateInvoiceJob;
use App\Repositories\OrderRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use App\Events\OrderPlaced;
use Exception;

/**
 * Service: OrderService
 *
 * এই সার্ভিসের উদ্দেশ্য: অর্ডার তৈরি করা (ট্রানজাকশনাল), স্টক যাচাই, স্টক হ্রাস,
 * অর্ডার আইটেম তৈরি, এবং OrderPlaced ইভেন্ট ফায়ার করা।
 */
class OrderService
{
    public function __construct(protected OrderRepositoryInterface $orderRepo, protected ProductRepositoryInterface $productRepo)
    {
    }

    /**
     * createOrder
     *
     * @param array $buyerData ['buyer_id'=>int, 'items'=>[['product_id'=>int,'quantity'=>int],...]]
     * @return Order
     * @throws Exception|\Throwable (যদি স্টক কম বা কোনো সমস্যা)
     */
    public function createOrder(array $buyerData): Order
    {
        return DB::transaction(function () use ($buyerData) {
            $items = $buyerData['items'] ?? [];
            if (empty($items)) {
                throw new Exception('No items provided');
            }

            // 1. Validate stock & compute totals
            $total = 0;
            $preparedItems = [];
            foreach ($items as $item) {
                $product = $this->productRepo->findById($item['product_id']);
                if (!$product) {
                    throw new Exception("Product {$item['product_id']} not found");
                }

                if ($product->stock_quantity < $item['quantity']) {
                    throw new Exception("Insufficient stock for product {$product->id}");
                }

                $line = $product->price * $item['quantity'];
                $total += $line;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ];
            }

            // 2. Create Order
            $order = $this->orderRepo->create([
                'buyer_id' => $buyerData['buyer_id'],
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            // 3. Create OrderItems & Reduce stock
            foreach ($preparedItems as $pi) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $pi['product']->id,
                    'seller_id' => $pi['product']->user_id,
                    'quantity' => $pi['quantity'],
                    'price' => $pi['price'],
                ]);
                $this->productRepo->decreaseStock($pi['product'], $pi['quantity']);
            }

            // 4. Fire event
            event(new OrderPlaced($order));

            return $order;
        }, 5); // retries
    }


    /**
     * Retrieve an order by id (with relations).
     */
    public function getOrderById($id)
    {
        return $this->orderRepo->findWithItems($id);
    }

    /**
     * Mark an order as paid
     *
     * @param Order $order
     * @param float $amountPaid
     * @return Order
     * @throws Exception
     */
    public function markAsPaid(Order $order, float $amountPaid): Order
    {
        // amount validation
        if ($amountPaid < $order->total_amount) {
            throw new \Exception('Paid amount less than order total.');
        }

        $order->status = 'paid';       // Status update
        $order->invoiced_at = now();   // Invoice timestamp set
        $order->save();

        // Trigger OrderPaid event (queued listeners will run)
        event(new OrderPaid($order));

        // Trigger Invoice generation job instead of OrderPlaced
        //GenerateInvoiceJob::dispatch($order->id);

        return $order;
    }

}
