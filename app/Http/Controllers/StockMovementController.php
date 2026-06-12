<?php

namespace App\Http\Controllers;

use App\Http\Helpers\RequestHelper;
use App\Http\Resources\StockMovementResource;
use App\Models\Common\StockMovementType;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\DB;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\UrlParam;

#[Group('Stock Movement')]
class StockMovementController extends Controller
{
    public function __construct() {

    }

    #[Endpoint('Index')]
    public function index(Request $request): ResourceCollection
    {
        $categories = StockMovement::query();

        return StockMovementResource::collection($categories->paginate(RequestHelper::limit($request)));
    }

    #[Endpoint('Show')]
    #[UrlParam('stock_movement', 'uuid', '', true)]
    public function show(StockMovement $stock_movement)
    {
        return new StockMovementResource($stock_movement);
    }

    #[Endpoint('Store')]
    #[BodyParam('product_id', 'uuid', '', true)]
    #[BodyParam('type', 'string', '', true, example: 'in')]
    #[BodyParam('quantity', 'string', '', true, example: 7)]
    public function store(Request $request): StockMovementResource
    {
        DB::beginStockMovement();
        try {
            $stock_movement = new StockMovement($request->all());
            $stock_movement->saveOrFail();

            $product = $stock_movement->product();
            if ($stock_movement->type === StockMovementType::in) {
                $product += $stock_movement->quantity;
            }  else {
                $product -= $stock_movement->quantity;
            }

            $product->saveOrFail();

            DB::commit();
        } catch (\Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new StockMovementResource($stock_movement);

        return $resource->additional([
            'message' => __('success.store_stock_movement_success'),
        ]);
    }

    #[Endpoint('Update')]
    #[UrlParam('stock_movement', 'uuid', '', true)]
    #[BodyParam('product_id', 'uuid', '', true)]
    #[BodyParam('type', 'string', '', true, example: 'in')]
    #[BodyParam('quantity', 'string', '', true, example: 7)]
    public function update(StockMovement $stock_movement, Request $request): StockMovementResource
    {
        DB::beginStockMovement();
        try {
            $product = $stock_movement->product();

            if ($stock_movement->type === StockMovementType::in) {
                $product -= $stock_movement->quantity;
            }  else {
                $product += $stock_movement->quantity;
            }

            if ($request->get('type') === StockMovementType::in) {
                $product += $request->get('quantity');
            }  else {
                $product -= $request->get('quantity');
            }

            $product->saveOrFail();

            $stock_movement->fill($request->all());
            $stock_movement->saveOrFail();

            DB::commit();
        } catch (\Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new StockMovementResource($stock_movement);

        return $resource->additional([
            'message' => __('success.update_stock_movement_success'),
        ]);
    }

    #[Endpoint('Destroy')]
    #[UrlParam('stock_movement', 'uuid', '', true)]
    public function destroy(StockMovement $stock_movement): JsonResponse
    {
        DB::beginStockMovement();
        try {
            $stock_movement->delete();

            DB::commit();
        } catch (\Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        return response()->json([
            'message' => __('success.destroy_stock_movement_success'),
        ]);
    }
}
