<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\AddAddressRequest;
use App\Http\Requests\Front\CheckoutRequest;
use App\Services\Front\CartService;
use App\Services\Front\CheckoutService;
use App\Services\Front\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Address; // ← AGREGAR ESTE IMPORT
use App\Models\Country; // ← Y ESTE TAMBIÉN
use App\Models\State;   // ← Y ESTE TAMBIÉN

class CheckoutController extends Controller
{
    protected CartService $cartService;
    protected CheckoutService $checkoutService;
    protected WalletService $walletService;

    public function __construct(
        CartService $cartService,
        CheckoutService $checkoutService,
        WalletService $walletService
    ) {
        $this->cartService = $cartService;
        $this->checkoutService = $checkoutService;
        $this->walletService = $walletService;
    }

    /**
     * Display checkout page
     */
    public function index()
    {
        try {
            Log::info('CheckoutController index method started');

            // Si venimos con un pay_order_id, cargamos la orden en lugar del carrito
            $payOrderId = request()->query('pay_order_id');
            if ($payOrderId) {
                $order = \App\Models\Order::where('id', $payOrderId)
                    ->where('user_id', Auth::id())
                    ->with('orderItems')
                    ->first();

                if (!$order) {
                    return redirect()->route('cart.index')->with('error', 'Order not found.');
                }

                // Construir estructura de "cart" a partir de la orden para reutilizar la vista
                $cart = [
                    'items' => $order->orderItems->map(function ($it) {
                        return [
                            'product_id' => $it->product_id,
                            'product_name' => $it->product_name,
                            'qty' => $it->quantity,
                            'unit_price' => (float) $it->unit_price,
                            'line_total' => (float) $it->total_price,
                            'size' => $it->size,
                        ];
                    })->toArray(),
                    'subtotal_numeric' => (float) $order->subtotal,
                    'discount' => (float) $order->discount,
                    'wallet_discount' => (float) $order->wallet_discount,
                    'shipping' => (float) $order->shipping,
                    'tax_amount' => (float) $order->tax_amount,
                    'tax_rate' => (float) $order->tax_rate,
                    'total_numeric' => (float) $order->total,
                ];
                Log::info('Loaded cart from existing order', ['order_id' => $order->id]);
            } else {
                // Obtener el carrito actual
                $cart = $this->cartService->getCart();
                Log::info('Cart retrieved', ['items_count' => count($cart['items'] ?? [])]);

                // Verificar si el carrito está vacío
                if (empty($cart['items'])) {
                    Log::warning('Cart is empty, redirecting to cart');
                    return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
                }
            }

            // Obtener direcciones del usuario
            $user = Auth::user();
            Log::info('User retrieved', ['user_id' => $user->id, 'user_email' => $user->email]);

            // DEBUG: Verificar si el modelo Address existe
            if (!class_exists('App\Models\Address')) {
                Log::error('Address model class not found');
                $availableModels = array_map('basename', glob(app_path('Models/*.php')));
                Log::error('Available models: ' . implode(', ', $availableModels));
                throw new \Exception('Address model class not found. Available models: ' . implode(', ', $availableModels));
            }

            // DEBUG: Verificar la relación
            Log::info('Checking addresses relationship');
            $addresses = $user->addresses ?? collect();
            Log::info('Addresses retrieved', ['count' => $addresses->count()]);

            // Obtener países para el formulario
            Log::info('Fetching countries and states');
            $countries = \App\Models\Country::all();
            $ukStates = \App\Models\State::where('country_id', 184)->get();

            Log::info('Checkout page loaded successfully', [
                'countries_count' => $countries->count(),
                'states_count' => $ukStates->count()
            ]);

            return view('front.checkout.index', compact(
                'cart',
                'addresses',
                'countries',
                'ukStates'
            ));
        } catch (\Exception $e) {
            Log::error('Checkout page error: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('cart.index')->with('error', 'Error loading checkout page: ' . $e->getMessage());
        }
    }

    /**
     * Add new delivery address
     */
    public function addAddress(AddAddressRequest $request)
    {
        try {
            $user = Auth::user();

            Log::info('=== ADD ADDRESS DEBUG START ===');
            Log::info('User ID:', ['user_id' => $user->id]);

            $addressData = $request->validatedData();
            Log::info('Address data received:', $addressData);

            // Verificar campos críticos
            Log::info('Critical fields:', [
                'first_name' => $addressData['first_name'] ?? 'MISSING',
                'last_name' => $addressData['last_name'] ?? 'MISSING',
                'city' => $addressData['city'] ?? 'MISSING',
                'zip' => $addressData['zip'] ?? 'MISSING',
            ]);

            // Crear la dirección
            $address = $user->addresses()->create($addressData);
            Log::info('Address created:', ['address_id' => $address->id]);

            // Verificar que realmente se guardó
            $freshAddress = $address->fresh();
            Log::info('Address from DB:', [
                'id' => $freshAddress->id,
                'user_id' => $freshAddress->user_id,
                'first_name' => $freshAddress->first_name,
                'city' => $freshAddress->city,
                'zip' => $freshAddress->zip
            ]);

            // Contar direcciones del usuario
            $addressCount = $user->addresses()->count();
            Log::info('Total addresses for user:', ['count' => $addressCount]);

            Log::info('=== ADD ADDRESS DEBUG END ===');

            return redirect()->route('user.checkout.index')
                ->with('success', 'Address added successfully!')
                ->with('new_address_id', $address->id);
        } catch (\Exception $e) {
            Log::error('Add address error: ' . $e->getMessage());
            Log::error('Exception trace: ' . $e->getTraceAsString());
            return redirect()->back()
                ->with('error', 'Error adding address: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Place order
     */

    public function placeOrder(CheckoutRequest $request)
    {
        try {
            $user = Auth::user();
            $validated = $request->validated();
            $cart = $this->cartService->getCart();

            if (empty($cart['items'])) {
                return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
            }

            // Map frontend payment method values to DB enum values
            $paymentMethod = $validated['payment_method'] === 'stripe' ? 'card' : $validated['payment_method'];

            $orderResult = $this->checkoutService->processOrder(
                $user->id,
                $validated['address_id'],
                $paymentMethod,
                $cart,
                $validated['paypal_order_id'] ?? null
            );

            if ($orderResult['status']) {
                $this->cartService->clearCart();
                session()->forget(['apply_coupon', 'apply_coupon_id', 'apply_coupon_discount']);
                session()->forget(['applied_wallet_amount']);

                // CORRECCIÓN: Usa el nombre correcto de la ruta
                return redirect()->route('user.checkout.confirmation', ['order_id' => $orderResult['order_id']])
                    ->with('success', 'Order placed successfully!');
            } else {
                return redirect()->back()
                    ->with('error', $orderResult['message'] ?? 'Failed to place order. Please try again.')
                    ->withInput();
            }
        } catch (\Exception $e) {
            Log::error('Place order error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error placing order: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Order confirmation page
     */
    /**
     * Order confirmation page
     */
    public function orderConfirmation($orderId)
    {
        try {
            $user = Auth::user();

            // Buscar la orden y verificar que pertenece al usuario
            $order = \App\Models\Order::where('id', $orderId)
                ->where('user_id', $user->id)
                ->with(['orderItems.product', 'address'])
                ->firstOrFail();

            return view('front.checkout.confirmation', compact('order'));
        } catch (\Exception $e) {
            Log::error('Order confirmation error: ' . $e->getMessage());
            return redirect()->route('user.checkout.index')->with('error', 'Order not found.');
        }
    }

    /**
     * Show edit address form
     */
    public function editAddress(Address $address)
    {
        try {
            $user = Auth::user();

            // Verify the address belongs to the user
            if ($address->user_id !== $user->id) {
                abort(403, 'Unauthorized action.');
            }

            $countries = \App\Models\Country::all();
            $ukCountry = \App\Models\Country::where('name', 'United Kingdom')->first();
            $ukStates = $ukCountry ? \App\Models\State::where('country_id', $ukCountry->id)->get() : collect();

            return view('front.checkout.edit-address', compact('address', 'countries', 'ukStates'));
        } catch (\Exception $e) {
            Log::error('Edit address error: ' . $e->getMessage());
            return redirect()->route('checkout.index')->with('error', 'Error loading address edit form.');
        }
    }

    /**
     * Update address
     */
    public function updateAddress(AddAddressRequest $request, Address $address)
    {
        try {
            $user = Auth::user();

            // Verify the address belongs to the user
            if ($address->user_id !== $user->id) {
                abort(403, 'Unauthorized action.');
            }

            $addressData = $request->validatedData();
            $address->update($addressData);

            return redirect()->route('checkout.index')
                ->with('success', 'Address updated successfully!');
        } catch (\Exception $e) {
            Log::error('Update address error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error updating address: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Delete address
     */
    public function deleteAddress(Address $address)
    {
        try {
            $user = Auth::user();

            // Verify the address belongs to the user
            if ($address->user_id !== $user->id) {
                abort(403, 'Unauthorized action.');
            }

            $address->delete();

            return redirect()->route('checkout.index')
                ->with('success', 'Address deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Delete address error: ' . $e->getMessage());
            return redirect()->route('user.checkout.index')
                ->with('error', 'Error deleting address: ' . $e->getMessage());
        }
    }

    /**
     * Set address as default
     */
    public function setDefaultAddress(Address $address)
    {
        try {
            $user = Auth::user();

            // Verify the address belongs to the user
            if ($address->user_id !== $user->id) {
                abort(403, 'Unauthorized action.');
            }

            // Remove default from other addresses
            $user->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);

            // Set this address as default
            $address->update(['is_default' => true]);

            return redirect()->route('user.checkout.index')
                ->with('success', 'Default address updated successfully!');
        } catch (\Exception $e) {
            Log::error('Set default address error: ' . $e->getMessage());
            return redirect()->route('checkout.index')
                ->with('error', 'Error setting default address: ' . $e->getMessage());
        }
    }
}
