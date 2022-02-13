<?php

namespace App\Console\Commands;

use App\Classes\PayJunctionHelper;
use Illuminate\Console\Command;
use Twilio\Exceptions\RestException;

class SubscribePjTransaction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pj_webhook:transaction';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Subscribe to TRANSACTION webhook in PayJunction';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $client = new PayJunctionHelper();

        $url = config('app.url') . '/api/v1/payment/processed_webhook';
        $secret = config('services.payjunction.webhook_secret');
        $client->subscribeWebhook($url, 'TRANSACTION', $secret);

        echo $url.PHP_EOL;
    }
}
