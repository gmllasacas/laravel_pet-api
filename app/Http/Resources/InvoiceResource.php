<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $pet = [];

        if ($this->pet) {
            $pet = [
                'id' => $this->pet->id,
                'name' => $this->pet->name,
                'photo_url' => $this->pet->photo_url,
            ];
        }

        $result = [
            'pet'                   => $pet,
            'invoice_detail'            => [
                'id'                => $this->id,
                'code'              => $this->code,
                'subtotal'          => $this->subtotal + $this->tax,    // Temporal fix
                'tax'               => $this->tax,
                'total'             => $this->subtotal + $this->tax,
                'includes_tax'      => $this->includes_tax,
                'payment_terms_id'  => $this->payment_terms_id,
                'date'              => date('Y-m-d', $this->date),
                'date_due'          => date('Y-m-d', $this->date_due),
                'date_approved'     => date('Y-m-d', $this->date_approved),
            ],
            'items'                 => [],
            'payments'              => [],
        ];

        foreach ($this->invoice_lines as $item) {
            $result['items'][] = [
                "id"                    => $item->id,
                "product_id"            => $item->product_id,
                "name"                  => $item->name,
                "quantity"              => $item->quantity,
                "discount"              => $item->discount,
                "price"                 => $item->price,
                "price_tax"             => $item->price_tax,
                "standard_price"        => $item->standard_price,
                "standard_price_tax"    => $item->standard_price_tax,
                "total"                 => $item->total,
                "total_tax"             => $item->total_tax,
                "tax_percent"           => $item->tax_percent
            ];
        }

        foreach ($this->payments as $payment) {
            $method = [];

            if ($payment->payment_detail->payment_method) {
                $method = [
                    'id' => $payment->payment_detail->payment_method->id,
                    'name' => $payment->payment_detail->payment_method->name,
                    'uses_eftpos_machine' => (boolean)$payment->payment_detail->payment_method->uses_eftpos_machine,
                    'type' => $payment->payment_detail->payment_method->type,
                    'commission_rate' => $payment->payment_detail->payment_method->commission_rate,
                    'surcharge_amount' => $payment->payment_detail->payment_method->surcharge_amount,
                    'surcharge_type' => $payment->payment_detail->payment_method->surcharge_type,
                ];
            }

            $result['payments'][] = [
                'allocated_amount'  => $payment->allocated_amount,
                'detail'            => [
                    'id'                => $payment->payment_detail->id,
                    'details'           => $payment->payment_detail->details,
                    'comments'          => $payment->payment_detail->comments,
                    'amount'            => $payment->payment_detail->amount,
                    'date'              => date('Y-m-d', $payment->payment_detail->date),
                    'allocated'         => $payment->payment_detail->allocated,
                    'cash_amount'       => $payment->payment_detail->cash_amount,
                    'cash_change'       => $payment->payment_detail->cash_change,
                    'rounding_factor'   => $payment->payment_detail->rounding_factor,
                    'status'            => $payment->payment_detail->status,
                    'method'            => $method,
                ],
            ];
        }

        return $result;
    }
}
