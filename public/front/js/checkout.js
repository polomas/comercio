(function ($) {
    "use strict";

    // Función para aplicar cupón en checkout
    function applyCouponCheckout(code) {
        var csrf = $('meta[name="csrf-token"]').attr("content");
        var btn = $("#applyCouponBtn");
        var originalText = btn.html();

        btn.prop("disabled", true).html(
            '<span class="form-loader"></span> Applying...'
        );

        $.ajax({
            url: "/cart/apply-coupon",
            type: "POST",
            headers: { "X-CSRF-TOKEN": csrf },
            data: { coupon_code: code },
            dataType: "json",
            success: function (resp) {
                if (resp.status === true) {
                    // Recargar la página completa o actualizar secciones
                    location.reload(); // Opción simple
                    // O usar AJAX para actualizar solo las secciones necesarias:
                    // updateCheckoutTotals(resp);
                } else {
                    showCheckoutMessage(resp.message, "danger");
                }
            },
            error: function (xhr) {
                let message = "Error applying coupon";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                showCheckoutMessage(message, "danger");
            },
            complete: function () {
                btn.prop("disabled", false).html(originalText);
            },
        });
    }

    // Función para actualizar totales en checkout (opcional)
    function updateCheckoutTotals(resp) {
        if (resp.cart) {
            // Actualizar subtotal
            if ($(".subtotal-checkout").length) {
                $(".subtotal-checkout").text(
                    formatCurrency(resp.cart.subtotal_numeric)
                );
            }

            // Actualizar descuento de cupón
            if ($(".coupon-discount-checkout").length) {
                if (resp.cart.discount > 0) {
                    $(".coupon-discount-checkout").parent().show();
                    $(".coupon-discount-checkout").text(
                        "-" + formatCurrency(resp.cart.discount)
                    );
                } else {
                    $(".coupon-discount-checkout").parent().hide();
                }
            }

            // Actualizar total
            if ($(".total-checkout").length) {
                $(".total-checkout").text(
                    formatCurrency(resp.cart.total_numeric)
                );
            }
        }
    }

    // Función para mostrar mensajes en checkout
    function showCheckoutMessage(message, type) {
        const alertClass =
            type === "success" ? "alert-success" : "alert-danger";
        const alertId = "checkout-alert";

        let $alert = $("#" + alertId);
        if ($alert.length === 0) {
            $alert = $(
                '<div id="' +
                    alertId +
                    '" class="alert ' +
                    alertClass +
                    ' alert-dismissible fade show" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>'
            );
            $("body").append($alert);
        }

        $alert
            .html(
                '<i class="fas ' +
                    (type === "success"
                        ? "fa-check-circle"
                        : "fa-exclamation-circle") +
                    ' me-2"></i>' +
                    message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>'
            )
            .removeClass("alert-success alert-danger")
            .addClass(alertClass)
            .show();

        setTimeout(function () {
            $alert.fadeOut(500, function () {
                $(this).remove();
            });
        }, 5000);
    }

    // Formatear moneda
    function formatCurrency(amount) {
        return new Intl.NumberFormat("en-US", {
            style: "currency",
            currency: "USD",
        }).format(amount);
    }

    $(document).ready(function () {
        // Manejar cupón en checkout
        $("#applyCouponBtn").on("click", function (e) {
            e.preventDefault();
            var code = $("#coupon_code").val().trim();

            if (!code) {
                showCheckoutMessage("Please enter a coupon code", "danger");
                return;
            }

            applyCouponCheckout(code);
        });

        // Remover cupón en checkout
        $("#removeCouponBtn").on("click", function (e) {
            e.preventDefault();
            var csrf = $('meta[name="csrf-token"]').attr("content");
            var btn = $(this);
            var originalText = btn.html();

            btn.prop("disabled", true).html(
                '<span class="form-loader"></span> Removing...'
            );

            $.ajax({
                url: "/cart/remove-coupon",
                type: "POST",
                headers: { "X-CSRF-TOKEN": csrf },
                dataType: "json",
                success: function (resp) {
                    location.reload(); // Recargar para ver cambios
                },
                error: function (xhr) {
                    showCheckoutMessage("Error removing coupon", "danger");
                },
                complete: function () {
                    btn.prop("disabled", false).html(originalText);
                },
            });
        });

        // Sincronizar dirección seleccionada
        $('input[name="selected_address"]').on("change", function () {
            $("#selected_address_input").val($(this).val());
        });
    });
})(jQuery);
