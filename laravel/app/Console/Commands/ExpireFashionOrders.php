<?php
namespace App\Console\Commands;

use App\Services\VnpayService;
use Illuminate\Console\Command;

class ExpireFashionOrders extends Command
{
    protected $signature = 'fashion:expire-orders';
    protected $description = 'Huy don VNPay qua han giu hang va hoan ton kho';

    public function handle(VnpayService $vnpay): int
    {
        $this->info('Expired orders: '.$vnpay->expireDue());
        return self::SUCCESS;
    }
}
