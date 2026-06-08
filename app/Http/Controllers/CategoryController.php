<?php

namespace App\Http\Controllers;

use App\Http\Helpers\RequestHelper;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\DB;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\UrlParam;


#[Group('Category')]
class CategoryController extends Controller
{
    public function __construct() {

    }

    #[Endpoint('Index')]
    public function index(Request $request): ResourceCollection
    {
        $categories = Category::query();

        return CategoryResource::collection($categories->paginate(RequestHelper::limit($request)));
    }

    #[Endpoint('Show')]
    #[UrlParam('category', 'uuid', '', true)]
    public function show(Category $category)
    {
        return new CategoryResource($category);
    }

    #[Endpoint('Store')]
    #[UrlParam('category', 'uuid', '', true)]
    #[BodyParam('name', 'string', '', true, example: 'Ban')]
    #[BodyParam('image', 'string', '', false)]
    #[BodyParam('details', 'object[]', '', true)]
    #[BodyParam('details[].size', 'string', '', true)]
    #[BodyParam('details[].model', 'string', '', true)]
    public function store(Request $request): CategoryResource
    {
        DB::beginTransaction();
        try {
            $category = new Category($request->all());
            $category->saveOrFail();

            DB::commit();
        } catch (\Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new CategoryResource($category);

        return $resource->additional([
            'message' => __('success.store_category_success'),
        ]);
    }

    #[Endpoint('Update')]
    #[UrlParam('category', 'uuid', '', true)]
    #[BodyParam('name', 'string', '', true, example: 'Ban')]
    #[BodyParam('image', 'string', '', false)]
    #[BodyParam('details', 'object[]', '', true)]
    #[BodyParam('details[].size', 'string', '', true)]
    #[BodyParam('details[].model', 'string', '', true)]
    public function update(Category $category, Request $request): CategoryResource
    {
        DB::beginTransaction();
        try {
            $category->fill($request->all());
            $category->saveOrFail();

            DB::commit();
        } catch (\Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new CategoryResource($category);

        return $resource->additional([
            'message' => __('success.update_category_success'),
        ]);
    }

    #[Endpoint('Destroy')]
    #[UrlParam('category', 'uuid', '', true)]
    public function destroy(Category $category): JsonResponse
    {
        DB::beginTransaction();
        try {
            $category->delete();

            DB::commit();
        } catch (\Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        return response()->json([
            'message' => __('success.destroy_category_success'),
        ]);
    }
}
