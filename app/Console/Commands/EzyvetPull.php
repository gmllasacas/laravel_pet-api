<?php

namespace App\Console\Commands;

use App\Classes\DataPullerEzyvet;
use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Class EzyvetPull
 *
 * @package App\Console\Commands
 */
class EzyvetPull extends Command
{
    /**
     * The name and signature of the console command.
     *
     * The data to pull options are:
     *  pet_species
     *  pet_breeds
     *  pet_sexes
     *  appointment_types
     *  appointment_statuses
     *  appointment_resources
     *
     * @var string
     */
    protected $signature = 'ezyvet:pull {data_to_pull?} {extra_param?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $data_to_pull = $this->argument('data_to_pull');
        $extra_param = $this->argument('extra_param');

        $puller = new DataPullerEzyvet(new EzyVetClient(new EzyVetToken()));

        switch ($data_to_pull) {
            case 'pet_species':
                $puller->pullPetSpecies();
                break;
            case 'pet_breeds':
                $puller->pullPetBreeds();
                break;
            case 'pet_sexes':
                $puller->pullPetSexList();
                break;
            case 'pet_problems':
                $puller->pullPetProblemsList();
                break;
            case 'veterinarians':
                $puller->pullAppointmentResourcesList();
                $puller->pullVeterinariansList();
                break;
            case 'appointments':
                switch ($extra_param) {
                    case 'all':
                        $puller->pullAppointments('all');
                        break;
                    case 'appointment_type':
                        $puller->pullAppointments('appointment_type');
                        break;
                    case 'sales_resource':
                        $puller->pullAppointments('sales_resource');
                        break;
                    case 'contact_id':
                        $puller->pullAppointments('contact_id');
                        break;
                    default:
                        echo "There is missing a param, it could be.\r\n" .
                            "all\r\n" .
                            "appointment_type\r\n" .
                            "sales_resource\r\n" .
                            "contact_id\r\n";
                        break;
                }
                break;
            case 'appointment_types':
                $puller->pullAppointmentTypeList();
                break;
            case 'appointment_statuses':
                $puller->pullAppointmentStatusList();
                break;
            case 'appointment_resources':
                $puller->pullAppointmentResourcesList();
                break;
            case 'prescriptions':
                $puller->pullPrescriptionsList();
                break;
            case 'products':
                $puller->pullProductsList();
                break;
            case 'consults':
                $puller->pullConsultsList();
                break;
            case 'vaccinations':
                $puller->pullVaccinationsList();
                break;
            case 'medications':
                $puller->pullProductsList();
                $puller->pullConsultsList();
                $puller->pullPrescriptionsList();
                $puller->pullVaccinationsList();
                break;
            case 'contact_details_types':
                $puller->pullContactDetailsTypes();
                break;
            case 'payment_methods':
                $puller->pullPaymentMethods();
                break;
            case 'payments':
                $puller->pullPayments();
                $puller->pullInvoices();
                $puller->pullInvoiceLines();
                break;
            default:
                echo "Specify what data you are pulling.\r\n" .
                    "pet_species\r\n" .
                    "pet_breeds\r\n" .
                    "pet_sexes\r\n" .
                    "pet_problems\r\n" .
                    "veterinarians\r\n" .
                    "appointments\r\n" .
                    "appointment_types\r\n" .
                    "appointment_statuses\r\n" .
                    "appointment_resources\r\n" .
                    "prescriptions\r\n" .
                    "products\r\n" .
                    "consults\r\n" .
                    "vaccinations\r\n" .
                    "medications\r\n" .
                    "contact_details_types\r\n" .
                    "payment_methods\r\n" .
                    "payments\r\n";
                break;
        }

        Log::info(
            "php artisan ezyvet:pull $data_to_pull ran successfully. " .
            (!empty($extra_param) ? "Extra param $extra_param." : "")
        );

        return 0;
    }
}
