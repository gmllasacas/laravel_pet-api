<?php

namespace App\Console\Commands;

use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use App\Classes\MembershipPlan\MembershipPlanUpdater;
use Illuminate\Console\Command;

class MembershipPlansUpgrade extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'membership-plans:upgrade';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and expire membership plans';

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
        echo "Upgrade plans.\r\n";

        $updater = new MembershipPlanUpdater(new EzyVetClient(new EzyVetToken()));
        $updater->upgrade();

        return 0;
    }
}
