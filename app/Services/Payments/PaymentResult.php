<?php

namespace App\Services\Payments;

class PaymentResult
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public string $token,
        public string $redirectUrl,
        public array $raw = [],
    ) {}
}
