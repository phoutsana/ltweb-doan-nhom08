<?php
return [
    'tmn_code' => env('VNP_TMN_CODE', ''),
    'hash_secret' => env('VNP_HASH_SECRET', ''),
    'pay_url' => env('VNP_PAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
    'return_url' => env('VNP_RETURN_URL', 'http://127.0.0.1:8001/vnpay-return'),
];
