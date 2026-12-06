<?php

namespace App\Console\Commands;

use App\Models\PurchaseOrder;
use App\Notifications\PurchaseOrderOverdue;
use App\Support\Notifier;
use Illuminate\Console\Command;
use Illuminate\Notifications\DatabaseNotification;

/**
 * Tells staff and admins about purchase orders past their expected delivery
 * date that haven't fully arrived.
 *
 * A PO counts when it is sent, confirmed or partially delivered
 * (PurchaseOrder::AWAITING_DELIVERY) and its expected date is before today.
 * Each gets one PurchaseOrderOverdue in the bell (Support\Notifier): a PO
 * that already has one stored is skipped on later runs.
 *
 * Scheduled daily at 07:00 in bootstrap/app.php. The app's clock is UTC, so
 * that is 3:00 PM in Manila. To run it by hand:
 * `php artisan notifications:check-overdue-pos`
 */
class CheckOverduePurchaseOrders extends Command
{
    protected $signature = 'notifications:check-overdue-pos';

    protected $description = 'Notify staff and admins about purchase orders past their expected delivery date.';

    public function handle(): int
    {
        $overdue = PurchaseOrder::with('supplier')
            // A partial delivery still leaves the rest late.
            ->whereIn('status', PurchaseOrder::AWAITING_DELIVERY)
            ->whereNotNull('expected_delivery_date')
            ->whereDate('expected_delivery_date', '<', now()->toDateString())
            ->get();

        $sent = 0;

        foreach ($overdue as $po) {
            $alreadyNotified = DatabaseNotification::query()
                ->where('type', PurchaseOrderOverdue::class)
                ->where('data->purchase_order_id', $po->purchase_order_id)
                ->exists();

            if ($alreadyNotified) {
                continue;
            }

            Notifier::staffAndAdmins(new PurchaseOrderOverdue($po));
            $sent++;
        }

        $this->info("Overdue PO check complete. {$sent} purchase order(s) flagged.");

        return self::SUCCESS;
    }
}
