<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\CartRequest;
use App\Services\Front\CartService;
// use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class CartController extends Controller
{
    protected CartService $service;

    public function __construct(CartService $service)
    {
        $this->service = $service;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('front.cart.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CartRequest $request)
    {
        $data = $request->validated();
        $result = $this->service->addToCart($data);
        return response()->json($result);
    }

    public function refresh()
    {
        $cart = $this->service->getCart();

        $itemsHtml = View::make('front.cart.ajax_cart_items', [
            'cartItems' => $cart['items'],
            'subtotal' => $cart['subtotal'],
            'discount' => $cart['discount'],
            'total' => $cart['total'],
        ])->render();

        $summaryHtml = View::make('front.cart.ajax_cart_summary', [
            'subtotal' => $cart['subtotal'],
            'discount' => $cart['discount'],
            'total' => $cart['total'],
        ])->render();

        return response()->json([
            'items_html' => $itemsHtml,
            'summary_html' => $summaryHtml,
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    // App/Http/Controllers/Front/CartController.php
    public function update(CartRequest $request, int $cartId)
    {
        $data = $request->validated();
        $result = $this->service->updateQty((int)$cartId, (int)$data['qty']);

        return response()->json($result); // ✅ devuelve el resultado completo con status
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $cartId)
    {
        $result = $this->service->removeItem((int)$cartId);

        return response()->json($result); // ✅ devuelve status, html y mensaje
    }
}
