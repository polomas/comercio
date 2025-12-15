$(document).ready(function () {
    let debounceTimer;

    $("#search_input").on("keyup", function () {
        clearTimeout(debounceTimer);

        let query = $(this).val().trim();

        debounceTimer = setTimeout(function () {
            if (query.length > 2) {
                $.ajax({
                    url: "/search-products",
                    method: "GET",
                    data: { q: query },
                    success: function (data) {
                        // Limpiar resultados anteriores
                        $("#search_results").html("");

                        // Insertar nuevos resultados
                        $("#search_results").append(data);

                        // Asegurarse de que #search_results sea visible
                        $("#search_results").css({
                            display: "block",
                            background: "#fff",
                            border: "1px solid #ccc",
                            "border-top": "none",
                            "z-index": 9999,
                            position: "absolute",
                            width: "100%",
                            top: "100%",
                            left: 0,
                        });

                        // Logo de Algolia dentro del mismo contenedor
                        if (
                            $("#search_results img[alt='Search by Algolia']")
                                .length
                        ) {
                            $(
                                "#search_results img[alt='Search by Algolia']"
                            ).css({
                                display: "inline-block",
                                height: "20px",
                                "margin-top": "5px",
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error en la petición:", error);
                    },
                });
            } else {
                $("#search_results").html("");
            }
        }, 300); // 300ms debounce
    });

    // Cerrar resultados al hacer click fuera
    $(document).on("click", function (e) {
        if (!$(e.target).closest(".search-wrapper").length) {
            $("#search_results").html("");
        }
    });
    // --- Aquí empieza el código del efecto de lupa ---
    $(document).ready(function () {
        // ... Tu código de búsqueda de productos ...

        // --- Aquí empieza el código COMPLETO del efecto de lupa ---

        function magnify(imgID, zoom) {
            var img, lens, w, h, bw;
            img = document.getElementById(imgID);

            // Comprobación para evitar el error si la imagen no existe
            if (!img) {
                console.error("Imagen no encontrada para magnify:", imgID);
                return;
            }

            /* Crea el elemento lente: */
            lens = document.createElement("DIV");
            lens.setAttribute("class", "img-magnifier-lens");

            /* Inserta el lente: */
            img.parentElement.insertBefore(lens, img);

            /* Calcula la proporción entre el resultado y el lente: */
            bw = 3;
            w = lens.offsetWidth / 2;
            h = lens.offsetHeight / 2;

            // La URL de la imagen que se amplificará
            lens.style.backgroundImage = "url('" + img.src + "')";
            lens.style.backgroundRepeat = "no-repeat";
            lens.style.backgroundSize =
                img.width * zoom + "px " + img.height * zoom + "px";

            /* Crea la función para mover el lente: */
            function moveLens(e) {
                var pos, x, y;
                e.preventDefault();
                pos = getCursorPos(e);
                x = pos.x - lens.offsetWidth / 2;
                y = pos.y - lens.offsetHeight / 2;

                if (x > img.width - lens.offsetWidth / zoom) {
                    x = img.width - lens.offsetWidth / zoom;
                }
                if (x < 0) {
                    x = 0;
                }
                if (y > img.height - lens.offsetHeight / zoom) {
                    y = img.height - lens.offsetHeight / zoom;
                }
                if (y < 0) {
                    y = 0;
                }

                lens.style.left = x + "px";
                lens.style.top = y + "px";

                lens.style.backgroundPosition =
                    "-" + x * zoom + "px -" + y * zoom + "px";
            }

            function getCursorPos(e) {
                var a,
                    x = 0,
                    y = 0;
                e = e || window.event;
                a = img.getBoundingClientRect();
                x = e.pageX - a.left;
                y = e.pageY - a.top;
                x = x - window.pageXOffset;
                y = y - window.pageYOffset;
                return { x: x, y: y };
            }

            lens.addEventListener("mousemove", moveLens);
            img.addEventListener("mousemove", moveLens);
            lens.addEventListener("touchmove", moveLens);
            img.addEventListener("touchmove", moveLens);

            img.addEventListener("mouseleave", function () {
                lens.style.visibility = "hidden";
            });
            lens.addEventListener("mouseleave", function () {
                lens.style.visibility = "hidden";
            });
            img.addEventListener("mouseenter", function () {
                lens.style.visibility = "visible";
            });
            lens.addEventListener("mouseenter", function () {
                lens.style.visibility = "visible";
            });
        }

        // Inicializa la lupa para la imagen activa cuando el carrusel cambia de slide
        // Función para manejar la lupa en el carousel
        function handleCarouselMagnify() {
            var carousel = document.getElementById("product-carousel");
            if (!carousel) return;

            function initMagnify() {
                var activeItem = carousel.querySelector(
                    ".carousel-item.active"
                );
                if (!activeItem) return;

                var activeImg = activeItem.querySelector("img");
                var activeVideo = activeItem.querySelector("video");

                // Solo aplicar lupa si hay imagen y no hay video
                if (activeImg && !activeVideo) {
                    magnify(activeImg.id, 3);
                }
            }

            // Evento cuando cambia el slide
            carousel.addEventListener("slid.bs.carousel", initMagnify);

            // Inicializar la primera imagen al cargar
            initMagnify();
        }

        // Inicializar el manejo de la lupa
        handleCarouselMagnify();

        // ...existing code...
    });
});
$(document).on("change", ".getPrice", function () {
    var $this = $(this);
    var size = $this.val();
    var product_id = $this.data("productid");

    // Validación básica
    if (!size || !product_id) {
        console.warn("Missing size or product_id");
        return;
    }

    $.ajax({
        url: "/get-productprice",
        type: "POST",
        data: {
            size: size,
            product_id: product_id,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        beforeSend: function () {
            // Opcional: mostrar loading
            $(".getAttributePrice").html(
                '<span class="text-muted">Loading...</span>'
            );
        },
        success: function (resp) {
            if (!resp || resp.status === false) {
                console.warn("Invalid response or status false");
                return;
            }

            // Usar precios formateados si están disponibles
            var finalPrice =
                resp.final_price_formatted ||
                "$" + Number(resp.final_price || 0).toFixed(2);
            var originalPrice =
                resp.product_price_formatted ||
                "$" + Number(resp.product_price || 0).toFixed(2);

            var priceHtml = "";

            if (
                resp.discount > 0 ||
                (resp.percent && Number(resp.percent) > 0)
            ) {
                priceHtml =
                    '<span class="text-danger final-price">' +
                    finalPrice +
                    "</span> " +
                    '<del class="text-muted original-price">' +
                    originalPrice +
                    "</del>";
            } else {
                priceHtml =
                    '<span class="text-danger final-price">' +
                    finalPrice +
                    "</span>";
            }

            $(".getAttributePrice").html(priceHtml);

            // Actualizar precio mini si existe
            if (resp.final_price_formatted && $("#mini_price").length) {
                $("#mini_price").text(resp.final_price_formatted);
            }
        },
        error: function (xhr, status, err) {
            console.error("Error fetching price:", err || status);
            $(".getAttributePrice").html(
                '<span class="text-danger">Error loading price</span>'
            );
        },
    });
});

// =============================================
// CART AND WALLET FUNCTIONALITY
// =============================================
    (function ($) {
        "use strict";

        // Función para cargar el carrito inicial
        function loadCart() {
            var csrf = $('meta[name="csrf-token"]').attr("content");
            $.ajax({
                url: "/cart/refresh",
                type: "GET",
                headers: { "X-CSRF-TOKEN": csrf },
                dataType: "json",
                success: function (resp) {
                    replaceFragments(resp);
                },
                error: function (xhr) {
                    console.error("Error loading cart");
                },
            });
        }

        // Función para reemplazar fragmentos del carrito
        function replaceFragments(resp) {
            if (!resp) return;
            if (resp.items_html !== undefined) {
                $("#cart-items-body").html(resp.items_html);
            }
            if (resp.summary_html !== undefined) {
                $("#cart-summary-container").html(resp.summary_html);
            }
            if (resp.totalCartItems !== undefined) {
                $(".totalCartItems").html(resp.totalCartItems);
            }
        }

        // Función para cargar balance del wallet
        function loadWalletBalance() {
            var csrf = $('meta[name="csrf-token"]').attr("content");
            if (!csrf) {
                console.error("CSRF token not found");
                return;
            }

            $.ajax({
                url: "/cart/wallet/balance",
                type: "GET",
                headers: { "X-CSRF-TOKEN": csrf },
                dataType: "json",
                success: function (resp) {
                    if (resp.status === true) {
                        $("#available-balance").text(
                            resp.formatted_balance || "0.00"
                        );
                    }
                },
                error: function (xhr) {
                    console.error("Error loading wallet balance");
                },
            });
        }

        // Función para detectar si es cupón o wallet
        function detectDiscountType(input) {
            const trimmed = input.trim();
            if (!trimmed) return "empty";
            if (/^\d+(\.\d{1,2})?$/.test(trimmed)) return "wallet";
            if (/[a-zA-Z]/.test(trimmed) || /[^0-9.]/.test(trimmed))
                return "coupon";
            return "coupon";
        }

        // Función para aplicar cupón
        function applyCouponCode(code) {
            var csrf = $('meta[name="csrf-token"]').attr("content");
            $.ajax({
                url: "/cart/apply-coupon",
                type: "POST",
                headers: { "X-CSRF-TOKEN": csrf },
                data: { coupon_code: code },
                dataType: "json",
                success: function (resp) {
                    showDiscountMessage(resp, "coupon");
                    replaceFragments(resp);
                },
                error: function (xhr) {
                    showDiscountError(xhr, "coupon");
                },
            });
        }

        // Función para aplicar wallet
        function applyWalletAmount(amount) {
            var csrf = $('meta[name="csrf-token"]').attr("content");
            $.ajax({
                url: "/cart/apply-wallet",
                type: "POST",
                headers: { "X-CSRF-TOKEN": csrf },
                data: { wallet_amount: amount },
                dataType: "json",
                success: function (resp) {
                    showDiscountMessage(resp, "wallet");
                    replaceFragments(resp);
                    if (resp.status === true) $("#discount_code").val("");
                },
                error: function (xhr) {
                    showDiscountError(xhr, "wallet");
                },
            });
        }

        // Función para mostrar mensajes
        function showDiscountMessage(resp, type) {
            const icon = resp.status ? "fa-check-circle" : "fa-exclamation-circle";
            const alertClass = resp.status ? "alert-success" : "alert-danger";
            const prefix = type === "coupon" ? "Coupon: " : "Wallet: ";

            $("#discount-msg").html(
                '<div class="alert ' +
                    alertClass +
                    ' alert-dismissible fade show">' +
                    '<i class="fas ' +
                    icon +
                    ' me-2"></i>' +
                    "<strong>" +
                    prefix +
                    "</strong>" +
                    resp.message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    "</div>"
            );

            setTimeout(function () {
                $("#discount-msg").fadeOut(500, function () {
                    $(this).html("").show();
                });
            }, 5000);
        }

        // Función para mostrar errores
        function showDiscountError(xhr, type) {
            let message =
                "Error applying " +
                (type === "coupon" ? "coupon" : "wallet credit");
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                const errors = xhr.responseJSON.errors;
                const firstKey = Object.keys(errors)[0];
                message = errors[firstKey][0];
            }

            $("#discount-msg").html(
                '<div class="alert alert-danger alert-dismissible fade show">' +
                    '<i class="fas fa-exclamation-circle me-2"></i>' +
                    message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    "</div>"
            );
        }

        // Inicializar cuando el documento esté listo
        $(document).ready(function () {
            // ✅ CARGAR EL CARRITO AL INICIAR
            loadCart();

            // Formulario único para cupón/wallet
            $(document).on("submit", "#applyDiscountForm", function (e) {
                e.preventDefault();
                var input = $("#discount_code").val().trim();

                if (!input) {
                    $("#discount-msg").html(
                        '<div class="alert alert-danger alert-dismissible fade show">' +
                            "Please enter a coupon code or wallet amount." +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                            "</div>"
                    );
                    return;
                }

                const discountType = detectDiscountType(input);
                console.log(
                    "Detected discount type:",
                    discountType,
                    "for input:",
                    input
                );

                if (discountType === "wallet") {
                    if (!window.isLoggedIn) {
                        $("#discount-msg").html(
                            '<div class="alert alert-danger alert-dismissible fade show">' +
                                "Please login to use wallet credit." +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                                "</div>"
                        );
                        return;
                    }
                    applyWalletAmount(input);
                } else {
                    applyCouponCode(input);
                }
            });

            // Apply max wallet balance
            $(document).on("click", "#applyMaxWallet", function (e) {
                e.preventDefault();
                if (!window.isLoggedIn) {
                    $("#discount-msg").html(
                        '<div class="alert alert-danger alert-dismissible fade show">' +
                            "Please login to use wallet credit." +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                            "</div>"
                    );
                    return;
                }
                var csrf = $('meta[name="csrf-token"]').attr("content");
                $.ajax({
                    url: "/cart/apply-wallet",
                    type: "POST",
                    headers: { "X-CSRF-TOKEN": csrf },
                    data: { wallet_amount: "" },
                    dataType: "json",
                    success: function (resp) {
                        showDiscountMessage(resp, "wallet");
                        replaceFragments(resp);
                        if (resp.status === true) $("#discount_code").val("");
                    },
                    error: function (xhr) {
                        showDiscountError(xhr, "wallet");
                    },
                });
            });

            // Remove wallet
            $(document).on("click", "#removeWalletBtn", function (e) {
                e.preventDefault();
                var csrf = $('meta[name="csrf-token"]').attr("content");
                $.ajax({
                    url: "/cart/remove-wallet",
                    type: "POST",
                    headers: { "X-CSRF-TOKEN": csrf },
                    dataType: "json",
                    success: function (resp) {
                        showDiscountMessage(resp, "wallet");
                        replaceFragments(resp);
                    },
                    error: function (xhr) {
                        showDiscountError(xhr, "wallet");
                    },
                });
            });

            // Cargar balance del wallet al iniciar (si está en página del carrito)
            if (window.isLoggedIn && $("#available-balance").length) {
                loadWalletBalance();
            }
        });
    })(jQuery); // ✅ ESTA ES LA LÍNEA QUE CIERRA TODO - NO LA BORRES
// Login
$(document).on("submit", "#forLogin", function (e) {
    e.preventDefault();

    var $form = $(this);
    var $submitButton = $("#loginButton");
    var originalText = $submitButton.html();

    // Mostrar loading
    $submitButton
        .prop("disabled", true)
        .html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    // Limpiar errores anteriores
    $(".help-block.text-danger").html("").hide();
    $("#loginSuccess").html("").hide();

    // Obtener datos del formulario
    var formData = {
        email: $("#loginEmail").val(),
        password: $("#loginPassword").val(),
        user_type: $('input[name="user_type"]:checked').val(),
        remember: $("#remember").is(":checked"),
    };

    $.ajax({
        url: "/user/login",
        type: "POST",
        data: formData,
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (response.success) {
                // ✅ MOSTRAR MENSAJE DE ÉXITO ANTES DE REDIRIGIR
                $("#loginSuccess").html(
                    '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                        '<i class="fas fa-check-circle mr-2"></i>' +
                        "<strong>Success!</strong> " +
                        response.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        "</div>"
                );

                // ✅ ESPERAR 2 SEGUNDOS PARA QUE EL USUARIO VEA EL MENSAJE
                setTimeout(function () {
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    } else {
                        window.location.href = "/";
                    }
                }, 2000); // ← 2 segundos para ver el mensaje
            } else {
                $("#loginSuccess").html(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        '<i class="fas fa-exclamation-triangle mr-2"></i>' +
                        "<strong>Error!</strong> " +
                        response.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        "</div>"
                );
            }
        },
        error: function (xhr) {
            var errors = xhr.responseJSON?.errors;

            if (errors) {
                // Mostrar errores de validación en cada campo
                $.each(errors, function (field, messages) {
                    var $errorField = $('[data-error-for="' + field + '"]');
                    if ($errorField.length) {
                        $errorField.html(messages[0]).show();
                    } else {
                        // Si no encuentra el campo específico, mostrar en general
                        $("#loginSuccess").html(
                            '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                '<i class="fas fa-exclamation-triangle mr-2"></i>' +
                                "<strong>Error!</strong> " +
                                messages[0] +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                                "</div>"
                        );
                    }
                });
            } else if (xhr.responseJSON?.message) {
                // Error con mensaje específico
                $("#loginSuccess").html(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        '<i class="fas fa-exclamation-triangle mr-2"></i>' +
                        "<strong>Error!</strong> " +
                        xhr.responseJSON.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        "</div>"
                );
            } else {
                // Error genérico
                $("#loginSuccess").html(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        '<i class="fas fa-exclamation-triangle mr-2"></i>' +
                        "<strong>Error!</strong> Something went wrong. Please try again." +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        "</div>"
                );
            }
        },
        complete: function () {
            // Restaurar botón
            $submitButton.prop("disabled", false).html(originalText);
        },
    });
});

// Limpiar errores al escribir en los campos
$(document).on("input", "#forLogin input", function () {
    var fieldName = $(this).attr("name");
    if (fieldName) {
        $('[data-error-for="' + fieldName + '"]')
            .html("")
            .hide();
    }
});

// Register
$(document).on("submit", "#registerForm", function (e) {
    e.preventDefault();

    var $form = $(this);
    var $submitButton = $("#registerButton");
    var originalText = $submitButton.html();

    // Mostrar loading
    $submitButton
        .prop("disabled", true)
        .html('<i class="fa fa-spinner fa-spin"></i> Creating Account...');

    // Limpiar errores anteriores
    $(".help-block.text-danger").html("").hide();
    $("#registerSuccess").html("").hide();

    // Obtener datos del formulario
    var formData = {
        name: $("#registerName").val(),
        email: $("#registerEmail").val(),
        password: $("#registerPassword").val(),
        password_confirmation: $("#registerPasswordConfirmation").val(),
        user_type: $('input[name="user_type"]:checked').val(),
        phone: $("#registerPhone").val(),
        company: $("#registerCompany").val(),
        address_line_1: $("#registerAddress").val(),
        city: $("#registerCity").val(),
        province: $("#registerProvince").val(),
    };

    console.log("Enviando datos:", formData);

    // ✅ CORREGIDO: Usar URL directa en lugar de {{ route() }}
    $.ajax({
        url: "/user/register", // ← Cambiado a URL directa
        type: "POST",
        data: formData,
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            console.log("Success response:", response);
            if (response.success) {
                $("#registerSuccess").html(
                    '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                        "<strong>Success!</strong> " +
                        response.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        "</div>"
                );

                $form[0].reset();

                setTimeout(function () {
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    } else {
                        window.location.href = "/"; // ← También corregido
                    }
                }, 2000);
            } else {
                $("#registerSuccess").html(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        "<strong>Error!</strong> " +
                        response.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        "</div>"
                );
            }
        },
        error: function (xhr) {
            console.log("Error response:", xhr.responseJSON);
            var errors = xhr.responseJSON?.errors;

            if (errors) {
                console.log("Errores de validación:", errors);
                $.each(errors, function (field, messages) {
                    var $errorField = $('[data-error-for="' + field + '"]');
                    if ($errorField.length) {
                        $errorField.html(messages[0]).show();
                    } else {
                        $("#registerSuccess").html(
                            '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                "<strong>Error!</strong> " +
                                messages[0] +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                                "</div>"
                        );
                    }
                });
            } else if (xhr.responseJSON?.message) {
                $("#registerSuccess").html(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        "<strong>Error!</strong> " +
                        xhr.responseJSON.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        "</div>"
                );
            } else {
                $("#registerSuccess").html(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        "<strong>Error!</strong> Something went wrong. Please try again." +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        "</div>"
                );
            }
        },
        complete: function () {
            $submitButton.prop("disabled", false).html(originalText);
        },
    });
});

// ... el resto del JavaScript permanece igual
$(document).on("change", 'input[name="user_type"]', function () {
    var userType = $(this).val();
    var $companyField = $("#registerCompany").closest(".control-group");

    if (userType === "Vendor") {
        $companyField.show();
        $("#registerCompany").attr("required", true);
    } else {
        $companyField.hide();
        $("#registerCompany").removeAttr("required");
    }
});

$(document).on(
    "input",
    "#registerPassword, #registerPasswordConfirmation",
    function () {
        var password = $("#registerPassword").val();
        var confirmPassword = $("#registerPasswordConfirmation").val();
        var $confirmError = $('[data-error-for="password_confirmation"]');

        if (confirmPassword && password !== confirmPassword) {
            $confirmError.html("Passwords do not match").show();
        } else {
            $confirmError.html("").hide();
        }
    }
);

$(document).on(
    "input",
    "#registerForm input, #registerForm textarea",
    function () {
        var fieldName = $(this).attr("name");
        if (fieldName) {
            $('[data-error-for="' + fieldName + '"]')
                .html("")
                .hide();
        }
    }
);

$(document).ready(function () {
    var initialUserType = $('input[name="user_type"]:checked').val();
    var $companyField = $("#registerCompany").closest(".control-group");

    if (initialUserType !== "Vendor") {
        $companyField.hide();
        $("#registerCompany").removeAttr("required");
    }
});

// Mostrar/ocultar campos de empresa según el tipo de usuario
$(document).on("change", 'input[name="user_type"]', function () {
    var userType = $(this).val();
    var $companyField = $("#registerCompany").closest(".control-group");

    if (userType === "Vendor") {
        $companyField.show();
        $("#registerCompany").attr("required", true);
    } else {
        $companyField.hide();
        $("#registerCompany").removeAttr("required");
    }
});

// Validación de contraseña en tiempo real
$(document).on(
    "input",
    "#registerPassword, #registerPasswordConfirmation",
    function () {
        var password = $("#registerPassword").val();
        var confirmPassword = $("#registerPasswordConfirmation").val();
        var $confirmError = $('[data-error-for="password_confirmation"]');

        if (confirmPassword && password !== confirmPassword) {
            $confirmError.html("Passwords do not match").show();
        } else {
            $confirmError.html("").hide();
        }
    }
);

// Limpiar errores al escribir en los campos
$(document).on(
    "input",
    "#registerForm input, #registerForm textarea",
    function () {
        var fieldName = $(this).attr("name");
        if (fieldName) {
            $('[data-error-for="' + fieldName + '"]')
                .html("")
                .hide();
        }
    }
);

// Inicializar estado del campo empresa al cargar la página
$(document).ready(function () {
    var initialUserType = $('input[name="user_type"]:checked').val();
    var $companyField = $("#registerCompany").closest(".control-group");

    if (initialUserType !== "Vendor") {
        $companyField.hide();
        $("#registerCompany").removeAttr("required");
    }
});

// Currency switcher

(function () {
    function getCsrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute("content") : "";
    }

    var btn = document.getElementById("current-currency-btn");
    var list = document.getElementById("currency-list"); // ❌ CORREGIDO: agregado 'var'

    if (!btn || !list) return;

    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        list.classList.toggle("show");
    });

    document.addEventListener("click", function () {
        list.classList.remove("show");
    });

    list.addEventListener("click", function (e) {
        e.stopPropagation();
    });

    var switchUrl =
        window.appConfig && window.appConfig.currencySwitchUrl
            ? window.appConfig.currencySwitchUrl
            : "/currency/switch";

    var csrfToken = getCsrfToken();

    // ❌ CORREGIDO: 'currency-item' → '.currency-item' (selector de clase)
    document.querySelectorAll(".currency-item").forEach(function (el) {
        // ❌ CORREGIDO: querySelector → querySelectorAll
        el.addEventListener("click", function () {
            var code = this.getAttribute("data-code");
            if (!code) return;

            fetch(switchUrl, {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json", // ❌ CORREGIDO: 'Acept' → 'Accept'
                },
                body: JSON.stringify({ code: code }),
            })
                .then(function (res) {
                    return res.json().catch(function () {
                        return {};
                    });
                }) // ❌ CORREGIDO: cerrado el then anterior
                .then(function (resp) {
                    // ❌ CORREGIDO: nuevo then para el JSON
                    if (resp && resp.status === "success") {
                        location.reload(); // ❌ CORREGIDO: fuera del if
                    } else {
                        alert(resp.message || "Could not switch currency");
                    }
                })
                .catch(function (err) {
                    console.error(err);
                    alert("Network error");
                });
        });
    });
})();

// currency-switcher.js
document.addEventListener("DOMContentLoaded", function () {
    const currencyOptions = document.querySelectorAll(".currency-option");

    currencyOptions.forEach((option) => {
        option.addEventListener("click", function (e) {
            e.preventDefault();
            const currencyCode = this.getAttribute("data-currency");
            const currencySymbol = this.getAttribute("data-symbol");
            switchCurrency(currencyCode, currencySymbol);
        });
    });

    function switchCurrency(currencyCode, currencySymbol) {
        // Mostrar loading
        const dropdownButton = document.getElementById("currencyDropdown");
        const originalHTML = dropdownButton.innerHTML;
        dropdownButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1"></span> Switching...';
        dropdownButton.disabled = true;

        fetch("/currency/switch", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute("content"),
            },
            body: JSON.stringify({ code: currencyCode }),
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.status === "success") {
                    // Actualizar el botón del dropdown
                    updateCurrencyDisplay(data.code, data.symbol, data.flag);

                    // Recargar la página para actualizar precios
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                } else {
                    alert(data.message || "Error switching currency");
                    dropdownButton.innerHTML = originalHTML;
                    dropdownButton.disabled = false;
                }
            })
            .catch((error) => {
                console.error("Error switching currency:", error);
                alert("Network error. Please try again.");
                dropdownButton.innerHTML = originalHTML;
                dropdownButton.disabled = false;
            });
    }

    function updateCurrencyDisplay(code, symbol, flag) {
        // Actualizar el botón del dropdown
        const dropdownButton = document.getElementById("currencyDropdown");
        let flagHtml = "";

        if (flag) {
            flagHtml = `<img src="/front/images/flags/${flag}" alt="${code}" style="height: 16px; width: 24px;" class="me-1">`;
        }

        dropdownButton.innerHTML = `${flagHtml}<span class="current-currency-symbol">${symbol}</span> <span class="current-currency-code">${code}</span>`;
    }
});
(function ($) {
    "use strict";

    // =============================================
    // SISTEMA DE CALIFICACIÓN CON ESTRELLAS
    // =============================================

    const ReviewRating = {
        init: function () {
            this.initializeStarRating();
            this.handleReviewForm();
        },

        // Inicializar el sistema de estrellas
        initializeStarRating: function () {
            const self = this;

            $(document).on("click", "#star-rating i", function () {
                const rating = $(this).data("value");
                self.setStarRating(rating);
                $("#rating-input").val(rating);
            });

            $(document).on("mouseenter", "#star-rating i", function () {
                const hoverRating = $(this).data("value");
                self.highlightStars(hoverRating);
            });

            $(document).on("mouseleave", "#star-rating i", function () {
                const currentRating = $("#rating-input").val();
                self.highlightStars(currentRating);
            });
        },

        // Resaltar estrellas según la calificación
        highlightStars: function (rating) {
            $("#star-rating i").each(function () {
                const starValue = $(this).data("value");
                if (starValue <= rating) {
                    $(this).removeClass("far").addClass("fas");
                } else {
                    $(this).removeClass("fas").addClass("far");
                }
            });
        },

        // Establecer calificación
        setStarRating: function (rating) {
            this.highlightStars(rating);

            // Opcional: Mostrar mensaje de calificación seleccionada
            const ratingMessages = {
                1: "Poor",
                2: "Fair",
                3: "Good",
                4: "Very Good",
                5: "Excellent",
            };

            $("#rating-feedback").remove();
            $("#star-rating").after(
                `<small id="rating-feedback" class="text-muted d-block mt-1">${ratingMessages[rating]}</small>`
            );
        },

        // Manejar envío del formulario de reseñas
        // En tu archivo review-rating.js, actualiza la función handleReviewForm:
        handleReviewForm: function () {
            const self = this;

            $(document).on("submit", "#reviewForm", function (e) {
                e.preventDefault();

                const $form = $(this);
                const $submitBtn = $form.find('button[type="submit"]');
                const rating = $("#rating-input").val();

                // Validar calificación
                if (!rating || rating == 0 || rating == "0") {
                    self.showAlert(
                        "Please select a rating before submitting.",
                        "danger"
                    );
                    return false;
                }

                // Validar review
                const reviewText = $("#review_text").val().trim();
                if (!reviewText) {
                    self.showAlert(
                        "Please write your review before submitting.",
                        "danger"
                    );
                    return false;
                }

                // Mostrar loading
                $submitBtn
                    .prop("disabled", true)
                    .html(
                        '<i class="fa fa-spinner fa-spin mr-1"></i> Submitting...'
                    );

                // Enviar via AJAX
                $.ajax({
                    url: $form.attr("action"),
                    type: "POST",
                    data: $form.serialize(),
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                    success: function (response) {
                        console.log("Review response:", response); // Para debug

                        if (response.status === "success") {
                            self.showAlert(response.message, "success");
                            // Reset más seguro
                            self.resetForm();

                            // No recargar la página, solo mostrar mensaje
                            // Las reseñas aparecerán cuando el admin las apruebe
                        } else {
                            self.showAlert(response.message, "danger");
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Review error:", error, xhr.responseText);
                        let message =
                            "An error occurred while submitting your review.";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        } else if (xhr.responseText) {
                            try {
                                const jsonResponse = JSON.parse(
                                    xhr.responseText
                                );
                                message = jsonResponse.message || message;
                            } catch (e) {
                                message = xhr.responseText;
                            }
                        }
                        self.showAlert(message, "danger");
                    },
                    complete: function () {
                        $submitBtn
                            .prop("disabled", false)
                            .html("Leave Your Review");
                    },
                });
            });
        },

        // Reset más seguro
        resetForm: function () {
            const $form = $("#reviewForm");
            if ($form.length) {
                $form[0].reset();
            }
            this.setStarRating(0);
            $("#rating-input").val("0");
            $(".review-alert").remove();

            // Remover feedback de rating
            $("#rating-feedback").remove();
        },

        // Mostrar alertas
        showAlert: function (message, type) {
            // Remover alertas existentes
            $(".review-alert").remove();

            const alertClass =
                type === "success" ? "alert-success" : "alert-danger";
            const alertHtml = `
                <div class="alert ${alertClass} review-alert mt-3">
                    ${message}
                </div>
            `;

            $("#reviewForm").prepend(alertHtml);

            // Auto-remover después de 5 segundos
            setTimeout(() => {
                $(".review-alert").fadeOut(300, function () {
                    $(this).remove();
                });
            }, 5000);
        },

        // Resetear formulario
        resetForm: function () {
            $("#reviewForm")[0].reset();
            this.setStarRating(0);
            $("#rating-input").val(0);
            $(".review-alert").remove();
        },
    };

    // Inicializar cuando el documento esté listo
    $(document).ready(function () {
        ReviewRating.init();
    });

    // Hacer disponible globalmente si es necesario
    window.ReviewRating = ReviewRating;
})(jQuery);
// checkout.js
(function ($) {
    "use strict";

    // Inicializar cuando el documento esté listo
    $(document).ready(function () {
        const csrfToken = $('meta[name="csrf-token"]').attr("content");

        // =============================================
        // MANEJO DE DIRECCIONES
        // =============================================

        // Mostrar/ocultar formulario de dirección
        $("#add-address-btn").on("click", function () {
            $("#add-address-form").collapse("toggle");
        });

        // Auto-abrir formulario si hay errores de validación
        if ($(".is-invalid").length > 0) {
            $("#add-address-form").collapse("show");
        }

        // Selección de dirección existente
        $(document).on("change", 'input[name="selected_address"]', function () {
            const addressId = $(this).val();
            $("#selected_address_input").val(addressId);

            // Mostrar feedback visual
            $(".border").removeClass("border-primary");
            $(this).closest(".border").addClass("border-primary");

            console.log("Address selected:", addressId);
        });

        // =============================================
        // MANEJO DE PAÍSES Y CONDADOS
        // =============================================

        // Toggle entre selector de condado y campo de texto
        $("#country").on("change", function () {
            const country = $(this).val();
            const isUK = country === "United Kingdom";

            if (isUK) {
                $("#county_select_wrapper").removeClass("d-none");
                $("#county_text_wrapper").addClass("d-none");
                $("#county_select").prop("required", true);
                $("#county_text").prop("required", false);
            } else {
                $("#county_select_wrapper").addClass("d-none");
                $("#county_text_wrapper").removeClass("d-none");
                $("#county_select").prop("required", false);
                $("#county_text").prop("required", true);
            }
        });

        // Inicializar estado del país al cargar la página
        $("#country").trigger("change");

        // =============================================
        // VALIDACIÓN DE FORMULARIO DE DIRECCIÓN
        // =============================================

        $("#checkoutAddAddressForm").on("submit", function (e) {
            e.preventDefault();

            if (validateAddressForm()) {
                // Mostrar loader
                showFormLoader(true);

                // Enviar formulario
                $(this).off("submit").submit();
            }
        });

        function validateAddressForm() {
            let isValid = true;
            const form = $("#checkoutAddAddressForm");

            // Limpiar errores previos
            form.find(".is-invalid").removeClass("is-invalid");
            form.find(".text-danger").remove();

            // Validar campos requeridos
            const requiredFields = [
                "first_name",
                "last_name",
                "email",
                "mobile",
                "address_line_1",
                "city",
                "postcode",
            ];

            requiredFields.forEach((field) => {
                const input = $(`#${field}`);
                if (!input.val().trim()) {
                    input.addClass("is-invalid");
                    input.after(
                        `<p class="text-danger mt-1">This field is required.</p>`
                    );
                    isValid = false;
                }
            });

            // Validar email
            const email = $("#email").val().trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email && !emailRegex.test(email)) {
                $("#email").addClass("is-invalid");
                $("#email").after(
                    `<p class="text-danger mt-1">Please enter a valid email address.</p>`
                );
                isValid = false;
            }

            // Validar teléfono (solo verificar que tenga algo)
            const mobile = $("#mobile").val().trim();
            if (mobile && mobile.length < 5) {
                $("#mobile").addClass("is-invalid");
                $("#mobile").after(
                    `<p class="text-danger mt-1">Please enter a valid mobile number.</p>`
                );
                isValid = false;
            }

            if (!isValid) {
                // Scroll al primer error
                const firstError = form.find(".is-invalid").first();
                if (firstError.length) {
                    $("html, body").animate(
                        {
                            scrollTop: firstError.offset().top - 100,
                        },
                        500
                    );
                }
            }

            return isValid;
        }

        // =============================================
        // BÚSQUEDA DE CÓDIGO POSTAL (OPCIONAL)
        // =============================================

        $("#postcode").on("blur", function () {
            const postcode = $(this).val().trim();

            if (postcode && postcode.length > 3) {
                lookupPostcode(postcode);
            }
        });

        function lookupPostcode(postcode) {
            console.log("Looking up postcode:", postcode);

            // Mostrar loader
            $("#postcodeLoader").removeClass("d-none");

            $.ajax({
                url: `/user/postcode-lookup/${encodeURIComponent(postcode)}`,
                type: "GET",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                },
                success: function (response) {
                    console.log("Postcode lookup response:", response);
                    if (response.success) {
                        // Auto-completar campos si la API devuelve datos
                        if (response.data) {
                            autoFillAddress(response.data);
                        } else {
                            autoFillAddress(response); // Usar respuesta directa
                        }
                    } else {
                        console.log("Lookup failed:", response.message);
                    }
                },
                error: function (xhr, status, error) {
                    console.log(
                        "Postcode lookup error:",
                        error,
                        xhr.responseText
                    );
                },
                complete: function () {
                    // Ocultar loader
                    $("#postcodeLoader").addClass("d-none");
                },
            });
        }

        function autoFillAddress(data) {
            console.log("Auto-filling address with data:", data);

            // Llenar campos básicos
            if (data.address_line_1) {
                $("#address_line_1").val(data.address_line_1);
            }
            if (data.city) {
                $("#city").val(data.city);
            }

            // Establecer país SIEMPRE como United Kingdom para códigos postales UK
            $("#country").val("United Kingdom");

            // Llenar condado después de un pequeño delay para asegurar que el dropdown esté visible
            setTimeout(() => {
                if (data.county) {
                    fillCountyField(data.county);
                }
            }, 50);
        }

        function fillCountyField(countyName) {
            // Mapeo completo de boroughs/lugares a condados reales
            const countyMappings = {
                // Londres y boroughs
                southwark: "Greater London",
                westminster: "Greater London",
                camden: "Greater London",
                islington: "Greater London",
                hackney: "Greater London",
                "tower hamlets": "Greater London",
                greenwich: "Greater London",
                lewisham: "Greater London",
                lambeth: "Greater London",
                wandsworth: "Greater London",
                hammersmith: "Greater London",
                kensington: "Greater London",
                chelsea: "Greater London",

                // Yorkshire
                wakefield: "West Yorkshire",
                leeds: "West Yorkshire",
                bradford: "West Yorkshire",
                calderdale: "West Yorkshire",
                kirklees: "West Yorkshire",
                sheffield: "South Yorkshire",
                doncaster: "South Yorkshire",
                rotherham: "South Yorkshire",
                barnsley: "South Yorkshire",
                york: "North Yorkshire",

                // Manchester y alrededores
                manchester: "Greater Manchester",
                salford: "Greater Manchester",
                stockport: "Greater Manchester",
                oldham: "Greater Manchester",
                rochdale: "Greater Manchester",
                bury: "Greater Manchester",
                wigan: "Greater Manchester",
                bolton: "Greater Manchester",
                trafford: "Greater Manchester",

                // Midlands
                birmingham: "West Midlands",
                coventry: "West Midlands",
                wolverhampton: "West Midlands",
                dudley: "West Midlands",
                walsall: "West Midlands",
                sandwell: "West Midlands",
                solihull: "West Midlands",

                // Liverpool
                liverpool: "Merseyside",
                wirral: "Merseyside",
                sefton: "Merseyside",
                "st. helens": "Merseyside",
                knowsley: "Merseyside",

                // Bristol
                bristol: "Bristol",
            };

            const normalizedCounty = countyName.toLowerCase().trim();

            // Buscar mapeo
            let mappedCounty = countyMappings[normalizedCounty];

            // Si no hay mapeo exacto, buscar coincidencia parcial
            if (!mappedCounty) {
                for (const [key, value] of Object.entries(countyMappings)) {
                    if (
                        normalizedCounty.includes(key) ||
                        key.includes(normalizedCounty)
                    ) {
                        mappedCounty = value;
                        break;
                    }
                }
            }

            mappedCounty = mappedCounty || countyName;

            console.log("County mapping:", countyName, "->", mappedCounty);

            // DETECTAR QUÉ CAMPOS EXISTEN EN LA PÁGINA ACTUAL

            // 1. Primero intentar con el campo de CHECKOUT (#county_select)
            const checkoutCountySelect = $("#county_select");
            if (checkoutCountySelect.length > 0) {
                console.log("Found checkout county select field");

                // Buscar en las opciones del select de Checkout
                const exactMatch = checkoutCountySelect
                    .find("option")
                    .filter(function () {
                        return (
                            $(this).text().toLowerCase() ===
                            mappedCounty.toLowerCase()
                        );
                    });

                if (exactMatch.length > 0) {
                    checkoutCountySelect.val(exactMatch.val());
                    console.log(
                        "✅ County matched in checkout:",
                        exactMatch.val()
                    );
                } else {
                    // Buscar coincidencia parcial
                    const partialMatch = checkoutCountySelect
                        .find("option")
                        .filter(function () {
                            const optionText = $(this).text().toLowerCase();
                            return (
                                optionText.includes(
                                    mappedCounty.toLowerCase()
                                ) ||
                                mappedCounty.toLowerCase().includes(optionText)
                            );
                        });

                    if (partialMatch.length > 0) {
                        checkoutCountySelect.val(partialMatch.val());
                        console.log(
                            "✅ County partial match in checkout:",
                            partialMatch.val()
                        );
                    } else {
                        console.log(
                            "❌ County not found in checkout dropdown:",
                            mappedCounty
                        );

                        // Mostrar todas las opciones disponibles para debug
                        const availableOptions = checkoutCountySelect
                            .find("option")
                            .map(function () {
                                return $(this).text();
                            })
                            .get();
                        console.log(
                            "Available counties in checkout:",
                            availableOptions
                        );

                        // Usar el campo de texto como fallback
                        const countyText = $("#county_text");
                        if (countyText.length > 0) {
                            countyText.val(mappedCounty);
                            console.log(
                                "🔄 County set in text field as fallback:",
                                mappedCounty
                            );
                        }
                    }
                }
                return;
            }

            // 2. Si no existe checkout field, usar el campo de ACCOUNT (#county)
            const accountCountyField = $("#county");
            if (accountCountyField.length > 0) {
                console.log("Found account county field");

                // Buscar en las opciones del select de Account
                const exactMatch = accountCountyField
                    .find("option")
                    .filter(function () {
                        return (
                            $(this).text().toLowerCase() ===
                            mappedCounty.toLowerCase()
                        );
                    });

                if (exactMatch.length > 0) {
                    accountCountyField.val(exactMatch.val());
                    console.log(
                        "✅ County matched in account:",
                        exactMatch.val()
                    );
                } else {
                    // Buscar coincidencia parcial
                    const partialMatch = accountCountyField
                        .find("option")
                        .filter(function () {
                            const optionText = $(this).text().toLowerCase();
                            return (
                                optionText.includes(
                                    mappedCounty.toLowerCase()
                                ) ||
                                mappedCounty.toLowerCase().includes(optionText)
                            );
                        });

                    if (partialMatch.length > 0) {
                        accountCountyField.val(partialMatch.val());
                        console.log(
                            "✅ County partial match in account:",
                            partialMatch.val()
                        );
                    } else {
                        console.log(
                            "❌ County not found in account dropdown:",
                            mappedCounty
                        );

                        // Mostrar todas las opciones disponibles para debug
                        const availableOptions = accountCountyField
                            .find("option")
                            .map(function () {
                                return $(this).text();
                            })
                            .get();
                        console.log(
                            "Available counties in account:",
                            availableOptions
                        );
                    }
                }
                return;
            }

            // 3. Si solo existe el campo de texto
            const countyText = $("#county_text");
            if (countyText.length > 0) {
                countyText.val(mappedCounty);
                console.log("✅ County set in text field:", mappedCounty);
                return;
            }

            console.log("❌ No county fields found on this page");
        }

        function setCountyValue(countyName) {
            const country = $("#country").val();
            const isUK = country === "United Kingdom";

            if (isUK) {
                // Buscar el condado en el dropdown (case insensitive)
                const countySelect = $("#county_select");
                const option = countySelect.find("option").filter(function () {
                    return (
                        $(this).text().toLowerCase() ===
                        countyName.toLowerCase()
                    );
                });

                if (option.length > 0) {
                    // Si encuentra coincidencia exacta
                    countySelect.val(option.val());
                    console.log("County matched:", option.val());
                } else {
                    // Si no encuentra, buscar coincidencia parcial
                    const partialOption = countySelect
                        .find("option")
                        .filter(function () {
                            return (
                                $(this)
                                    .text()
                                    .toLowerCase()
                                    .includes(countyName.toLowerCase()) ||
                                countyName
                                    .toLowerCase()
                                    .includes($(this).text().toLowerCase())
                            );
                        });

                    if (partialOption.length > 0) {
                        countySelect.val(partialOption.val());
                        console.log(
                            "County partial match:",
                            partialOption.val()
                        );
                    } else {
                        console.log(
                            "County not found in dropdown:",
                            countyName
                        );
                        // Poner el valor en el campo de texto como fallback
                        $("#county_text").val(countyName);
                    }
                }
            } else {
                // Para otros países, usar el campo de texto
                $("#county_text").val(countyName);
            }
        }

        // =============================================
        // MANEJO DE MÉTODOS DE PAGO
        // =============================================

        $(document).on("change", 'input[name="payment_method"]', function () {
            const method = $(this).val();
            updatePaymentMethod(method);
        });

        function updatePaymentMethod(method) {
            // Remover clases activas previas
            $(".payment-method-card").removeClass("border-primary bg-light");

            // Agregar clase activa al método seleccionado
            $(`input[name="payment_method"][value="${method}"]`)
                .closest(".form-group")
                .addClass("border-primary bg-light");

            console.log("Payment method selected:", method);

            // Aquí puedes agregar lógica específica para cada método de pago
            switch (method) {
                case "paypal":
                    // Preparar para PayPal
                    break;
                case "banktransfer":
                    // Mostrar información de transferencia bancaria
                    break;
                default:
                    break;
            }
        }

        // =============================================
        // VALIDACIÓN DE PEDIDO
        // =============================================

        $("#checkoutPlaceOrderForm").on("submit", function (e) {
            if (!validateOrder()) {
                e.preventDefault();
                showOrderError(
                    "Please complete all required information before placing your order."
                );
            }
        });

        function validateOrder() {
            // Verificar que se haya seleccionado una dirección
            const addressSelected =
                $('input[name="selected_address"]:checked').length > 0;
            if (!addressSelected) {
                showOrderError("Please select a delivery address.");
                scrollToAddressSection();
                return false;
            }

            // Verificar que se haya seleccionado un método de pago
            const paymentSelected =
                $('input[name="payment_method"]:checked').length > 0;
            if (!paymentSelected) {
                showOrderError("Please select a payment method.");
                scrollToPaymentSection();
                return false;
            }

            return true;
        }

        function scrollToAddressSection() {
            $("html, body").animate(
                {
                    scrollTop:
                        $('.card-header:contains("Saved Addresses")').offset()
                            .top - 100,
                },
                500
            );
        }

        function scrollToPaymentSection() {
            $("html, body").animate(
                {
                    scrollTop:
                        $('.card-header:contains("Payment Methods")').offset()
                            .top - 100,
                },
                500
            );
        }

        // =============================================
        // FUNCIONES DE UTILIDAD
        // =============================================

        function showFormLoader(show) {
            if (show) {
                $("#checkoutAddAddressForm")
                    .find('button[type="submit"]')
                    .prop("disabled", true)
                    .html(
                        '<i class="fas fa-spinner fa-spin me-2"></i>Adding Address...'
                    );
            } else {
                $("#checkoutAddAddressForm")
                    .find('button[type="submit"]')
                    .prop("disabled", false)
                    .html("Add Address");
            }
        }

        function showOrderError(message) {
            // Remover mensajes previos
            $(".order-error-message").remove();

            // Crear y mostrar nuevo mensaje
            const errorHtml = `
                <div class="alert alert-danger alert-dismissible fade show order-error-message" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;

            $('.card-header:contains("Payment Methods")')
                .closest(".card")
                .before(errorHtml);

            // Auto-remover después de 5 segundos
            setTimeout(() => {
                $(".order-error-message").alert("close");
            }, 5000);
        }

        function showSuccessMessage(message) {
            // Remover mensajes previos
            $(".order-success-message").remove();

            const successHtml = `
                <div class="alert alert-success alert-dismissible fade show order-success-message" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;

            $(".container-fluid").prepend(successHtml);
        }

        // =============================================
        // MANEJO DE MENSAJES FLASH
        // =============================================

        // Mostrar mensajes de éxito/error de Laravel
        function showFlashMessages() {
            // Buscar mensajes en data attributes o elementos hidden
            const successMessage = $("[data-success-message]").data(
                "success-message"
            );
            const errorMessage = $("[data-error-message]").data(
                "error-message"
            );

            if (successMessage) {
                showSuccessMessage(successMessage);
            }

            if (errorMessage) {
                showOrderError(errorMessage);
            }
        }

        // Auto-seleccionar nueva dirección si se acaba de agregar
        function selectNewAddressIfExists() {
            const newAddressId = $("[data-new-address-id]").data(
                "new-address-id"
            );
            if (newAddressId) {
                $(`#address${newAddressId}`)
                    .prop("checked", true)
                    .trigger("change");

                // Scroll a la nueva dirección
                $("html, body").animate(
                    {
                        scrollTop:
                            $(`#address${newAddressId}`).offset().top - 100,
                    },
                    500
                );
            }
        }

        // =============================================
        // INICIALIZACIÓN
        // =============================================

        // Inicializar mensajes flash
        showFlashMessages();

        // Auto-seleccionar nueva dirección
        selectNewAddressIfExists();

        // Inicializar método de pago seleccionado
        const selectedPayment = $('input[name="payment_method"]:checked').val();
        if (selectedPayment) {
            updatePaymentMethod(selectedPayment);
        }

        // Inicializar dirección seleccionada
        const selectedAddress = $('input[name="selected_address"]:checked');
        if (selectedAddress.length) {
            selectedAddress.closest(".border").addClass("border-primary");
        }

        console.log("Checkout page initialized");
    });
})(jQuery);
