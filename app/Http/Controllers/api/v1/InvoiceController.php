<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Return a specific invoice
     *
     * @param Request $request
     * @param int $invoice_id
     *
     * @return JsonResponse
     */
    public function show(Request $request, int $invoice_id): JsonResponse
    {
        $invoice = Invoice::where('id', $invoice_id)
            ->where('ezyvet_contact_id', $request->user()->ezyvet_contact_id)
            ->first();

        if (!$invoice) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        return (new InvoiceResource($invoice))->response()->setStatusCode(200);
    }
}
