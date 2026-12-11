<?php

namespace Pbo\marketplace;

interface PaymentInterface
{

    public function pay();
}
class Payment implements PaymentInterface
{

    public function pay()
    {
        return "metode pembayaran ";
    }
}

