<?php

namespace App\Services\Payments;

class RefundResult
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public bool $success,
        public ?string $gatewayRefundId = null,
        public array $raw = [],
        public ?string $error = null,
    ) {}
}
