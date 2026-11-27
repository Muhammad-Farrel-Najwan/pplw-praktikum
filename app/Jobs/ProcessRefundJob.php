<?php

namespace App\Jobs;

use App\Enums\RefundStatus;
use App\Models\Refund;
use App\Services\RefundService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class ProcessRefundJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [5, 15, 30];

    public function __construct(public Refund $refund) {}

    public function handle(RefundService $refundService): void
    {
        $refundService->process($this->refund);
    }

    public function failed(?Throwable $exception): void
    {
        $this->refund->update([
            'status' => RefundStatus::Failed,
            'processed_at' => now(),
            'raw_response' => array_merge($this->refund->raw_response ?? [], [
                'error' => $exception?->getMessage(),
            ]),
        ]);
    }
}
