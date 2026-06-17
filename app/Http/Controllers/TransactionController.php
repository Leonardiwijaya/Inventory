<?php

namespace App\Http\Controllers;

use App\Http\Helpers\RequestHelper;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\DB;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\UrlParam;
use Throwable;

#[Group('Transaction')]
class TransactionController extends Controller
{
    public function __construct() {

    }

    #[Endpoint('Index')]
    public function index(Request $request): ResourceCollection
    {
        $categories = Transaction::query();

        return TransactionResource::collection($categories->paginate(RequestHelper::limit($request)));
    }

    #[Endpoint('Show')]
    #[UrlParam('transaction', 'uuid', '', true)]
    public function show(Transaction $transaction)
    {
        return new TransactionResource($transaction->load('customer', 'transactionDetails.product', 'user'));
    }

    #[Endpoint('Store')]
    #[BodyParam('customer_id', 'string', '', false)]
    #[BodyParam('transaction_details', 'object[]', '', true)]
    #[BodyParam('transaction_details[].product_id', 'uuid', '', true)]
    #[BodyParam('transaction_details[].quantity', 'integer', '', true, example: 20)]
    #[BodyParam('transaction_details[].price', 'integer', '', true, example: 5000)]
    public function store(Request $request): TransactionResource
    {
        DB::beginTransaction();
        try {
            $transaction = new Transaction($request->all());
            $transaction->user_id = auth()->user()->id;
            $transaction->invoice_number = fake()->unique()->numerify('INV-#####');
            $transaction->total_price = 0;
            $transaction->saveOrFail();

            foreach ($request->get('transaction_details', []) as $detail) {
                $transaction_detail = new TransactionDetail($detail);
                $transaction_detail->transaction_id = $transaction->id;
                $transaction->total_price += $transaction_detail->quantity * $transaction_detail->price;
                $transaction_detail->saveOrFail();
            }

            $transaction->saveOrFail();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new TransactionResource($transaction->load('customer', 'transactionDetails.product', 'user'));

        return $resource->additional([
            'message' => __('success.store_transaction_success'),
        ]);
    }

    #[Endpoint('Update')]
    #[UrlParam('transaction', 'uuid', '', true)]
    #[BodyParam('customer_id', 'string', '', false)]
    #[BodyParam('transaction_details', 'object[]', '', true)]
    #[BodyParam('transaction_details[].id', 'uuid', '', true)]
    #[BodyParam('transaction_details[].product_id', 'uuid', '', true)]
    #[BodyParam('transaction_details[].quantity', 'integer', '', true, example: 20)]
    #[BodyParam('transaction_details[].price', 'integer', '', true, example: 5000)]
    public function update(Transaction $transaction, Request $request): TransactionResource
    {
        DB::beginTransaction();
        try {
            $transaction_detail_ids = [];
            $transaction->fill($request->all());
            $transaction->total_price = 0;
            $transaction->saveOrFail();

            foreach ($request->get('transaction_details', []) as $detail) {
                $transaction_detail = TransactionDetail::query()->where('id', $detail['id'] ?? null)->firstOrNew();
                $transaction_detail->fill($detail);
                $transaction_detail->transaction_id = $transaction->id;
                $transaction->total_price += $transaction_detail->quantity * $transaction_detail->price;
                $transaction_detail->saveOrFail();
                $transaction_detail_ids[] = $transaction_detail->id;
            }

            $transaction->saveOrFail();

            TransactionDetail::query()->where('transaction_id', $transaction->id)
                ->whereNotIn('id', $transaction_detail_ids)
                ->delete();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        $resource = new TransactionResource($transaction->load('customer', 'transactionDetails.product', 'user'));

        return $resource->additional([
            'message' => __('success.update_transaction_success'),
        ]);
    }

    #[Endpoint('Destroy')]
    #[UrlParam('transaction', 'uuid', '', true)]
    public function destroy(Transaction $transaction): JsonResponse
    {
        DB::beginTransaction();
        try {
            $transaction->delete();

            DB::commit();
        } catch (Throwable $throwable) {
            DB::rollBack();
            throw $throwable;
        }

        return response()->json([
            'message' => __('success.destroy_transaction_success'),
        ]);
    }
}
