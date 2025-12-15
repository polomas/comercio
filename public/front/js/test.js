// Función para actualizar cantidad del carrito - VERSIÓN SIMPLIFICADA
function updateCartItem(cartId, newQty) {
    console.log("updateCartItem llamado:", cartId, newQty);

    const CSRF_TOKEN = $('meta[name="csrf-token"]').attr("content");
    if (!CSRF_TOKEN) {
        console.error("CSRF token not found.");
        return;
    }

    // Obtener el máximo disponible
    const maxQty =
        $(`.cart-qty[data-cart-id="${cartId}"]`).data("max-qty") || 999;

    // Validar que no exceda el stock máximo
    if (newQty > maxQty) {
        showStockError(maxQty);
        $(`.cart-qty[data-cart-id="${cartId}"]`).val(maxQty);
        return;
    }

    // Mostrar loader en la fila específica
    const itemRow = $(`.cart-qty[data-cart-id="${cartId}"]`).closest("tr");
    const subtotalCell = itemRow.find(".item-subtotal");
    subtotalCell.html('<i class="fas fa-spinner fa-spin text-primary"></i>');

    // Deshabilitar controles temporalmente
    $(`.cart-qty[data-cart-id="${cartId}"]`).prop("disabled", true);
    $(`.updateCartQty[data-cart-id="${cartId}"]`).prop("disabled", true);

    $.ajax({
        url: `/cart/${cartId}`,
        type: "PATCH",
        headers: {
            "X-CSRF-TOKEN": CSRF_TOKEN,
        },
        data: {
            qty: newQty,
        },
        dataType: "json",
        success: function (resp) {
            console.log("Respuesta recibida:", resp);

            if (resp.status === true) {
                // 1. Actualizar el subtotal de esta fila específica
                if (resp.item_subtotal_formatted) {
                    subtotalCell.html(resp.item_subtotal_formatted);
                }

                // 2. Actualizar contador de items
                if (resp.totalCartItems !== undefined) {
                    $(".totalCartItems").text(resp.totalCartItems);
                }

                // 3. Actualizar resumen del carrito
                if (resp.summary_html) {
                    $("#cart-summary-container").html(resp.summary_html);
                } else if (resp.cart) {
                    // Actualizar valores específicos si no hay HTML completo
                    if (resp.cart.total_formatted) {
                        $("#cart-total").html(resp.cart.total_formatted);
                    }
                    if (resp.cart.subtotal_formatted) {
                        $("#cart-subtotal").html(resp.cart.subtotal_formatted);
                    }
                }

                // 4. Si hay items_html, actualizar toda la tabla
                if (resp.items_html) {
                    $("#cart-items-body").html(resp.items_html);
                }

                // 5. Mostrar mensaje de éxito
                if (resp.message) {
                    $("#discount-msg").html(
                        '<div class="alert alert-success alert-dismissible fade show">' +
                            '<i class="fas fa-check-circle me-2"></i>' +
                            resp.message +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                            "</div>"
                    );
                }
            } else {
                console.error("Error:", resp.message);
                // Restaurar valor anterior en el input
                $(`.cart-qty[data-cart-id="${cartId}"]`).val(newQty - 1);

                $("#discount-msg").html(
                    '<div class="alert alert-danger alert-dismissible fade show">' +
                        '<i class="fas fa-exclamation-triangle me-2"></i>' +
                        (resp.message || "Error updating cart") +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                        "</div>"
                );
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", error);
            // Restaurar valor anterior en el input
            $(`.cart-qty[data-cart-id="${cartId}"]`).val(newQty - 1);

            $("#discount-msg").html(
                '<div class="alert alert-danger alert-dismissible fade show">' +
                    '<i class="fas fa-exclamation-triangle me-2"></i>' +
                    "Connection error. Please try again." +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    "</div>"
            );
        },
        complete: function () {
            // Rehabilitar controles
            $(`.cart-qty[data-cart-id="${cartId}"]`).prop("disabled", false);
            $(`.updateCartQty[data-cart-id="${cartId}"]`).prop(
                "disabled",
                false
            );
        },
    });
}

// Función para eliminar ítem del carrito - VERSIÓN SIMPLIFICADA
function removeCartItem(cartId) {
    console.log("removeCartItem llamado:", cartId);

    const CSRF_TOKEN = $('meta[name="csrf-token"]').attr("content");
    if (!CSRF_TOKEN) {
        console.error("CSRF token not found.");
        return;
    }

    $.ajax({
        url: `/cart/${cartId}`,
        type: "DELETE",
        headers: {
            "X-CSRF-TOKEN": CSRF_TOKEN,
        },
        dataType: "json",
        success: function (resp) {
            console.log("Respuesta remove:", resp);

            if (resp.status === true) {
                // Actualizar todo con replaceFragments
                if (typeof replaceFragments === "function") {
                    replaceFragments(resp);
                } else {
                    // Fallback: actualizar manualmente
                    if (resp.items_html) {
                        $("#cart-items-body").html(resp.items_html);
                    }
                    if (resp.summary_html) {
                        $("#cart-summary-container").html(resp.summary_html);
                    }
                    if (resp.totalCartItems !== undefined) {
                        $(".totalCartItems").text(resp.totalCartItems);
                    }
                }

                // Mostrar mensaje
                if (resp.message) {
                    $("#discount-msg").html(
                        '<div class="alert alert-success alert-dismissible fade show">' +
                            '<i class="fas fa-check-circle me-2"></i>' +
                            resp.message +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                            "</div>"
                    );
                }
            } else {
                console.error("Error removing:", resp.message);
                $("#discount-msg").html(
                    '<div class="alert alert-danger alert-dismissible fade show">' +
                        '<i class="fas fa-exclamation-triangle me-2"></i>' +
                        (resp.message || "Error removing item") +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                        "</div>"
                );
            }
        },
        error: function (xhr) {
            console.error("AJAX Error removing:", xhr);
            $("#discount-msg").html(
                '<div class="alert alert-danger alert-dismissible fade show">' +
                    '<i class="fas fa-exclamation-triangle me-2"></i>' +
                    "Connection error" +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    "</div>"
            );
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

    setTimeout(function () {
        $("#discount-msg").fadeOut(500, function () {
            $(this).html("").show();
        });
    }, 5000);
}
