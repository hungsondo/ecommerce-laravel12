<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Stripe\Exception\ApiErrorException;
use Stripe\StripeClient;

class StripeService
{
    protected $stripeClient;

    public function __construct()
    {
        $this->stripeClient = new StripeClient(config('services.stripe.secret'));
    }

    /**
     * @throws ApiErrorException
     */
    public function balance()
    {
        try {
            $response = Http::withOptions([
                'verify' => 'C:\Users\dhson2\Downloads\cacert.pem',
            ])->get('https://sentry.io');

            dd($response->status());

//            $balance = $this->stripeClient->balance->retrieve('txn_1MiN3gLkdIwHu7ixxapQrznl', []);
//            var_dump($balance);
//
//            $balanceTransactions = $this->stripeClient->balanceTransactions->all(['limit' => 3]);
//            dd($balanceTransactions);
//            dd(1);
            $customer = $this->stripeClient->customers->all(['limit' => 100]);
//            dd(2);
            dd($customer);
            return $customer;
        } catch (ApiErrorException $e) {
            dd($e->getMessage());
        }
    }
}
