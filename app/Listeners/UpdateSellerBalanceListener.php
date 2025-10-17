<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

/**
 * এই লিসেনার queued এবং প্রতিটি seller-এর balance আপডেট করবে।
 */
class UpdateSellerBalanceListener implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * @throws \Throwable
     */
    public function handle(OrderPlaced $event): void
    {
        try {
            foreach ($event->order->items as $item) {
                \Log::info('order placed data ', [$item]);

                DB::transaction(function () use ($item) {
                    $existing = DB::table('seller_balances')
                        ->where('seller_id', $item->seller_id)
                        ->first();

                    if ($existing) {
                        DB::table('seller_balances')
                            ->where('seller_id', $item->seller_id)
                            ->update([
                                'balance' => $existing->balance + ($item->price * $item->quantity)
                            ]);
                    } else {
                        DB::table('seller_balances')->insert([
                            'seller_id' => $item->seller_id,
                            'balance' => $item->price * $item->quantity
                        ]);
                    }
                });

                // if use large scale of data update need this method
                // DB::table('seller_balances')->updateOrInsert(
                //  ['seller_id' => $item->seller_id],
                //  ['balance' => DB::raw("COALESCE(balance,0) + " . ($item->price * $item->quantity))]
                // );
                \Log::info('seller_balances updated', ['seller_id' => $item->seller_id]);

            }

        } catch (\Throwable $e) {
            \Log::error('UpdateSellerBalanceListener failed: ' . $e->getMessage());
            throw $e; // Laravel queue will mark as failed
        }
    }

}


