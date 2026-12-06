<?php

namespace Tests\Feature;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * notifications:check-overdue-pos tells staff and admins about a purchase
 * order still waiting on its supplier after its expected delivery date. The
 * notice says the status the way the PO page does.
 */
class OverduePurchaseOrderTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;
    private Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-06 07:00:00');

        $this->staff = User::create([
            'fullname' => 'Staff', 'email' => 's@example.test', 'password' => 'password',
            'role' => 'staff', 'contact_number' => '09123456789', 'phone_verified' => true,
        ]);
        $this->supplier = Supplier::create(['name' => 'Acme', 'email' => 'acme@example.test']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_the_notice_says_the_status_in_words(): void
    {
        $po = $this->purchaseOrder('partially_delivered', expected: '2026-12-05');

        $this->artisan('notifications:check-overdue-pos')->assertSuccessful();

        $notice = $this->staff->notifications()->sole();
        $this->assertSame("PO {$po->po_number} overdue", $notice->data['title']);
        $this->assertSame('Expected Dec 5, 2026 — still Partially Delivered.', $notice->data['body']);
    }

    private function purchaseOrder(string $status, string $expected): PurchaseOrder
    {
        return PurchaseOrder::create([
            'po_number' => 'PO-TEST-' . strtoupper(uniqid()), 'supplier_id' => $this->supplier->supplier_id,
            'status' => $status, 'total_cost' => 100, 'created_by' => $this->staff->id,
            'expected_delivery_date' => $expected,
        ]);
    }
}
