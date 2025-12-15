@php
    $currentCurrency =
        \App\Models\Currency::where('code', session('currency_code', 'USD'))->first() ?:
        \App\Models\Currency::where('is_base', true)->first();
@endphp

@forelse ($cartItems as $item)
    <tr>
        <td class="align-middle text-left">
            <img src="{{ $item['image'] }}" alt="{{ $item['product_name'] }}" style="width: 50px;" />
            <a class="ml-2" style="color: #48c256;" href="{{ url('product/' . $item['product_url']) }}">
                {{ $item['product_name'] }}
            </a>
        </td>
        <td class="align-middle">{!! formatCurrency($item['unit_price'], $currentCurrency) !!}</td>
        <td class="align-middle">
            <div class="input-group quantity mx-auto" style="width: 100px">
                <div class="input-group-prepend">
                    <button type="button" class="btn btn-sm btn-primary btn-minus updateCartQty"
                        data-cart-id="{{ $item['cart_id'] }}" data-dir="down"
                        data-max-qty="{{ $item['max_qty'] ?? 999 }}">
                        -
                    </button>
                </div>
                <input type="text" class="form-control form-control-sm bg-secondary text-center cart-qty"
                    value="{{ $item['qty'] }}" data-cart-id="{{ $item['cart_id'] }}"
                    data-max-qty="{{ $item['max_qty'] ?? 999 }}" />
                <div class="input-group-prepend">
                    <button type="button" class="btn btn-sm btn-primary btn-plus updateCartQty"
                        data-cart-id="{{ $item['cart_id'] }}" data-dir="up"
                        data-max-qty="{{ $item['max_qty'] ?? 999 }}">
                        +
                    </button>
                </div>
            </div>
            @if (isset($item['max_qty']) && $item['max_qty'] > 0)
                <small class="text-muted d-block mt-1">Stock available: {{ $item['max_qty'] }}</small>
            @endif
        </td>
        <td class="align-middle item-subtotal">
            {!! formatCurrency($item['line_total'], $currentCurrency) !!}
        </td>
        <td class="align-middle">
            <button type="button" class="btn btn-sm btn-primary removeCartItem" data-cart-id="{{ $item['cart_id'] }}">
                <i class="fa fa-times"></i>
            </button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="text-center">Your cart is empty</td>
    </tr>
@endforelse

<script>
    (function($) {
        "use strict";

        // Función para actualizar cantidad del carrito
        function updateCartItem(cartId, newQty) {
            const CSRF_TOKEN = $('meta[name="csrf-token"]').attr("content");
            if (!CSRF_TOKEN) {
                console.error("CSRF token not found.");
                return;
            }

            // Obtener el máximo disponible
            const maxQty = $(`.cart-qty[data-cart-id="${cartId}"]`).data('max-qty') || 999;

            // Validar que no exceda el stock máximo
            if (newQty > maxQty) {
                showStockError(maxQty);
                // Restaurar valor anterior
                $(`.cart-qty[data-cart-id="${cartId}"]`).val(maxQty);
                return;
            }

            $(`.cart-qty[data-cart-id="${cartId}"]`).prop("disabled", true);
            $(`.updateCartQty[data-cart-id="${cartId}"]`).prop("disabled", true);

            $.ajax({
                url: `/cart/${cartId}`,
                type: "PATCH",
                headers: {
                    "X-CSRF-TOKEN": CSRF_TOKEN
                },
                data: {
                    qty: newQty
                },
                dataType: "json",
                success: function(resp) {
                    console.debug('AJAX update success for cartId', cartId, 'newQty', newQty, 'resp', resp);
                    if (resp.status === true) {
                        // Actualizar el icono del carrito dinámicamente
                        if (resp.totalCartItems !== undefined) {
                            $(".totalCartItems").html(resp.totalCartItems);
                        }

                        // Replace fragments if helper is available, otherwise fallback
                        if (typeof replaceFragments === "function") {
                            replaceFragments(resp);
                        } else {
                            // Fallback: si no existe replaceFragments, actualizamos los fragments aquí
                            if (resp.items_html !== undefined) {
                                $("#cart-items-body").html(resp.items_html);
                            }
                            if (resp.summary_html !== undefined) {
                                $("#cart-summary-container").html(resp.summary_html);
                            }
                        }

                        // If server provided items_data, update inputs to reflect server values
                        if (resp.items_data !== undefined && Array.isArray(resp.items_data)) {
                            resp.items_data.forEach(function(it) {
                                const $input = $(`.cart-qty[data-cart-id="${it.cart_id}"]`);
                                if ($input.length) {
                                    $input.val(it.qty);
                                    $input.data('max-qty', it.max_qty);
                                }
                            });
                        }

                        if (typeof refreshQtyControls === 'function') {
                            refreshQtyControls();
                        }

                        // If server provided items_data, update inputs to reflect server values
                        if (resp.items_data !== undefined && Array.isArray(resp.items_data)) {
                            resp.items_data.forEach(function(it) {
                                const $input = $(`.cart-qty[data-cart-id="${it.cart_id}"]`);
                                if ($input.length) {
                                    $input.val(it.qty);
                                    $input.data('max-qty', it.max_qty);
                                }
                            });
                        }

                        // Update UI-related helpers
                        if (typeof showDiscountMessage === "function") {
                            showDiscountMessage(resp, "Cart Item");
                        }
                        if (window.isLoggedIn && typeof loadWalletBalance === "function") {
                            loadWalletBalance();
                        }

                        // Refresh control states based on server-provided values
                        if (typeof refreshQtyControls === 'function') {
                            refreshQtyControls();
                        }
                    } else {
                        console.debug('AJAX update failed for cartId', cartId, 'newQty', newQty, 'resp', resp);
                        console.error("Error updating cart:", resp.message);
                        // Mostrar error de stock
                        if (resp.message && resp.message.includes('not available')) {
                            const serverMax = resp.max_qty !== undefined ? resp.max_qty : maxQty;
                            showStockError(serverMax);
                            // Restaurar valor y actualizar data-max-qty al máximo permitido por el servidor
                            const $input = $(`.cart-qty[data-cart-id="${cartId}"]`);
                            $input.val(serverMax);
                            $input.data('max-qty', serverMax);
                        }
                        if (typeof loadCart === "function") {
                            loadCart();
                        }
                        if (typeof showDiscountError === "function") {
                            showDiscountMessage(resp, "Cart Item");
                        }
                    }
                },
                error: function(xhr) {
                    console.error("AJAX Error updating cart item:", xhr);
                    if (typeof loadCart === "function") {
                        loadCart();
                    }
                    if (typeof showDiscountError === "function") {
                        showDiscountError(xhr, "Cart Item");
                    }
                    try {
                        const json = xhr.responseJSON;
                        if (json && json.max_qty !== undefined) {
                            const $input = $(`.cart-qty[data-cart-id="${cartId}"]`);
                            $input.val(json.max_qty);
                            $input.data('max-qty', json.max_qty);
                            showStockError(json.max_qty);
                        }
                    } catch (e) {
                        // ignore
                    }
                },
                complete: function() {
                    $(`.cart-qty[data-cart-id="${cartId}"]`).prop("disabled", false);
                    $(`.updateCartQty[data-cart-id="${cartId}"]`).prop("disabled", false);
                },
            });
        }

        // Función para eliminar ítem del carrito
        function removeCartItem(cartId) {
            const CSRF_TOKEN = $('meta[name="csrf-token"]').attr("content");
            if (!CSRF_TOKEN) {
                console.error("CSRF token not found.");
                return;
            }

            $.ajax({
                url: `/cart/${cartId}`,
                type: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": CSRF_TOKEN
                },
                dataType: "json",
                success: function(resp) {
                    if (resp.status === true) {
                        // Actualizar el icono del carrito dinámicamente
                        if (resp.totalCartItems !== undefined) {
                            $(".totalCartItems").html(resp.totalCartItems);
                        }

                        // Las funciones replaceFragments y showDiscountMessage están en custom.js
                        if (typeof replaceFragments === "function") {
                            replaceFragments(resp);
                        } else {
                            // Fallback: si no existe replaceFragments, actualizamos los fragments aquí
                            if (resp.items_html !== undefined) {
                                $("#cart-items-body").html(resp.items_html);
                            }
                            if (resp.summary_html !== undefined) {
                                $("#cart-summary-container").html(resp.summary_html);
                            }
                        }
                        if (typeof showDiscountMessage === "function") {
                            showDiscountMessage(resp, "Cart Item");
                        }
                        // Recargar balance del wallet si está disponible
                        if (window.isLoggedIn && typeof loadWalletBalance === "function") {
                            loadWalletBalance();
                        }
                    } else {
                        console.error("Error removing cart item:", resp.message);
                        if (typeof showDiscountError === "function") {
                            showDiscountError(resp, "Cart Item");
                        }
                    }
                },
                error: function(xhr) {
                    console.error("AJAX Error removing cart item:", xhr);
                    if (typeof showDiscountError === "function") {
                        showDiscountError(xhr, "Cart Item");
                    }
                },
            });
        }

        // Función para mostrar error de stock
        function showStockError(maxQty) {
            const message = `Maximum available quantity is ${maxQty}`;
            $("#discount-msg").html(
                '<div class="alert alert-warning alert-dismissible fade show">' +
                '<i class="fas fa-exclamation-triangle me-2"></i>' +
                message +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                "</div>"
            );

            setTimeout(function() {
                $("#discount-msg").fadeOut(500, function() {
                    $(this).html("").show();
                });
            }, 5000);
        }

        // Update plus/minus buttons based on current qty and max_qty
        function refreshQtyControls() {
            $('.cart-qty').each(function() {
                const $input = $(this);
                const cartId = $input.data('cart-id');
                const maxQty = parseInt($input.data('max-qty')) || 999;
                let currentQty = parseInt($input.val()) || 0;
                const $btnPlus = $(`.updateCartQty[data-cart-id="${cartId}"][data-dir="up"]`);
                const $btnMinus = $(`.updateCartQty[data-cart-id="${cartId}"][data-dir="down"]`);

                if (currentQty >= maxQty) {
                    $btnPlus.prop('disabled', true);
                } else {
                    $btnPlus.prop('disabled', false);
                }
                if (currentQty <= 1) {
                    $btnMinus.prop('disabled', true);
                } else {
                    $btnMinus.prop('disabled', false);
                }
            });
        }

        // --- MANEJAR CLICS EN BOTONES (+/-) ---
        // Ensure we don't bind duplicate handlers: unbind then bind
        $(document).off('click', '.updateCartQty').on('click', '.updateCartQty', function() {
            const cartId = $(this).data("cart-id");
            const dir = $(this).data("dir");
            const maxQty = $(this).data("max-qty") || 999;
            const qtyInput = $(`.cart-qty[data-cart-id="${cartId}"]`);
            let currentQty = parseInt(qtyInput.val());

            if (isNaN(currentQty)) currentQty = 1;

            let newQty = currentQty;

            if (dir === "up") {
                if (currentQty < maxQty) {
                    newQty++;
                } else {
                    showStockError(maxQty);
                    return;
                }
            } else if (dir === "down" && currentQty > 1) {
                newQty--;
            } else {
                return;
            }

            qtyInput.val(newQty);
            updateCartItem(cartId, newQty);
        });

        // --- MANEJAR CAMBIO MANUAL EN EL INPUT ---
        $(document).off('change', '.cart-qty').on('change', '.cart-qty', function() {
            const cartId = $(this).data("cart-id");
            const maxQty = $(this).data("max-qty") || 999;
            let newQty = parseInt($(this).val());

            if (isNaN(newQty) || newQty < 1) {
                newQty = 1;
                $(this).val(newQty);
            }

            // Validar stock máximo
            if (newQty > maxQty) {
                showStockError(maxQty);
                $(this).val(maxQty);
                newQty = maxQty;
            }

            updateCartItem(cartId, newQty);
        });

        // --- FUNCIÓN PARA ELIMINAR ÍTEM DEL CARRITO ---
        $(document).off('click', '.removeCartItem').on('click', '.removeCartItem', function() {
            if (!confirm("Are you sure you want to remove this item?")) {
                return;
            }

            const cartId = $(this).data("cart-id");
            removeCartItem(cartId);
        });

        // Initialize controls on load
        refreshQtyControls();

    })(jQuery);
</script>
