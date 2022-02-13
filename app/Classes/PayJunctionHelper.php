<?php


namespace App\Classes;


use App\Exceptions\VaultNotAvailableInPayJunctionException;
use App\Models\PaymentTransaction;
use App\Models\PjWebhook;
use App\Models\User;
use BrandedCrate\PayJunction\Client;
use BrandedCrate\PayJunction\Exception;
use phpseclib3\Math\BinaryField\Integer;

/**
 * Class PayJunctionHelper
 * @package App\Classes
 */
class PayJunctionHelper
{
    /**
     * @var Client
     */
    protected $client;

    /**
     * PayJunction customer id
     *
     * @var integer
     */
    protected $customer_id;

    /**
     * PayJunctionHelper constructor.
     * @param User|null $user
     */
    public function __construct(User $user = null)
    {
        $this->client = new Client([
            'username' => config('services.payjunction.username'),
            'password' => config('services.payjunction.password'),
            'appkey'   => config('services.payjunction.key'),
            'endpoint' => config('services.payjunction.endpoint'),
        ]);

        if ($user) {
            if (!$user->payjunction_id) {
                $this->createCustomer($user);
            }

            $this->customer_id = $user->payjunction_id;
        }
    }


    /**
     * create PayJunction customer
     *
     * @param User $user
     */
    public function createCustomer(User $user) : void
    {
        $params = [
            'email' => $user->email,
            'identifier' => $user->id.'_'.$user->email,
            'firstName' => $user->first_name,
            'lastName' => $user->last_name,
            'phone' => $user->phone_number,
        ];

        $customer = $this->client->customer()->create($params);

        if ($customer) {
            $user->payjunction_id = $customer->customerId;
            $user->save();
        }

        $this->customer_id = $user->payjunction_id;
    }

    /**
     * Creating new payment method for user
     *
     * @param array $data
     * @return object
     */
    public function createVault(array $data) : object
    {
        $vault = $this->client->customerVault()->create($this->customer_id, $data);

        return $vault;
    }

    /**
     * Deleting payment method for user
     *
     * @param int $vault_id
     */
    public function deleteVault(int $vault_id) : void
    {
        $this->client->customerVault()->delete($this->customer_id, $vault_id);
    }

    /**
     * Creating new transaction
     *
     * @param float $amount
     * @param int $vault_id
     * @param int $user_id
     * @param string $type
     * @param array|null $data
     *
     * @return PaymentTransaction
     *
     * @throws VaultNotAvailableInPayJunctionException
     * @throws \Throwable
     */

    public function createTransaction(float $amount, int $vault_id, int $user_id, string $type, array $data = null) : PaymentTransaction
    {
        try {
            $transaction = $this->client->transaction()->create([
                'vaultId' => $vault_id,
                'amountBase' => number_format($amount, 2),
            ]);

            $transaction = PaymentTransaction::create([
                'user_id' => $user_id,
                'transaction_id' => $transaction->transactionId,
                'amount' => $amount,
                'status' => $transaction->status,
                'type' => $type,
                'additional_data' => $data ? json_encode($data) : $data
            ]);

            return $transaction;

        } catch (\Throwable $e) {

            if ($e->response && $e->response->errors) {
                foreach ($e->response->errors as $error) {

                    if (
                        $error->parameter && $error->parameter == 'vaultId' &&
                        $error->type && $error->type == 'invalid'
                    ) {
                        throw new VaultNotAvailableInPayJunctionException(
                            'PayJunction error, ' .
                            $error->message . ', ' .
                            $e->getMessage()
                        );
                    }

                }
            }

            throw $e;
        }
    }


    /**
     * Subscribe to PayJunction webhooks
     *
     * @param string $url
     * @param string $event
     * @param string|null $secret
     * @return array|bool|mixed
     */
    public function subscribeWebhook(string $url, string $event, string $secret = null)
    {
//        $this->client->del('/webhooks/873ce9ad-3557-448b-a690-f2da88abf4fc');
//        var_dump($this->client->get('/webhooks')) or die();

        $webhook = $this->client->post('/webhooks', [
            'event' => $event,
            'url' => $url,
            'secret' => $secret,
        ]);

        $pj_webhook = new PjWebhook();
        $pj_webhook->webhook_id = $webhook->webhookId;
        $pj_webhook->event = $event;
        $pj_webhook->url = $webhook->url;
        $pj_webhook->save();
    }
}
