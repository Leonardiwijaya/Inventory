<?php

namespace App\Http\Controllers;

use App\Http\Helpers\RequestHelper;
use App\Http\Resources\PurchaseResource;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\DB;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\UrlParam;
use Throwable;

#[Group('Purchase')]
class PurchaseController extends Controller
{
    public function __construct() {

    }

    #[Endpoint('Index')]
    public function index(Request $request): ResourceCollection
    {
        $categories = Purchase::query();

        return PurchaseResource::collection($categories->paginate(RequestHelper::limit($request)));
    }

    #[Endpoint('Show')]
    #[UrlParam('purchase', 'uuid', '', true)]
    public function show(Purchase $purchase)
    {
        return new PurchaseResource($purchase->load('purchaseDetails.product', 'supplier', 'user'));
    }

    #[Endpoint('Store')]
    #[BodyParam('supplier_id', 'string', '', false)]
    #[BodyParam('purchase_details', 'object[]', '', true)]
    #[BodyParam('purchase_details[].product_id', 'uuid', '', true)]
    #[BodyParam('purchase_details[].quantity', 'integer', '', true, example: 20)]
    #[BodyParam('purchase_details[].price', 'integer', '', true, example: 5000)]
    public function store(Request $request): PurchaseResource
    {
        DB::beginTransaction();
        try {
            $purchase = new Purchase($request->all());
            $purchase->user_id = auth()->user()->id;
            $purchase->invoice_number = fake()->unique()->numerify('INV-#####');
            $purchase->total_price = 0;
            $purchase->saveOrFail();

            foreach ($request->get('purchase_details') as $detail) {
                $purchase_detail = new PurchaseDetail($detail);
                $purchase_detail->purchase_id = $purchase->id;
                $purchase->total_price += $purchase_detail->quantity * $purchase_detail->price;
                $purchase_detail->saveOrFail();
            }

            $purchase->saveOrFail();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new PurchaseResource($purchase->load('purchaseDetails.product', 'supplier', 'user'));

        return $resource->additional([
            'message' => __('success.store_purchase_success'),
        ]);
    }

    #[Endpoint('Update')]
    #[UrlParam('purchase', 'uuid', '', true)]
    #[BodyParam('supplier_id', 'string', '', false)]
    #[BodyParam('purchase_details', 'object[]', '', true)]
    #[BodyParam('purchase_details[].id', 'uuid', '', true)]
    #[BodyParam('purchase_details[].product_id', 'uuid', '', true)]
    #[BodyParam('purchase_details[].quantity', 'integer', '', true, example: 20)]
    #[BodyParam('purchase_details[].price', 'integer', '', true, example: 5000)]
    public function update(Purchase $purchase, Request $request): PurchaseResource
    {
        DB::beginTransaction();
        try {
            $purchase_detail_ids = [];
            $purchase->fill($request->all());
            $purchase->total_price = 0;
            $purchase->saveOrFail();

            foreach ($request->get('purchase_details') as $detail) {
                $purchase_detail = PurchaseDetail::query()->where('id', $detail['id'] ?? null)->firstOrNew();
                $purchase_detail->fill($detail);
                $purchase_detail->purchase_id = $purchase->id;
                $purchase->total_price += $purchase_detail->quantity * $purchase_detail->price;
                $purchase_detail->saveOrFail();
                $purchase_detail_ids[] = $purchase_detail->id;
            }

            $purchase->saveOrFail();

            PurchaseDetail::query()->where('purchase_id', $purchase->id)
                ->whereNotIn('id', $purchase_detail_ids)
                ->delete();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new PurchaseResource($purchase->load('purchaseDetails.product', 'supplier', 'user'));

        return $resource->additional([
            'message' => __('success.update_purchase_success'),
        ]);
    }

    #[Endpoint('Destroy')]
    #[UrlParam('purchase', 'uuid', '', true)]
    public function destroy(Purchase $purchase): JsonResponse
    {
        DB::beginTransaction();
        try {
            $purchase->delete();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        return response()->json([
            'message' => __('success.destroy_purchase_success'),
        ]);
    }
}
