<?php

namespace App\Repositories;

use App\Classes\PayJunctionHelper;
use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use App\Exceptions\CouldNotGetInvoiceException;
use App\Exceptions\CouldNotPayException;
use App\Exceptions\EzyVetTokenCouldNotGetANewTokenException;
use App\Models\Invoice;
use App\Models\PaymentTransaction;
use App\Models\PjPaymentMethod;
use App\Models\User;
use BrandedCrate\PayJunction\Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class InvoiceRepository
 * @package App\Repositories
 */
class InvoiceRepository
{
    /**
     * @var Invoice
     */
    protected $model;

    /**
     * InvoiceRepository constructor.
     *
     * @param Invoice $item
     */
    public function __construct(Invoice $item)
    {
        $this->model = $item;
    }

    /**
     * Set repository model
     *
     * @param Invoice $item
     */
    public function setModel(Invoice $item)
    {
        $this->model = $item;
    }

    /**
     * @param int $user_id
     * @param int $invoice_id
     * @return mixed
     * @throws CouldNotGetInvoiceException
     */
    public function getSpecific(int $user_id, int $invoice_id)
    {
        try {
            $query = Invoice::select('invoices.*')
                ->leftJoin('pets as pt', 'pt.ezyvet_animal_id', '=', 'invoices.ezyvet_animal_id')
                ->leftJoin('pet_parents as pr', 'pr.pet_id', '=', 'pt.id')
                ->where('invoices.id', $invoice_id)
                ->where('pr.user_id', $user_id);

            return $query->first();
        } catch (\Throwable $e) {
            $message = 'Get Specific Invoice: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotGetInvoiceException($message);
        }
    }

    /**
     * Post invoice payment to processing
     *
     * @param PjPaymentMethod $payment_method
     * @param User $user
     * @throws CouldNotPayException
     */
    public function postPayment(PjPaymentMethod $payment_method, User $user): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $total = !$this->model->includes_tax ? $this->model->subtotal : $this->model->subtotal + $this->model->tax;
            $pj = new PayJunctionHelper($user);
            $transaction = $pj->createTransaction(
                $total,
                $payment_method->vault_id,
                $user->id,
                PaymentTransaction::TYPE_INVOICE,
                ['invoice_id' => $this->model->id]
            );

            //avoid double transactions
            $this->model->payment_posted = 1;
            $this->model->transaction_id = $transaction->transaction_id;
            $this->model->save();

            DB::connection()->getPdo()->commit();
        } catch (Exception $e) {
            DB::connection()->getPdo()->rollBack();

            $error = isset($e->getResponse()->errors[0]->message) ? $e->getResponse()->errors[0]->message : $e->getMessage();
            $message = 'PayJunction error: ' . $error . ' ' . $e->getCode();

            Log::error($message);

            throw new CouldNotPayException($message);
        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Pay Invoice: ' . $e->getMessage();

            Log::error($message);

            throw new \Exception($message);
        }
    }

    /**
     * Set transaction and invoice as paid
     *
     * @param array $data
     * @throws \Exception
     */
    public function setPaid(array $data): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $transaction = PaymentTransaction::query()
                ->where('transaction_id', $data['data']['transactionId'])
                ->first();

            if ($transaction) {
                $transaction->status = 'PAID';
                $transaction->save();

                $user = $transaction->user;

                $additional_data = json_decode($transaction->additional_data, true);

                if ($invoice_id = data_get($additional_data, 'invoice_id')) {
                    $invoice = Invoice::find($invoice_id);

                    if ($invoice) {
                        $invoice->payment_posted = 1;
                        $invoice->ezyvet_communication_id = $this->updatePaidInvoice([
                            'ezyvet_consult_id' => $invoice->ezyvet_consult_id,
                            'content' => "Invoice $invoice_id has been paid",
                            'destination' => $user->email ?? 'test@test.com',
                        ]);
                        $invoice->save();
                    }
                }

                Log::info(
                    'Set Invoice Paid: Updated successfully, ' .
                    'data: ' . json_encode($data)
                );
            }

            DB::connection()->getPdo()->commit();
        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Set Invoice Paid: ' . $e->getMessage();

            Log::error($message);

            throw new \Exception($message);
        }
    }

    /**
     * Create the pre-visit plan of a pet
     *
     * @param array $data
     *
     * @return int | null
     *
     */
    public function updatePaidInvoice(array $data)
    {
        try {
            $ezyvet_client = new EzyVetClient(new EzyVetToken());

            $comm_data = [];
            $comm_data['associated_type'] = 'Consult';
            $comm_data['associated_id'] = $data['ezyvet_consult_id'];
            $comm_data['contact_detail_type_id'] = 1;
            $comm_data['communicating_type'] = 'Consult';
            $comm_data['communicating_id'] = $data['ezyvet_consult_id'];
            $comm_data['destination'] = $data['destination'];
            $comm_data['direction'] = 'Outgoing';
            $comm_data['user_resource'] = 5;
            $comm_data['content'] = $data['content'];
            $comm_data['content_format'] = 'PlainText';
            $comm_data['status'] = 'Pending';

            $communication = $ezyvet_client->createCommunication($comm_data);

            Log::info(
                'Updating Invoice: Communication created successfully, ' .
                'data: ' . json_encode($data)
            );

            return $communication['id'];
        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            $message = 'Updating Invoice: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            return null;
        } catch (\Throwable $e) {
            $message = 'Updating Invoice: Internal error, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);
            return null;
        }
    }
}
