<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function createSnapToken(array $params): string
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        if (empty(Config::$serverKey)) {
            throw new \RuntimeException(
                'Midtrans Server Key belum dikonfigurasi.'
            );
        }

        $response = Snap::createTransaction($params);

        return $response->token;
    }
}