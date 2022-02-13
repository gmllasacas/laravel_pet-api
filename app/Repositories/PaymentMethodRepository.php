<?php


namespace App\Repositories;


use App\Classes\PayJunctionHelper;
use App\Exceptions\CouldNotGetPaymentMethodException;
use App\Exceptions\CouldNotSavePaymentMethodException;
use App\Models\PjPaymentMethod;
use App\Models\User;
use BrandedCrate\PayJunction\Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class PaymentMethodRepository
 * @package App\Repositories
 */
class PaymentMethodRepository
{
    /**
     * @var PjPaymentMethod
     */
    protected $model;

    /**
     * PaymentMethodRepository constructor.
     *
     * @param PjPaymentMethod $item
     */
    public function __construct(PjPaymentMethod $item)
    {
        $this->model = $item;
    }

    /**
     * Set repository model
     *
     * @param PjPaymentMethod $item
     */
    public function setModel(PjPaymentMethod $item)
    {
        $this->model = $item;
    }

    /**
     * Create new payment method in PayJunction and in our DB
     *
     * @param User $user
     * @param array $input
     * @return PjPaymentMethod
     * @throws CouldNotSavePaymentMethodException
     */
    public function store(User $user, array $input) : PjPaymentMethod
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $pj = new PayJunctionHelper($user);

            $exp_date = explode('/', $input['expiration_date']);
            $data = [
                'cardNumber' => $input['card_number'],
                'cardExpMonth' => $exp_date[0],
                'cardExpYear' => $exp_date[1],
            ];

            $vault = $pj->createVault($data);

            $method = new PjPaymentMethod();
            $method->user_id = $user->id;
            $method->vault_id = $vault->vaultId;
            $method->type = $vault->type;
            $method->account_type = $vault->accountType;
            $method->last_four = $vault->lastFour;
            $method->expiration_date = $input['expiration_date'];
            $method->save();

            DB::connection()->getPdo()->commit();

            return $method;
        } catch (Exception $e) {
            DB::connection()->getPdo()->rollBack();

            $error = isset($e->getResponse()->errors[0]->message) ? $e->getResponse()->errors[0]->message : $e->getMessage();
            $message = 'PayJunction error: ' . $error .' '. $e->getCode();

            Log::error($message);

            throw new CouldNotSavePaymentMethodException($message);
        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Store payment method: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotSavePaymentMethodException($message);
        }
    }

    /**
     * @param int $user_id
     * @return mixed
     * @throws CouldNotGetPaymentMethodException
     */
    public function listByUser(int $user_id) : object
    {
        try {
            $query = $this->model
                ->where('user_id', $user_id);

            return $query->get();
        } catch (\Throwable $e) {
            $message = 'List Payment Methods per User: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotGetPaymentMethodException($message);
        }
    }

    /**
     * @param int $user_id
     * @param int $method_id
     * @return mixed
     * @throws CouldNotGetPaymentMethodException
     */
    public function getByUserAndMethod(int $user_id, int $method_id)
    {
        try {
            $query = $this->model
                ->where('user_id', $user_id)
                ->where('id', $method_id);

            return $query->first();
        } catch (\Throwable $e) {
            $message = 'List Payment Methods per User: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotGetPaymentMethodException($message);
        }
    }

    /**
     * Delete payment method from our DB and from PayJunction
     *
     * @throws CouldNotSavePaymentMethodException
     */
    public function delete() : void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $pj = new PayJunctionHelper($this->model->user);
            $pj->deleteVault($this->model->vault_id);
            $this->model->delete();

            DB::connection()->getPdo()->commit();
        } catch (Exception $e) {
            DB::connection()->getPdo()->rollBack();

            $error = isset($e->getResponse()->errors[0]->message) ? $e->getResponse()->errors[0]->message : $e->getMessage();
            $message = 'PayJunction error: ' . $error .' '. $e->getCode();

            Log::error($message);

            throw new CouldNotSavePaymentMethodException($message);
        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Delete payment method: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotSavePaymentMethodException($message);
        }
    }

    /**
     * @param int $user_id
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|null
     */
    public static function getDefaultPaymentMethod(int $user_id)
    {
        $q = PjPaymentMethod::query()
            ->where('user_id', $user_id)
            ->orderBy('created_at', 'ASC');

        return $q->first();
    }
}
