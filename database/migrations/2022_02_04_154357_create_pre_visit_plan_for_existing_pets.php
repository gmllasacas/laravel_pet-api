<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Pet;
use App\Models\PetPreVisitPlan;
use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use Symfony\Component\Console\Output\ConsoleOutput;

class CreatePreVisitPlanForExistingPets extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $output = new ConsoleOutput();
        $ezyvet_client = new EzyVetClient(new EzyVetToken());
        $previsit_plan = [];

        try {
            foreach (Pet::all() as $pet) {
                $preVisitPlan = $pet->pre_visit_plan;

                if (is_null($preVisitPlan)) {
                    $output->writeln("pet->id: " . json_encode($pet->id));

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
                    $output->writeln("communication->id: " . json_encode($communication['id']));

                    $previsit_model->fill($previsit_plan);
                    $previsit_model->save();
                    $previsit_model->refresh();
                }
            }
        } catch (\Throwable $e) {
            $message = 'Creating pet pre-visit plan: Internal error, ' .
                'data: ' . json_encode($previsit_plan) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);
            $output->writeln("error: " . json_encode($message));
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
