<?php

namespace Pbo\marketplace;

require_once('./Payment.php');

use Pbo\marketplace\Payment;

class virtualaccount extends Payment{

    public function pay() {
        return "bayar via VA";
    }
}
