<?php

require_once '../vendor/autoload.php';

class Stripe
{
    private $apiKey;
    private $stripeService;

    private array $param = [
        'testmode' => 'on',
        'private_live_key' => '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',
        'public_live_key' => 'pk_live_51Iv0gOIZy4UgEr3aSBOluR3UXJi4nMC5RMzI92xaO3yRyxB2vjHF7fGORNHibdMf0xF6nWNdCTomcUnWaOUxJ2yB00Tzvs6RRr',
        'private_test_key' => 'sk_test_51Iv0gOIZy4UgEr3aQ96MEW0ldusj7EC7z7uvhn17LUFBJ0mopLeOknkke2fT0dgcANNNA0BGYquVuIjTtnbZTOoF00veFAtT4g',
        'public_test_key' => 'pk_test_51Iv0gOIZy4UgEr3acWGF5H9K6lB5p6eO1MWvBvLO1Yp49Dc638UNSIXmUXlZdv03uLR1iIB2zH11S2MO7I7fcxAV00gqp3yUjS'
    ];

    /**
     * Stripe constructor.
     * @param $apiKey
     * @param $stripeService
     */
    public function __construct()
    {
        $this->stripeService = new \Stripe\Stripe();
        $this->stripeService->setVerifySslCerts(false);
        if ($this->$param['testmode'] == "on") {
            $this->stripeService->setApiKey($this->$param['private_live_key']);
        } else {
            $this->stripeService->setApiKey($this->$param['private_test_key']);
        }

    }

    /**
     * @throws \Stripe\Exception\ApiErrorException
     */
    public function addCustomerDetail($customerArray): \Stripe\Customer
    {
        return \Stripe\Customer::create($customerArray);
    }

    /**
     * @throws \Stripe\Exception\ApiErrorException
     */
    public function chargeAmountFromCard($cardDetails)
    {
        $customerDetailsAry = array(
            'email' => $cardDetails['email'],
            'source' => $cardDetails['token']
        );
        try {
            $customerResult = $this->addCustomerDetail($customerDetailsAry);
            $charge = new \Stripe\Charge();
            $cardDetailsAry = array(
                'customer' => $customerResult->id,
                'amount' => $cardDetails['amount'] * 100,
                'currency' => $cardDetails['currency_code'],
                'description' => $cardDetails['item_name'],
                'metadata' => array(
                    'order_id' => $cardDetails['item_number']
                )
            );
            $result = $charge->create($cardDetailsAry);
        } catch (\Stripe\Exception\ApiConnectionException | Exception $e) {
            return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }

//$charge = \Stripe\Charge::create(array(
//'customer'  => $customer->id,
//'amount'  => $_POST["total_amount"] * 100,
//'currency'  => $_POST["currency_code"],
//'description' => $_POST["item_details"],
//'metadata'  => array(
//'order_id'  => $order_number
//)
}