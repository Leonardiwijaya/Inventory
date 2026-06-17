<?php

namespace App\Http\Controllers;

use App\Http\Helpers\RequestHelper;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\DB;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\UrlParam;
use Throwable;

#[Group('Product')]
class ProductController extends Controller
{
    public function __construct() {

    }

    #[Endpoint('Index')]
    public function index(Request $request): ResourceCollection
    {
        $categories = Product::query();

        return ProductResource::collection($categories->paginate(RequestHelper::limit($request)));
    }

    #[Endpoint('Show')]
    #[UrlParam('product', 'uuid', '', true)]
    public function show(Product $product)
    {
        return new ProductResource($product);
    }

    #[Endpoint('Store')]
    #[BodyParam('category_id', 'uuid', '', true)]
    #[BodyParam('name', 'string', '', true, example: 'Ban')]
    #[BodyParam('image', 'string', '', false)]
    #[BodyParam('code', 'string', '', false)]
    #[BodyParam('details', 'object[]', '', true)]
    #[BodyParam('details[].size', 'string', '', true)]
    #[BodyParam('details[].model', 'string', '', true)]
    #[BodyParam('stock', 'int', '', true, example: 10)]
    #[BodyParam('purchase_price', 'int', '', true, example: 80000)]
    #[BodyParam('selling_price', 'int', '', true, example: 92000)]
    public function store(Request $request): ProductResource
    {
        DB::beginTransaction();
        try {
            $product = new Product($request->all());
            $product->saveOrFail();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new ProductResource($product);

        return $resource->additional([
            'message' => __('success.store_product_success'),
        ]);
    }

    #[Endpoint('Update')]
    #[UrlParam('product', 'uuid', '', true)]
    #[BodyParam('category_id', 'uuid', '', true)]
    #[BodyParam('name', 'string', '', true, example: 'Ban')]
    #[BodyParam('image', 'string', '', false)]
    #[BodyParam('code', 'string', '', false)]
    #[BodyParam('details', 'object[]', '', true)]
    #[BodyParam('details[].size', 'string', '', true)]
    #[BodyParam('details[].model', 'string', '', true)]
    #[BodyParam('stock', 'int', '', true, example: 20)]
    #[BodyParam('purchase_price', 'int', '', true, example: 80000)]
    #[BodyParam('selling_price', 'int', '', true, example: 92000)]
    public function update(Product $product, Request $request): ProductResource
    {
        DB::beginTransaction();
        try {
            $product->fill($request->all());
            $product->saveOrFail();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new ProductResource($product);

        return $resource->additional([
            'message' => __('success.update_product_success'),
        ]);
    }

    #[Endpoint('Destroy')]
    #[UrlParam('product', 'uuid', '', true)]
    public function destroy(Product $product): JsonResponse
    {
        DB::beginTransaction();
        try {
            $product->delete();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        return response()->json([
            'message' => __('success.destroy_product_success'),
        ]);
    }
}
