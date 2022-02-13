<?php


namespace App\Repositories;


use App\Exceptions\CouldNotGetVisitSummaryDataForPDF;
use App\Models\Consult;
use App\Models\Pet;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class VisitRepository
{
    /**
     * @var Consult
     */
    protected $model;

    /**
     * VisitRepository constructor.
     *
     * @param Consult $visit
     */
    public function __construct(Consult $visit)
    {
        $this->model = $visit;
    }

    /**
     * Returns and array with the data for the visit summary pdf
     *
     * Get and organize all the necessary data in order to generate the
     * visit summary pdf to be downloaded.
     *
     * @return array
     *
     * @throws CouldNotGetVisitSummaryDataForPDF
     */
    public function getVisitDataForPdf(): array
    {
        try {
            $date = new \DateTime();
            $date->setTimezone(new \DateTimeZone($this->model->appointment->location->timezone));
            $date->setTimestamp($this->model->appointment->start_at);

            $date_formated = $date->format('Y-m-d H:i:s');

            $pet_problems = [];

            foreach ($this->model->getPetProblems() as $problem) {
                $pet_problems[] = [
                    'id' => $problem->id,
                    'name' => $problem->name
                ];
            }

            $prescription = [];

            if ($this->model->prescription) {
                $prescription['date'] = $this->model->prescription->date_of_prescription;
                $prescription['items'] = [];

                if ($this->model->prescription->items) {
                    foreach ($this->model->prescription->items as $item) {
                        $product = [];

                        if ($item->product) {
                            $product = [
                                'id' => $item->product->id,
                                'name' => $item->product->name,
                                'description' => $item->product->description,
                                'warning' => $item->product->warning,
                            ];
                        }

                        $prescription['items'][] = [
                            'quantity' => $item->qty,
                            'instructions' => $item->instructions,
                            'product' => $product
                        ];
                    }
                }
            }

            $future_appointments = [];

            if ($this->model->pet->future_appointments) {
                foreach ($this->model->pet->future_appointments as $appointment) {
                    $appointment_date = new \DateTime("@" . $appointment->start_at, new \DateTimeZone('GMT'));

                    $future_appointments[] = [
                        'date' => $appointment_date->format('m/d/Y \a\t g:i A'),
                        'type' => $appointment->type->name ?? ''
                    ];
                }
            }

            return [
                'consult' => [
                    'id' => $this->model->id,
                    'description' => $this->model->description,
                    'date' => $this->model->date,
                    'pet_problems' => $pet_problems,
                    'vet' => [
                        'id' => $this->model->veterinarian->id ?? '',
                        'name' => $this->model->veterinarian->name ?? '',
                    ],
                    'prescription' => $prescription,
                ],
                'pet' => [
                    'id' => $this->model->pet->id,
                    'microchip_id' => $this->model->pet->microchip_id,
                    'name' => $this->model->pet->name,
                    'image' => $this->getPetImageForPdf($this->model->pet)
                ],
                'appointment' => [
                    'id' => $this->model->appointment->id,
                    'start_at' => $date_formated,
                    'date' => $date->format('m/d/Y \a\t g:i A'),
                    'duration' => $this->model->appointment->duration / 60,
                    'description' => $this->model->appointment->description,

                    'type' => [
                        'id' => $this->model->appointment->type->id ?? '',
                        'name' => $this->model->appointment->type->name ?? '',
                    ],

                    'status' => [
                        'id' => $this->model->appointment->status->id,
                        'name' => $this->model->appointment->status->name,
                    ],
                ],
                'future_appointments' => $future_appointments,
                'location' => $this->model->appointment->location->primary_address . ', ' .
                    $this->model->appointment->location->name . ', ' .
                    $this->model->appointment->location->city . ', ' .
                    $this->model->appointment->location->state . ' ' .
                    $this->model->appointment->location->zip_code
            ];

        } catch (\Exception $e) {
            $message = 'Visit Summary PDF: Error getting the visit data, ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotGetVisitSummaryDataForPDF($message);
        }
    }

    /**
     * Returns the specific image url with size 390x230
     *
     * If there are not image with that size it returns the original url
     *
     * @param Pet $pet
     *
     * @return mixed|string|string[]
     */
    private function getPetImageForPdf(Pet $pet) {

        if (!empty($pet->photo_url)) {
            return !empty(Config::get('files.pet_profile_picture.sizes.390x230')) ?
                str_replace('.jpg', '_390x230.jpg', $pet->photo_url) :
                $pet->photo_url;
        }

        return '';
    }
}
