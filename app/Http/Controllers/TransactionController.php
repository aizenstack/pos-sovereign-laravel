<?php

namespace App\Http\Controllers;

use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = ProductModel::all();
        $customers = CustomerModel::all();

        return view('transaction.transaction', compact('products', 'customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'customer_id' => 'nullable|exists:customers,id',
                'items' => 'required|array',
                'items.*.id' => 'required|exists:products,id',
                'items.*.qty' => 'required|integer|min:1',
                'total_price' => 'required|numeric',
            ]);

            if (empty($validated['customer_id'])) {
                $customer = CustomerModel::firstOrCreate(
                    ['name' => 'Walk-in Customer'],
                    ['address' => '-', 'phone' => '-']
                );
                $validated['customer_id'] = $customer->id;
            }

            $transaction = TransactionModel::create([
                'customer_id' => $validated['customer_id'],
                'total_price' => $validated['total_price'],
            ]);

            foreach ($validated['items'] as $item) {
                $product = ProductModel::findOrFail($item['id']);

                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok tidak cukup untuk produk: " . $product->product_name);
                }

                $product->decrement('stock', $item['qty']);

                TransactionDetailModel::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['id'],
                    'total_product' => $item['qty'],
                    'subtotal' => $product->price * $item['qty']
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaction successfully created!',
                'transaction_id' => $transaction->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Transaction failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaction = TransactionModel::with(['details.product', 'customer'])->findOrFail($id);
        return view('transaction.receipt', compact('transaction'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
