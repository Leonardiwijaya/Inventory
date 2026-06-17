<?php

namespace App\Http\Controllers;

use App\Http\Helpers\RequestHelper;
use App\Http\Resources\SupplierResource;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\DB;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\UrlParam;
use Throwable;

#[Group('Supplier')]
class SupplierController extends Controller
{
    public function __construct() {

    }

    #[Endpoint('Index')]
    public function index(Request $request): ResourceCollection
    {
        $categories = Supplier::query();

        return SupplierResource::collection($categories->paginate(RequestHelper::limit($request)));
    }

    #[Endpoint('Show')]
    #[UrlParam('supplier', 'uuid', '', true)]
    public function show(Supplier $supplier)
    {
        return new SupplierResource($supplier);
    }

    #[Endpoint('Store')]
    #[BodyParam('name', 'string', '', true, example: 'Leon')]
    #[BodyParam('phone', 'string', '', false, example: '082356781234')]
    #[BodyParam('address', 'string', '', false, example: 'Medan')]
    public function store(Request $request): SupplierResource
    {
        DB::beginTransaction();
        try {
            $supplier = new Supplier($request->all());
            $supplier->saveOrFail();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new SupplierResource($supplier);

        return $resource->additional([
            'message' => __('success.store_supplier_success'),
        ]);
    }

    #[Endpoint('Update')]
    #[UrlParam('supplier', 'uuid', '', true)]
    #[BodyParam('name', 'string', '', true, example: 'Leon')]
    #[BodyParam('phone', 'string', '', false, example: '082356781234')]
    #[BodyParam('address', 'string', '', false, example: 'Medan')]
    public function update(Supplier $supplier, Request $request): SupplierResource
    {
        DB::beginTransaction();
        try {
            $supplier->fill($request->all());
            $supplier->saveOrFail();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new SupplierResource($supplier);

        return $resource->additional([
            'message' => __('success.update_supplier_success'),
        ]);
    }

    #[Endpoint('Destroy')]
    #[UrlParam('supplier', 'uuid', '', true)]
    public function destroy(Supplier $supplier): JsonResponse
    {
        DB::beginTransaction();
        try {
            $supplier->delete();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        return response()->json([
            'message' => __('success.destroy_supplier_success'),
        ]);
    }
}
