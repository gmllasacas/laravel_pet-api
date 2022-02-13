<?php

namespace App\Events;

use App\Models\Invoice;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class InvoiceApproved
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @var Invoice
     */
    public $invoice;

    /**
     * InvoiceApproved constructor.
     *
     * @param Invoice $invoice
     *
     * @return void
     */
    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;

        Log::info(
            "Invoice approved, " .
            "invoice_id: " . $invoice->id
        );
    }
}
