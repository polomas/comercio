$(document).ready(function () {
    const maxField = 10;
    const wrapper = $(".field_wrapper");
    const addButton = ".add_button"; // Selector de clase, no variable
    const removeTmpl =
        '<a href="javascript:void(0);" class="btn btn-sm btn-danger remove_button" title="Remove Row"><i class="fas fa-minus"></i></a>';

    $(document).on("click", addButton, function (e) {
        e.preventDefault();
        if (wrapper.find(".attribute_row").length >= maxField) return;

        // Clona la fila, limpia los inputs y agrega el botón de eliminar
        const row = $(this).closest(".attribute_row").clone();
        row.find("input").val("");
        // Si no existe el botón de eliminar, lo agrega
        row.find(addButton).replaceWith(removeTmpl); // Elimina cualquier botón de eliminar existente
        wrapper.append(row);
    });

    wrapper.on("click", ".remove_button", function (e) {
        e.preventDefault();
        $(this).closest(".attribute_row").remove();
    });
    // Check admin password is correct or not
    $("#current_pwd").keyup(function () {
        var current_pwd = $("#current_pwd").val();
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "post",
            url: "/admin/verify-password",
            data: { current_pwd: current_pwd },
            success: function (resp) {
                if (resp == "false") {
                    $("#verifyPwd").html(
                        "<font color='red'>Current Password is Incorrect</font>"
                    );
                } else if (resp == "true") {
                    $("#verifyPwd").html(
                        "<font color='green'>Current Password is Correct</font>"
                    );
                }
            },
            error: function () {
                alert("Error");
            },
        });
    });

    // Delete profile image
    $(document).on("click", "#deleteProfileImage", function () {
        if (confirm("Are you sure you want to delete your profile image?")) {
            var admin_id = $(this).data("admin-id");
            $.ajax({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
                type: "post",
                url: "delete-profile-image",
                data: { admin_id: admin_id },
                success: function (resp) {
                    if (resp["status"] == true) {
                        alert(resp["message"]);
                        $("#profileImageBlock").remove();
                    }
                },
                error: function () {
                    alert("Error occurred while deleting the profile image.");
                },
            });
        }
    });

    // Users

    // Función para actualizar el estado del usuario
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    console.log("CSRF Token:", csrfToken); // Verifica que no sea undefined

    $(".updateUserStatus").on("click", function () {
        const userId = $(this).data("user-id");
        const button = $(this);
        const icon = button.find("i");

        console.log("=== DEBUG UPDATE STATUS ===");
        console.log("User ID:", userId);
        console.log("CSRF Token:", csrfToken);

        button.prop("disabled", true);

        $.ajax({
            url: "/admin/users/update-status",
            type: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken, // Agregar en headers
            },
            data: {
                _token: csrfToken, // Y también en data por seguridad
                user_id: userId,
            },
            success: function (response) {
                console.log("✅ SUCCESS - Response:", response);
                if (response.status == 1) {
                    icon.removeClass("fa-toggle-off text-secondary").addClass(
                        "fa-toggle-on text-success"
                    );
                    button.attr("title", "Deactivate");
                } else {
                    icon.removeClass("fa-toggle-on text-success").addClass(
                        "fa-toggle-off text-secondary"
                    );
                    button.attr("title", "Activate");
                }
                console.log("Status updated successfully");
            },
            error: function (xhr, status, error) {
                console.log("❌ ERROR DETAILS:");
                console.log("Status:", status);
                console.log("Error:", error);
                console.log("Status Code:", xhr.status);

                alert("Error updating status - Check console for details");
            },
            complete: function () {
                button.prop("disabled", false);
            },
        });
    });

    // Función para mostrar notificaciones (opcional)
    function showNotification(message, type = "success") {
        // Puedes usar Toastr, SweetAlert o un simple alert
        if (type === "success") {
            toastr.success(message);
        } else {
            toastr.error(message);
        }
    }

    // Update subadmin status
    $(document).on("click", ".updateSubadminStatus", function () {
        var status = $(this).children("i").data("status");
        var subadmin_id = $(this).data("subadmin_id");
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "post",
            url: "/admin/update-subadmin-status",
            data: { status: status, subadmin_id: subadmin_id },
            success: function (resp) {
                if (resp["status"] == 0) {
                    $("a[data-subadmin_id='" + subadmin_id + "']").html(
                        "<i class='fas fa-toggle-off' style='color:grey' data-status='Inactive'></i>"
                    );
                } else if (resp["status"] == 1) {
                    $("a[data-subadmin_id='" + subadmin_id + "']").html(
                        "<i class='fas fa-toggle-on' style='color:green' data-status='Active'></i>"
                    );
                } else {
                    alert("Error occurred while updating the submit status.");
                }
            },
        });
    });

    $(document).on("click", ".updateCategoryStatus", function () {
        let $button = $(this);
        let status = $button.find("i").data("status");
        let category_id = $button.data("category-id");

        console.log("Enviando:", { status: status, category_id: category_id }); // Debug

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "post",
            url: "/admin/update-category-status",
            data: {
                status: status,
                category_id: category_id,
            },
            success: function (response) {
                console.log("Respuesta recibida:", response); // Debug

                if (response.status !== undefined) {
                    let newStatus =
                        response.status == 1 ? "Active" : "Inactive";
                    let iconClass =
                        newStatus == "Active"
                            ? "fas fa-toggle-on"
                            : "fas fa-toggle-off";
                    let iconColor = newStatus == "Active" ? "green" : "grey";

                    $button
                        .find("i")
                        .attr("class", iconClass)
                        .attr("data-status", newStatus);

                    $button.css("color", iconColor);
                } else {
                    console.error("Respuesta inesperada:", response);
                }
            },
            error: function (xhr) {
                console.error("Error en la petición:", xhr.responseText);
                alert(
                    "Error al actualizar el estado. Por favor recarga la página."
                );
            },
        });
    });

    $(document).on("click", ".updateBannerStatus", function () {
        let $button = $(this);
        let currentStatus = $button.data("status"); // 'Active' o 'Inactive'
        let bannerId = $button.data("banner-id");

        console.log("Enviando:", {
            current_status: currentStatus,
            banner_id: bannerId,
        });

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "POST",
            url: "/admin/update-banner-status",
            data: {
                status: currentStatus, // Envía 'Active' o 'Inactive'
                banner_id: bannerId,
            },
            success: function (response) {
                console.log("Respuesta recibida:", response);

                if (response.status !== undefined) {
                    // Actualiza el botón con el nuevo estado
                    let newStatus =
                        response.status == 1 ? "Active" : "Inactive";
                    let iconClass =
                        newStatus == "Active"
                            ? "fas fa-toggle-on"
                            : "fas fa-toggle-off";
                    let iconColor = newStatus == "Active" ? "#3f6ed3" : "grey";

                    $button
                        .data("status", newStatus)
                        .find("i")
                        .attr("class", iconClass)
                        .css("color", iconColor);
                }
            },
            error: function (xhr) {
                console.error("Error en la petición:", xhr.responseText);
                alert(
                    "Error al actualizar el estado. Por favor recarga la página."
                );
            },
        });
    });
    $(document).on("click", ".updateCouponStatus", function () {
        let $button = $(this);
        let $icon = $button.find("i");
        let currentStatus = $icon.data("status"); // 'Active' o 'Inactive'
        let couponId = $button.attr("id").split("-")[1];

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "POST",
            url: "/admin/update-coupon-status",
            data: {
                status: currentStatus,
                coupon_id: couponId,
            },
            success: function (response) {
                if (response.status !== undefined) {
                    let newStatus =
                        response.status == 1 ? "Active" : "Inactive";
                    let iconClass =
                        newStatus == "Active"
                            ? "fas fa-toggle-on"
                            : "fas fa-toggle-off";
                    let iconColor = newStatus == "Active" ? "#48c256" : "grey";

                    $icon
                        .data("status", newStatus)
                        .attr("class", iconClass)
                        .css("color", iconColor);
                }
            },
            error: function (xhr) {
                console.error("Error en la petición:", xhr.responseText);
                alert(
                    "Error al actualizar el estado del cupón. Por favor recarga la página."
                );
            },
        });
    });

    // Delete Banner

    // Manejar eliminación de banners
    $(".btn-delete").click(function () {
        const bannerId = $(this).data("id");
        const bannerName = $(this).data("name");

        Swal.fire({
            title: "¿Estás seguro?",
            text: `You wont't be able to revert this.`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
        }).then((result) => {
            if (result.isConfirmed) {
                // Enviar el formulario de eliminación
                const form = $(this).closest("form");

                $.ajax({
                    url: form.attr("action"),
                    type: "POST",
                    data: {
                        _method: "DELETE",
                        _token: $('meta[name="csrf-token"]').attr("content"),
                    },
                    success: function (response) {
                        Swal.fire(
                            "¡Eliminado!",
                            "El banner ha sido eliminado.",
                            "success"
                        ).then(() => {
                            // Recargar la página o eliminar la fila
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        Swal.fire(
                            "Error",
                            "Hubo un problema al eliminar el banner.",
                            "error"
                        );
                    },
                });
            }
        });
    });

    // Stattus Products
    $(document).on("click", ".updateProductStatus", function () {
        let $button = $(this);
        let status = $button.find("i").data("status");
        let product_id = $button.data("product-id");

        console.log("Enviando:", { status: status, product_id: product_id }); // Debug

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "post",
            url: "/admin/update-product-status",
            data: {
                status: status,
                product_id: product_id,
            },
            success: function (response) {
                console.log("Respuesta recibida:", response); // Debug

                if (response.status !== undefined) {
                    let newStatus =
                        response.status == 1 ? "Active" : "Inactive";
                    let iconClass =
                        newStatus == "Active"
                            ? "fas fa-toggle-on"
                            : "fas fa-toggle-off";
                    let iconColor = newStatus == "Active" ? "green" : "grey";

                    $button
                        .find("i")
                        .attr("class", iconClass)
                        .attr("data-status", newStatus);

                    $button.css("color", iconColor);
                } else {
                    console.error("Respuesta inesperada:", response);
                }
            },
            error: function (xhr) {
                console.error("Error en la petición:", xhr.responseText);
                alert(
                    "Error al actualizar el estado. Por favor recarga la página."
                );
            },
        });
    });
    $(document).on("click", ".updateFilterStatus", function () {
        let $button = $(this);
        let filter_id = $button.data("filter-id");

        console.log("Enviando:", { filter_id: filter_id }); // Debug

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "post",
            url: "/admin/update-filter-status",
            data: { filter_id: filter_id },
            success: function (response) {
                console.log("Respuesta recibida:", response); // Debug

                if (response.status !== undefined) {
                    let newStatus =
                        response.status == 1 ? "Active" : "Inactive";
                    let iconClass =
                        newStatus == "Active"
                            ? "fas fa-toggle-on"
                            : "fas fa-toggle-off";
                    let iconColor = newStatus == "Active" ? "#3f6ed3" : "grey";

                    $button.find("i").attr("class", iconClass);

                    $button.css("color", iconColor);
                } else {
                    console.error("Respuesta inesperada:", response);
                }
            },
            error: function (xhr) {
                console.error("Error en la petición:", xhr.responseText);
                alert(
                    "Error al actualizar el estado. Por favor recarga la página."
                );
            },
        });
    });

    // Función unificada para eliminar cualquier módulo
    $(document).on("click", ".Estimacio", function (e) {
        e.preventDefault();

        const button = $(this);
        const form = button.closest("form"); // Tomamos el formulario real
        const module = button.data("module"); // filter, filter-value, product, product-video, etc.
        const itemName = button.data("name") || ""; // Opcional, nombre del item para Swal

        if (!form.length) {
            console.error(
                "No se encontró formulario para eliminar el módulo:",
                module
            );
            return;
        }

        Swal.fire({
            title: "¿Estás seguro?",
            html: itemName
                ? `Vas a eliminar <b>${itemName}</b>`
                : "¡Esta acción no se puede revertir!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit(); // Enviar el DELETE usando el form de Blade
            }
        });
    });

    $(document).on("click", ".updateAttributeStatus", function () {
        var status = $(this).find("i").data("status");
        var attribute_id = $(this).data("attribute-id");

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"), // ¡Obligatorio!
            },
            type: "POST",
            url: "/admin/update-attribute-status",
            data: {
                status: status,
                attribute_id: attribute_id,
            },
            success: function (response) {
                if (response["status"] == 0) {
                    $("a[data-attribute-id='" + attribute_id + "']").html(
                        '<i class="fas fa-toggle-off" style="color: grey" data-status="Inactive"></i>'
                    );
                } else if (response["status"] == 1) {
                    $("a[data-attribute-id='" + attribute_id + "']").html(
                        '<i class="fas fa-toggle-on" style="color: #3f6ed3" data-status="Active"></i>'
                    );
                }
            },
            error: function (xhr) {
                alert(
                    "Error: " + xhr.responseJSON?.message ||
                        "No se pudo actualizar"
                );
            },
        });
    });
    // Delete Category
    $(document).on("click", "#deleteCategoryImage", function () {
        const category_id = $(this).data("category-id");

        Swal.fire({
            title: "¿Eliminar imagen de categoría?",
            text: "Esta acción no se puede deshacer.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                    type: "post",
                    url: "/admin/delete-category-image",
                    data: {
                        category_id: category_id,
                    },
                    success: function (resp) {
                        if (resp["status"] === true) {
                            Swal.fire({
                                icon: "success",
                                title: "Eliminado",
                                text: resp["message"],
                                timer: 2000,
                                showConfirmButton: false,
                            });
                            $("#categoryImageBlock").remove();
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: resp["message"],
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "No se pudo eliminar la imagen. Por favor recarga la página.",
                        });
                    },
                });
            }
        });
    });

    $(document).on("click", "#deleteSizeChartImage", function () {
        const category_id = $(this).data("category-id");

        Swal.fire({
            title: "¿Eliminar size chart?",
            text: "Esta acción no se puede deshacer.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                    type: "post",
                    url: "/admin/delete-sizechart-image",
                    data: {
                        category_id: category_id,
                    },
                    success: function (resp) {
                        if (resp["status"] === true) {
                            Swal.fire({
                                icon: "success",
                                title: "Eliminado",
                                text: resp["message"],
                                timer: 2000,
                                showConfirmButton: false,
                            });
                            $("#sizeChartImageBlock").remove();
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: resp["message"],
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "No se pudo eliminar el size chart. Por favor recarga la página.",
                        });
                    },
                });
            }
        });
    });

    $(document).on(
        "click",
        '.confirmDeleted[data-module="product-main-image"]',
        function (e) {
            e.preventDefault();
            const id = $(this).data("id");
            const deleteUrl = `/admin/delete-product-main-image/${id}`;
            const imageElement = $(this)
                .closest(".position-relative")
                .find("img");

            Swal.fire({
                title: "¿Estás seguro?",
                text: "¡Esta acción no se puede revertir!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, borrar",
            }).then((result) => {
                if (result.isConfirmed) {
                    // Mostrar loader
                    Swal.showLoading();

                    $.ajax({
                        url: deleteUrl,
                        type: "DELETE",
                        data: {
                            _token: $('meta[name="csrf-token"]').attr(
                                "content"
                            ),
                        },
                        success: function (response) {
                            if (response.success) {
                                // Eliminar visualmente la imagen sin recargar
                                imageElement
                                    .closest(".sortable-item")
                                    .fadeOut(300, function () {
                                        $(this).remove();
                                    });

                                Swal.fire(
                                    "Eliminado!",
                                    response.message,
                                    "success"
                                );
                            } else {
                                Swal.fire("Error!", response.message, "error");
                            }
                        },
                        error: function (xhr) {
                            let errorMsg =
                                "Ocurrió un error al eliminar la imagen.";
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            Swal.fire("Error!", errorMsg, "error");
                        },
                    });
                }
            });
        }
    );

    $(document).on("click", ".confirmDelete", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const deleteUrl = `/admin/delete-product-image/${id}`;

        Swal.fire({
            title: "¿Estás seguro?",
            text: "¡Esta acción no se puede revertir!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Sí, borrar",
        }).then((result) => {
            if (result.isConfirmed) {
                // Crear formulario temporal para enviar CSRF token
                const form = document.createElement("form");
                form.method = "GET";
                form.action = deleteUrl;
                form.innerHTML = `@csrf`; // Solo necesario si tu ruta verifica CSRF para GET

                document.body.appendChild(form);
                form.submit();
            }
        });
    });
    $(document).on(
        "click",
        '.confirmDelete[data-module="product_video"]',
        function () {
            var productId = $(this).data("id");

            Swal.fire({
                title: "¿Estás seguro?",
                text: "¡Esta acción no se puede deshacer!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "/admin/products/delete-video/" + productId,
                        type: "POST", // Usamos POST pero simulamos DELETE
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                                "content"
                            ),
                        },
                        data: {
                            _method: "DELETE", // Esto simula el método DELETE
                        },
                        success: function (response) {
                            if (response.success) {
                                Swal.fire(
                                    "¡Eliminado!",
                                    response.message,
                                    "success"
                                ).then(() => location.reload());
                            } else {
                                Swal.fire("Error", response.message, "error");
                            }
                        },
                        error: function (xhr) {
                            Swal.fire(
                                "Error",
                                xhr.responseJSON?.message ||
                                    "Error al procesar la solicitud",
                                "error"
                            );
                        },
                    });
                }
            });
        }
    );

    // Eliminar atributo de producto
    $(document).on(
        "click",
        '.confirmDelete[data-module="product-attribute"]',
        function (e) {
            e.preventDefault();
            const attributeId = $(this).data("id");

            Swal.fire({
                title: "¿Estás seguro?",
                text: "¡No podrás revertir esta acción!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "/admin/delete-product-attribute/" + attributeId,
                        type: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                                "content"
                            ),
                        },
                        data: {
                            _method: "DELETE",
                        },
                        success: function (response) {
                            Swal.fire(
                                "¡Eliminado!",
                                "El atributo ha sido eliminado correctamente.",
                                "success"
                            ).then(() => {
                                location.reload(); // Recargar para ver los cambios
                            });
                        },
                        error: function (xhr) {
                            Swal.fire(
                                "Error",
                                "Ocurrió un error al eliminar el atributo: " +
                                    xhr.responseJSON?.message,
                                "error"
                            );
                        },
                    });
                }
            });
        }
    );

    $(document).on("click", ".updateBrandStatus", function () {
        let $button = $(this);
        let $icon = $button.find("i");
        let currentStatus = parseInt($icon.attr("data-status")); // Asegurarse que es número
        let brand_id = $button.data("brand-id");

        console.log("Enviando:", { status: currentStatus, brand_id: brand_id });

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "post",
            url: "/admin/update-brand-status",
            data: {
                status: currentStatus,
                brand_id: brand_id,
            },
            success: function (response) {
                console.log("Respuesta recibida:", response);

                if (response.status !== undefined) {
                    // Actualizar TODOS los atributos necesarios
                    $icon
                        .attr("data-status", response.status)
                        .removeClass("fa-toggle-on fa-toggle-off")
                        .addClass(
                            response.status == 1
                                ? "fa-toggle-on"
                                : "fa-toggle-off"
                        );

                    $button.css(
                        "color",
                        response.status == 1 ? "#3f6ed3" : "grey"
                    );

                    // Debug adicional
                    console.log(
                        "Estado actualizado visualmente. Nuevo data-status:",
                        $icon.attr("data-status")
                    );
                } else {
                    console.error("Respuesta inesperada:", response);
                }
            },
            error: function (xhr) {
                console.error("Error en la petición:", xhr.responseText);
                alert(
                    "Error al actualizar el estado. Por favor recarga la página."
                );
            },
        });
    });

    $(document).on("click", ".delete-brand-btn", function (e) {
        e.preventDefault();
        const button = $(this);
        const form = button.closest("form");
        const brandId = button.data("brand-id");
        const brandName = button.data("brand-name");
        const row = button.closest("tr"); // Obtener la fila completa

        Swal.fire({
            title: "¿Estás seguro?",
            html: `Vas a eliminar la marca <b>${brandName}</b> (ID: ${brandId})`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Eliminando...",
                    html: "Por favor espera",
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();

                        $.ajax({
                            url: form.attr("action"),
                            type: "POST",
                            data: {
                                _method: "DELETE",
                                _token: $('meta[name="csrf-token"]').attr(
                                    "content"
                                ),
                            },
                            success: function (response) {
                                Swal.fire(
                                    "¡Eliminado!",
                                    `La marca ${brandName} ha sido eliminada correctamente.`,
                                    "success"
                                ).then(() => {
                                    // Eliminar solo la fila específica con animación
                                    row.fadeOut(400, function () {
                                        $(this).remove();
                                    });
                                });
                            },
                            error: function (xhr) {
                                Swal.fire(
                                    "Error",
                                    xhr.responseJSON?.message ||
                                        "Error al eliminar la marca",
                                    "error"
                                );
                            },
                        });
                    },
                });
            }
        });
    });
    document.querySelectorAll(".btn-delete-filter").forEach((button) => {
        button.addEventListener("click", function () {
            const form = this.closest("form");

            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción eliminará el filtro permanentemente.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    function autoDismissAlerts() {
        $(".alert").each(function () {
            var $alert = $(this);
            // Solo configurar el timeout si no lo tiene ya
            if (!$alert.data("timeout-set")) {
                $alert.data("timeout-set", true);
                setTimeout(function () {
                    $alert.fadeOut("slow", function () {
                        $(this).remove();
                    });
                }, 3000);
            }
        });
    }

    // Ejecutar al cargar la página
    autoDismissAlerts();

    // Función para auto-ocultar alertas
});
document.addEventListener("DOMContentLoaded", function () {
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    document.querySelectorAll(".deleteProductBtn").forEach((button) => {
        button.addEventListener("click", function () {
            const productId = this.dataset.id;
            const deleteUrl = `/admin/products/${productId}`;

            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement("form");
                    form.method = "POST";
                    form.action = deleteUrl;

                    const methodInput = document.createElement("input");
                    methodInput.type = "hidden";
                    methodInput.name = "_method";
                    methodInput.value = "DELETE";

                    const tokenInput = document.createElement("input");
                    tokenInput.type = "hidden";
                    tokenInput.name = "_token";
                    tokenInput.value = csrfToken;

                    form.appendChild(methodInput);
                    form.appendChild(tokenInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
});
$(function () {
    console.log("✅ JavaScript cargado correctamente");

    // Verificar si jQuery está cargado
    console.log("jQuery version:", $().jquery);

    // Verificar si Select2 está disponible
    console.log("Select2 disponible:", $.fn.select2 ? "SÍ" : "NO");

    // Verificar si los elementos existen
    console.log("categoriesSelect encontrado:", $("#categoriesSelect").length);
    console.log("brandsSelect encontrado:", $("#brandsSelect").length);
    console.log("usersSelect encontrado:", $("#usersSelect").length);

    // Inicializa Select2 si está disponible
    if ($.fn.select2) {
        console.log("🔄 Inicializando Select2...");

        $("#categoriesSelect").select2({
            width: "100%",
            placeholder: "Select categories",
            allowClear: true,
        });
        console.log("✅ categoriesSelect inicializado");

        $("#brandsSelect").select2({
            width: "100%",
            placeholder: "Select brands",
            allowClear: true,
        });
        console.log("✅ brandsSelect inicializado");

        $("#usersSelect").select2({
            width: "100%",
            placeholder: "Select users",
            allowClear: true,
        });
        console.log("✅ usersSelect inicializado");

        $(".select2-tags").select2({
            width: "100%",
            tags: true,
            tokenSeparators: [",", " "],
            placeholder: "Select users or enter emails",
        });
        console.log("✅ select2-tags inicializado");

        // Verificar valores actuales
        console.log("Valor categoriesSelect:", $("#categoriesSelect").val());
        console.log("Valor brandsSelect:", $("#brandsSelect").val());
        console.log("Valor usersSelect:", $("#usersSelect").val());

        // FORZAR limpieza de selecciones si es un NUEVO cupón
    }

    // Generador de código de cupón
    function generateCouponCode(length = 8) {
        var chars =
            "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
        var result = "";
        for (var i = 0; i < length; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return result;
    }

    // Toggle coupon input / regen button depending on option - CORREGIDO
    function updateCouponFieldVisibility() {
        var option = $('input[name="coupon_option"]:checked').val();
        if (option === "Automatic") {
            $("#regenCoupon").show(); // Mostrar el botón
            if (!$("#coupon_code").val()) {
                $("#coupon_code").val(generateCouponCode());
            }
        } else {
            $("#regenCoupon").hide(); // Ocultar el botón
            // Opcional: limpiar el campo cuando es manual
            // $("#coupon_code").val('');
        }
    }

    // Ejecución inicial
    updateCouponFieldVisibility();

    // Cuando cambia el radio
    $(document).on("change", 'input[name="coupon_option"]', function () {
        updateCouponFieldVisibility();
    });

    // Regenerar al hacer clic
    $(document).on("click", "#regenCoupon", function (e) {
        e.preventDefault();
        $("#coupon_code").val(generateCouponCode()).focus();
    });

    // Select All / Deselect All
    $(document).on("click", ".select-all", function (e) {
        e.preventDefault();
        var target = $(this).data("target");
        var $sel = $(target);
        if ($sel.length) {
            $sel.find("option").prop("selected", true);
            $sel.trigger("change");
        }
    });

    $(document).on("click", ".deselect-all", function (e) {
        e.preventDefault();
        var target = $(this).data("target");
        var $sel = $(target);
        if ($sel.length) {
            $sel.val("").trigger("change");
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".bastaDelete").forEach((button) => {
        button.addEventListener("click", function (e) {
            e.preventDefault();

            const currencyId = this.dataset.id;
            const module = this.dataset.module;
            const token = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");

            if (!currencyId || !module) return;

            Swal.fire({
                title: `¿Eliminar ${module}?`,
                text: "Esta acción no se puede deshacer.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/admin/currencies/${currencyId}`, {
                        method: "DELETE",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": token,
                            Accept: "application/json",
                        },
                    })
                        .then((response) => response.json())
                        .then((data) => {
                            if (data.status === true) {
                                Swal.fire({
                                    icon: "success",
                                    title: "¡Eliminado!",
                                    text: data.message,
                                    timer: 2000,
                                    showConfirmButton: false,
                                }).then(() => location.reload());
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text:
                                        data.message ||
                                        "No se pudo eliminar la moneda.",
                                });
                            }
                        })
                        .catch((error) => {
                            console.error("Delete error:", error);
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "Algo salió mal al intentar eliminar.",
                            });
                        });
                }
            });
        });
    });
});

// Eliminar Users
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".contandoBien").forEach((button) => {
        button.addEventListener("click", function (e) {
            e.preventDefault();

            const userId = this.dataset.id;
            const token = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");

            if (!userId) return;

            Swal.fire({
                title: "¿Eliminar usuario?",
                text: "Esta acción no se puede deshacer.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/admin/users/${userId}`, {
                        method: "DELETE",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": token,
                            Accept: "application/json",
                        },
                    })
                        .then((response) => response.json())
                        .then((data) => {
                            if (data.status === true) {
                                Swal.fire({
                                    icon: "success",
                                    title: "¡Eliminado!",
                                    text: data.message,
                                    timer: 2000,
                                    showConfirmButton: false,
                                }).then(() => location.reload());
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text:
                                        data.message ||
                                        "No se pudo eliminar el usuario.",
                                });
                            }
                        })
                        .catch((error) => {
                            console.error("Delete error:", error);
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "Algo salió mal al intentar eliminar el usuario.",
                            });
                        });
                }
            });
        });
    });
});

// Delete Reviews
// Versión jQuery (opcional)
$(document).ready(function () {
    $(document).on("click", ".update-review-status", function () {
        var reviewId = $(this).data("id");
        var icon = $(this).find("i");
        var currentStatus = icon.data("status");
        var newStatus = currentStatus === "Active" ? "Inactive" : "Active";

        // Mostrar loader
        var originalClass = icon.attr("class");
        icon.removeClass().addClass("fa fa-spinner fa-spin");

        // URL CORREGIDA - usa una ruta fija
        $.ajax({
            url: "/admin/update-review-status", // URL directa
            type: "POST",
            data: {
                review_id: reviewId,
                status: newStatus,
                _token: $('meta[name="csrf-token"]').attr("content"), // Mejor forma de obtener el token
            },
            success: function (response) {
                if (response.success) {
                    // Actualizar icono
                    var newClass =
                        newStatus === "Active"
                            ? "fa fa-toggle-on"
                            : "fa fa-toggle-off";
                    var newColor = newStatus === "Active" ? "#3f6ed3" : "grey";

                    icon.removeClass()
                        .addClass(newClass)
                        .css("color", newColor)
                        .data("status", newStatus);

                    // Mostrar notificación
                    iziToast.success({
                        title: "Éxito",
                        message: "Estado actualizado correctamente",
                        position: "topRight",
                        timeout: 3000,
                    });
                } else {
                    throw new Error(response.message);
                }
            },
            error: function (xhr, status, error) {
                console.error("Error:", error);
                // Revertir cambios
                icon.removeClass().addClass(originalClass);

                iziToast.error({
                    title: "Error",
                    message:
                        "Error al actualizar el estado: " +
                        (xhr.responseJSON?.message || "Error del servidor"),
                    position: "topRight",
                    timeout: 3000,
                });
            },
        });
    });
});

// Delete reviews

document.addEventListener("DOMContentLoaded", function () {
    // Event delegation para eliminar reseñas con la clase opcionesBar
    document.addEventListener("click", function (e) {
        if (
            e.target.closest(".opcionesBar") ||
            e.target.classList.contains("fa-trash")
        ) {
            e.preventDefault();

            const button =
                e.target.closest(".opcionesBar") || e.target.closest("button");
            const form = button.closest("form");
            const reviewId = button.getAttribute("data-id");
            const deleteUrl = form.getAttribute("action");

            Swal.fire({
                title: "¿Estás seguro?",
                text: "¡No podrás revertir esta acción!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteReview(deleteUrl, reviewId, form);
                }
            });
        }
    });

    // Función para eliminar reseña
    function deleteReview(url, reviewId, formElement) {
        const button = formElement.querySelector(".opcionesPar");
        const originalHTML = button.innerHTML;
        const token = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content");

        // Mostrar loader
        button.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
        button.disabled = true;

        fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": token,
                Accept: "application/json",
            },
            body: JSON.stringify({
                _method: "DELETE",
            }),
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    Swal.fire({
                        title: "¡Eliminado!",
                        text: "La reseña ha sido eliminada correctamente.",
                        icon: "success",
                        confirmButtonColor: "#3085d6",
                    });

                    const row = formElement.closest("tr");
                    row.style.transition = "all 0.3s ease";
                    row.style.opacity = "0";
                    row.style.transform = "translateX(-100px)";

                    setTimeout(() => {
                        row.remove();

                        const tbody = document.querySelector("#reviews tbody");
                        if (tbody && tbody.children.length === 0) {
                            tbody.innerHTML =
                                '<tr><td colspan="6" class="text-center">No hay reseñas disponibles</td></tr>';
                        }
                    }, 300);
                } else {
                    throw new Error(
                        data.message || "Error al eliminar la reseña"
                    );
                }
            })
            .catch((error) => {
                console.error("Error:", error);
                button.innerHTML = originalHTML;
                button.disabled = false;

                Swal.fire({
                    title: "Error",
                    text: "Hubo un problema al eliminar la reseña.",
                    icon: "error",
                    confirmButtonColor: "#d33",
                });
            });
    }
});
