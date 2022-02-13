<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactUsRequest;
use App\Mail\ContactUsMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;

class CommonController extends Controller
{
    /**
     * @param ContactUsRequest $request
     * @return JsonResponse
     */
    public function contactUs(ContactUsRequest $request): JsonResponse
    {
        Mail::to(config('mail.from.address'))->send(new ContactUsMail($request->input()));

        return response()->json(['message' => 'Contact was submitted successfully'], 200);
    }
}
