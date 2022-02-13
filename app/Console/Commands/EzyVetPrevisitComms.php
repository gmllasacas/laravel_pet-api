<?php

namespace App\Console\Commands;

use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use App\Models\Pet;
use App\Models\PetPreVisitPlan;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Output\ConsoleOutput;

/**
 * Class EzyVetPrevisitComms
 *
 * Create communications on EzyVet for the previsit-plan of already existing pets, then stores the ID on the app DB
 *
 * @package App\Console\Commands
 */
class EzyVetPrevisitComms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ezyvet:previsit_comms {page?} {elements?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create communications on EzyVet for the previsit-plan of already existing pets, then stores the ID on the app DB';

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
        $elements = $this->argument('elements') ?? null;
        $page = $this->argument('page') ?? null;
        $output = new ConsoleOutput();
        $ezyvet_client = new EzyVetClient(new EzyVetToken());
        $previsit_plan = [];

        try {
            DB::connection()->beginTransaction();

            $pets = Pet::doesntHave('pre_visit_plan')->get();

            if ($page && $elements) {
                $pets = $pets->forPage($page, $elements)->all();
            }

            $output->writeln(count($pets) . ' pets.');

            foreach ($pets as $pet) {
                $preVisitPlan = $pet->pre_visit_plan;

                if (is_null($preVisitPlan)) {
                    $output->writeln("Pet: " . json_encode($pet->id));

                    if (is_null($pet->ezyvet_animal_id)) {
                        $output->writeln("No ezyvet_animal_id set");
                    } else {
                        $previsit_model = new PetPreVisitPlan();
                        $previsit_plan['pet_id'] = $pet->id;
                        $previsit_plan['notes'] = 'Pre-visit plan';
                        $previsit_plan['active'] = '1';

                        $comm_data = [];
                        $comm_data['associated_type'] = 'Animal';
                        $comm_data['associated_id'] = $pet->ezyvet_animal_id;
                        $comm_data['contact_detail_type_id'] = 1;
                        $comm_data['communicating_type'] = 'Animal';
                        $comm_data['communicating_id'] = $pet->ezyvet_animal_id;
                        $comm_data['destination'] = 'test@test.com';
                        $comm_data['direction'] = 'Incoming';
                        $comm_data['user_resource'] = 5;
                        $comm_data['content'] = 'Pre-visit plan';
                        $comm_data['content_format'] = 'PlainText';
                        $comm_data['status'] = 'Done';

                        $communication = $ezyvet_client->createCommunication($comm_data);

                        $previsit_plan['ezyvet_communication_id'] = $communication['id'];
                        $output->writeln("Communication: " . json_encode($communication['id']));

                        $previsit_model->fill($previsit_plan);
                        $previsit_model->save();
                        $previsit_model->refresh();
                    }
                }
            }

            DB::connection()->commit();
            $output->writeln("php artisan ezyvet:previsit_comms ran successfully.");
        } catch (\Throwable $e) {
            DB::connection()->rollBack();
            $output->writeln("Error: " . json_encode($e->getMessage()));
        }
        return 0;
    }
}
