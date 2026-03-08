<?php

namespace App\Http\Controllers;

use App\Http\Helpers\RequestHelper;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function __construct() {

    }

    public function index(Request $request): ResourceCollection
    {
        $categories = Product::query();

        return ProductResource::collection($categories->paginate(RequestHelper::limit($request)));
    }

    public function show(Product $product)
    {
        return new ProductResource($product);
    }

    public function store(Request $request): ProductResource
    {
        DB::beginTransaction();
        try {
            $product = new Product($request->all());
            $product->saveOrFail();

            DB::commit();
        } catch (\Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new ProductResource($product);

        return $resource->additional([
            'message' => __('success.store_product_success'),
        ]);
    }

    public function update(Product $product, Request $request): ProductResource
    {
        DB::beginTransaction();
        try {
            $product->fill($request->all());
            $product->saveOrFail();

            DB::commit();
        } catch (\Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new ProductResource($product);

        return $resource->additional([
            'message' => __('success.update_product_success'),
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        DB::beginTransaction();
        try {
            $product->delete();

            DB::commit();
        } catch (\Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        return response()->json([
            'message' => __('success.delete_product_success'),
        ]);
    }
}
