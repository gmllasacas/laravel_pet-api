<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePaymentMethodRequest;
use App\Http\Requests\PaymentProcessedWebhookRequest;
use App\Http\Requests\PostInvoicePaymentRequest;
use App\Http\Resources\PaymentMethodCollection;
use App\Repositories\InvoiceRepository;
use App\Repositories\PaymentMethodRepository;
use App\Http\Resources\PaymentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Class PaymentController
 * @package App\Http\Controllers\api\v1
 */
class PaymentController extends Controller
{
    /**
     * @var PaymentMethodRepository
     */
    protected $method_repository;
    /**
     * @var InvoiceRepository
     */
    protected $invoice_repository;

    /**
     * PaymentController constructor.
     * @param PaymentMethodRepository $method_repository
     */
    public function __construct(PaymentMethodRepository $method_repository, InvoiceRepository $invoice_repository)
    {
        $this->method_repository = $method_repository;
        $this->invoice_repository = $invoice_repository;
    }

    /**
     * @param CreatePaymentMethodRequest $request
     * @return JsonResponse
     */
    public function createPaymentMethod(CreatePaymentMethodRequest $request): JsonResponse
    {
        try {
            $item = $this->method_repository->store($request->user(), $request->input());

            return response()->json(
                [
                    'message'           => "Payment method added successfully",
                    'payment_method_id' => $item->id
                ],
                200
            );

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 400);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function listPaymentMethods(Request $request): JsonResponse
    {
        try {
            $items = $this->method_repository->listByUser($request->user()->id);

            return (new PaymentMethodCollection($items))->response()->setStatusCode(200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 400);
        }
    }

    /**
     * @param Request $request
     * @param int $method_id
     * @return JsonResponse
     */
    public function deletePaymentMethod(Request $request, int $method_id): JsonResponse
    {
        try {
            $item = $this->method_repository->getByUserAndMethod($request->user()->id, $method_id);
            if (!$item) {
                return response()->json(['message' => 'Payment method not found'], 404);
            }

            $this->method_repository->setModel($item);
            $this->method_repository->delete();

            return response()->json(['message' => 'Payment method deleted successfully'], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 400);
        }
    }

    /**
     * Return payment history for the logged user
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return (new PaymentCollection($request->user()->payments))->response()->setStatusCode(200);
    }

    /**
     * Post transaction to pay for invoice
     *
     * @param PostInvoicePaymentRequest $request
     * @return JsonResponse
     */
    public function postInvoicePayment(PostInvoicePaymentRequest $request): JsonResponse
    {
        try {
            $invoice = $this->invoice_repository->getSpecific($request->user()->id, $request->input('invoice_id'));
            if (!$invoice) {
                return response()->json(['message' => 'Invoice not found'], 404);
            }
            if ($invoice->payment_posted) {
                return response()->json(['message' => 'Invoice is processing already!'], 400);
            }
            $this->invoice_repository->setModel($invoice);

            $payment_method = $this->method_repository->getByUserAndMethod($request->user()->id, $request->input('payment_method_id'));
            if (!$payment_method) {
                return response()->json(['message' => 'Payment method does not belong to current user'], 400);
            }

            $this->invoice_repository->postPayment($payment_method, $request->user());

            return response()->json(['message' => 'Payment posted successfully'], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 400);
        }
    }

    /**
     * Webhook to set payment processed
     *
     * @param PaymentProcessedWebhookRequest $request
     * @return JsonResponse
     */
    public function paymentProcessedWebhook(PaymentProcessedWebhookRequest $request): JsonResponse
    {
        try {
            Log::info('Payment webhook init, data: ' . json_encode($request->input()));

            $secret = config('services.payjunction.webhook_secret');
            if (empty($secret)) {
                Log::error('Payment webhook secret is not configured.');
                return response()->json('Webhook secret not configured', 500);
            }

            $hash = hash_hmac('sha256', $request->getContent(), $secret);

            if (!hash_equals($hash, (string) $request->header('X-Pj-Signature'))) {
                return response()->json('Access forbidden', 403);
            }
            $this->invoice_repository->setPaid($request->input());

            Log::info('Payment webhook paid, data: ' . json_encode($request->input()));

            return response()->json(['message' => 'Success'], 200);
        } catch (\Throwable $e) {
            Log::error('Payment webhook error, error: ' . $e->getMessage());

            return response()->json($e->getMessage(), 400);
        }
    }
}
