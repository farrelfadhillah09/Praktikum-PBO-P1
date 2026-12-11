<?php

namespace Pbo\marketplace;

require_once('./Payment.php');

use Pbo\marketplace\Payment;

class Qris extends Payment{

    public function pay() {
        return "bayar via QRIS";
    }
}
