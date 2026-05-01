<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            Order::query()
                ->with('items.product')
                ->where('user_id', $request->user()->id)
                ->latest()
                ->get()
        );
    }

    public function store(Request $request)
    {
        $payload = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $order = DB::transaction(function () use ($payload, $request) {
                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'total_price' => 0,
                ]);

                $totalPrice = 0;

                foreach ($payload['items'] as $item) {
                    $product = Product::query()
                        ->lockForUpdate()
                        ->find($item['product_id']);

                    if (! $product) {
                        throw new HttpResponseException(response()->json([
                            'message' => "Product {$item['product_id']} not found.",
                        ], 404));
                    }

                    if ($product->stock < $item['quantity']) {
                        throw new HttpResponseException(response()->json([
                            'message' => "{$product->name} does not have enough stock.",
                        ], 422));
                    }

                    $linePrice = $product->price * $item['quantity'];
                    $totalPrice += $linePrice;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price' => $linePrice,
                    ]);

                    $product->decrement('stock', $item['quantity']);
                }

                $order->update([
                    'total_price' => $totalPrice,
                ]);

                return $order->load('items.product');
            });

            return response()->json([
                'message' => 'Order created successfully.',
                'order' => $order,
            ], 201);
        } catch (HttpResponseException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            return response()->json([
                'message' => 'Order could not be created.',
            ], 500);
        }
    }
}
