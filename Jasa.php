<?php

namespace Pbo\marketplace;

require ('./PropertyConstant.php');
require_once('./payment.php');

use Pbo\marketplace\Produk;
use Pbo\marketplace\Payment;

class Jasa{

    use Produk;
    
    public function payment(Payment $payment){

        return $payment->pay();
    }
}
