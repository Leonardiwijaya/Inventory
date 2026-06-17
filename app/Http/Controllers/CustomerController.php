<?php

namespace App\Http\Controllers;

use App\Http\Helpers\RequestHelper;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\DB;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\UrlParam;
use Throwable;

#[Group('Customer')]
class CustomerController extends Controller
{
    public function __construct() {

    }

    #[Endpoint('Index')]
    public function index(Request $request): ResourceCollection
    {
        $categories = Customer::query();

        return CustomerResource::collection($categories->paginate(RequestHelper::limit($request)));
    }

    #[Endpoint('Show')]
    #[UrlParam('customer', 'uuid', '', true)]
    public function show(Customer $customer)
    {
        return new CustomerResource($customer);
    }

    #[Endpoint('Store')]
    #[BodyParam('name', 'string', '', true, example: 'Leon')]
    #[BodyParam('phone', 'string', '', false, example: '082356781234')]
    #[BodyParam('address', 'string', '', false, example: 'Medan')]
    public function store(Request $request): CustomerResource
    {
        DB::beginTransaction();
        try {
            $customer = new Customer($request->all());
            $customer->saveOrFail();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new CustomerResource($customer);

        return $resource->additional([
            'message' => __('success.store_customer_success'),
        ]);
    }

    #[Endpoint('Update')]
    #[UrlParam('customer', 'uuid', '', true)]
    #[BodyParam('name', 'string', '', true, example: 'Leon')]
    #[BodyParam('phone', 'string', '', false, example: '082356781234')]
    #[BodyParam('address', 'string', '', false, example: 'Medan')]
    public function update(Customer $customer, Request $request): CustomerResource
    {
        DB::beginTransaction();
        try {
            $customer->fill($request->all());
            $customer->saveOrFail();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new CustomerResource($customer);

        return $resource->additional([
            'message' => __('success.update_customer_success'),
        ]);
    }

    #[Endpoint('Destroy')]
    #[UrlParam('customer', 'uuid', '', true)]
    public function destroy(Customer $customer): JsonResponse
    {
        DB::beginTransaction();
        try {
            $customer->delete();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        return response()->json([
            'message' => __('success.destroy_customer_success'),
        ]);
    }
}
