<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function show(): JsonResponse
    {
        return response()->json($this->cart->summary());
    }

    public function store(AddToCartRequest $request): JsonResponse
    {
        $this->cart->add(
            $request->integer('product_id'),
            $request->safe()->only(['size_id', 'milk_id', 'sugar_id']),
            $request->integer('quantity'),
        );

        return response()->json($this->cart->summary(), 201);
    }

    public function update(UpdateCartItemRequest $request, string $key): JsonResponse
    {
        $this->cart->update($key, $request->integer('quantity'));

        return response()->json($this->cart->summary());
    }

    public function destroy(string $key): JsonResponse
    {
        $this->cart->remove($key);

        return response()->json($this->cart->summary());
    }
}