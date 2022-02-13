<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PaymentCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'data' => array_map(function ($payment) {
                $result = [
                    'id'                => $payment->id,
                    'details'           => $payment->details,
                    'comments'          => $payment->comments,
                    'amount'            => $payment->amount,
                    'date'              => date('Y-m-d', $payment->date),
                    'allocated'         => $payment->allocated,
                    'cash_amount'       => $payment->cash_amount,
                    'cash_change'       => $payment->cash_change,
                    'rounding_factor'   => $payment->rounding_factor,
                    'status'            => $payment->status,
                    'method'            => [],
                    'invoices'          => []
                ];

                if ($payment->payment_method) {
                    $result['method'] = [
                        'id' => $payment->payment_method->id,
                        'name' => $payment->payment_method->name,
                        'uses_eftpos_machine' => (boolean)$payment->payment_method->uses_eftpos_machine,
                        'type' => $payment->payment_method->type,
                        'commission_rate' => $payment->payment_method->commission_rate,
                        'surcharge_amount' => $payment->payment_method->surcharge_amount,
                        'surcharge_type' => $payment->payment_method->surcharge_type,
                    ];
                }

                foreach ($payment->invoices as $invoice) {
                    $pet = [];
                    $detail = [];

                    if ($invoice->invoice_detail) {

                        if ($invoice->invoice_detail->pet) {
                            $pet = [
                                'id' => $invoice->invoice_detail->pet->id,
                                'name' => $invoice->invoice_detail->pet->name,
                                'photo_url' => $invoice->invoice_detail->pet->photo_url,
                            ];
                        }

                        $detail = [
                            'id'                => $invoice->invoice_detail->id,
                            'code'              => $invoice->invoice_detail->code,
                            'subtotal'          => $invoice->invoice_detail->subtotal + $invoice->invoice_detail->tax,  // Temporal fix
                            'tax'               => $invoice->invoice_detail->tax,
                            'total'             => $invoice->invoice_detail->subtotal + $invoice->invoice_detail->tax,
                            'includes_tax'      => $invoice->invoice_detail->includes_tax,
                            'payment_terms_id'  => $invoice->invoice_detail->payment_terms_id,
                            'date'              => date('Y-m-d', $invoice->invoice_detail->date),
                            'date_due'          => date('Y-m-d', $invoice->invoice_detail->date_due),
                            'date_approved'     => date('Y-m-d', $invoice->invoice_detail->date_approved),
                        ];
                    }

                    $result['invoices'][] = [
                        'allocated_amount'  => $invoice->allocated_amount,
                        'pet'               => $pet,
                        'detail'            => $detail,
                    ];
                }

                return $result;
            }, $this->all())
        ];
    }
}
