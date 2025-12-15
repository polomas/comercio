{{-- JQuery PRIMERO --}}
<script src="{{ url('admin/js/jquery-3.7.1.min.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- Select2 DESPUÉS de jQuery --}}
{{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

{{-- jQuery UI --}}
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
    integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
<!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
</script>
<!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
    integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
</script>
<!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
<script src="{{ asset('admin/js/adminlte.js') }}"></script>
<!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
<script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
    const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
    };
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: {
                    theme: Default.scrollbarTheme,
                    autoHide: Default.scrollbarAutoHide,
                    clickScroll: Default.scrollbarClickScroll,
                },
            });
        }
    });
</script>
<!--end::OverlayScrollbars Configure-->
<!-- OPTIONAL SCRIPTS -->
<!-- sortablejs -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
    integrity="sha256-ipiJrswvAR4VAx/th+6zWsdeYmVae0iJuiR+6OqHJHQ=" crossorigin="anonymous"></script>
<!-- sortablejs -->
<script>
    const connectedSortables = document.querySelectorAll('.connectedSortable');
    connectedSortables.forEach((connectedSortable) => {
        let sortable = new Sortable(connectedSortable, {
            group: 'shared',
            handle: '.card-header',
        });
    });

    const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
    cardHeaders.forEach((cardHeader) => {
        cardHeader.style.cursor = 'move';
    });
</script>
<!-- apexcharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
    integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>
<!-- ChartJS -->
<script>
    // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
    // IT'S ALL JUST JUNK FOR DEMO
    // ++++++++++++++++++++++++++++++++++++++++++

    const sales_chart_options = {
        series: [{
                name: 'Digital Goods',
                data: [28, 48, 40, 19, 86, 27, 90],
            },
            {
                name: 'Electronics',
                data: [65, 59, 80, 81, 56, 55, 40],
            },
        ],
        chart: {
            height: 300,
            type: 'area',
            toolbar: {
                show: false,
            },
        },
        legend: {
            show: false,
        },
        colors: ['#0d6efd', '#20c997'],
        dataLabels: {
            enabled: false,
        },
        stroke: {
            curve: 'smooth',
        },
        xaxis: {
            type: 'datetime',
            categories: [
                '2023-01-01',
                '2023-02-01',
                '2023-03-01',
                '2023-04-01',
                '2023-05-01',
                '2023-06-01',
                '2023-07-01',
            ],
        },
        tooltip: {
            x: {
                format: 'MMMM yyyy',
            },
        },
    };

    const sales_chart = new ApexCharts(
        document.querySelector('#revenue-chart'),
        sales_chart_options,
    );
    sales_chart.render();
</script>
<!-- jsvectormap -->
<script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
    integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
    integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY=" crossorigin="anonymous"></script>
<!-- jsvectormap -->
<script>
    const visitorsData = {
        US: 398, // USA
        SA: 400, // Saudi Arabia
        CA: 1000, // Canada
        DE: 500, // Germany
        FR: 760, // France
        CN: 300, // China
        AU: 700, // Australia
        BR: 600, // Brazil
        IN: 800, // India
        GB: 320, // Great Britain
        RU: 3000, // Russia
    };

    // World map by jsVectorMap
    const map = new jsVectorMap({
        selector: '#world-map',
        map: 'world',
    });

    // Sparkline charts
    const option_sparkline1 = {
        series: [{
            data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021],
        }, ],
        chart: {
            type: 'area',
            height: 50,
            sparkline: {
                enabled: true,
            },
        },
        stroke: {
            curve: 'straight',
        },
        fill: {
            opacity: 0.3,
        },
        yaxis: {
            min: 0,
        },
        colors: ['#DCE6EC'],
    };

    const sparkline1 = new ApexCharts(document.querySelector('#sparkline-1'), option_sparkline1);
    sparkline1.render();

    const option_sparkline2 = {
        series: [{
            data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921],
        }, ],
        chart: {
            type: 'area',
            height: 50,
            sparkline: {
                enabled: true,
            },
        },
        stroke: {
            curve: 'straight',
        },
        fill: {
            opacity: 0.3,
        },
        yaxis: {
            min: 0,
        },
        colors: ['#DCE6EC'],
    };

    const sparkline2 = new ApexCharts(document.querySelector('#sparkline-2'), option_sparkline2);
    sparkline2.render();

    const option_sparkline3 = {
        series: [{
            data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21],
        }, ],
        chart: {
            type: 'area',
            height: 50,
            sparkline: {
                enabled: true,
            },
        },
        stroke: {
            curve: 'straight',
        },
        fill: {
            opacity: 0.3,
        },
        yaxis: {
            min: 0,
        },
        colors: ['#DCE6EC'],
    };

    const sparkline3 = new ApexCharts(document.querySelector('#sparkline-3'), option_sparkline3);
    sparkline3.render();
</script>
{{-- JQuery CDN --}}
{{-- Custom scrpits --}}
{{-- <script src="{{ url('admin/js/jquery-3.7.1.min.js') }}"></script> --}}
{{-- Select2 CDN --}}

{{-- <script src="{{ url('admin/js/jquery-3.7.1.min.js') }}"></script> --}}
{{-- <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script> --}}
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
<script src="{{ url('admin/js/custom.js') }}"></script>

<!-- DataTables CORE (cargar antes de las extensiones) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- ColReorder (depende de DataTables) -->
<link rel="stylesheet" href="https://cdn.datatables.net/colreorder/1.7.0/css/colReorder.dataTables.min.css">
<script src="https://cdn.datatables.net/colreorder/1.7.0/js/dataTables.colReorder.min.js"></script>

<!-- Buttons (depende de DataTables) -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
{{-- JQuery CDN --}}
{{-- Custom scripts --}}
<script>
    $(document).ready(function() {
        // Tabla simple para subadmins
        $("#subadmins").DataTable();
        $("#brands").DataTable();
        // $("#filters").DataTable();
        // $("#banners").DataTable();

        // Configuración para tablas con preferencias de columnas
        const tablesConfig = [{
                id: 'categories',
                savedOrder: {!! json_encode($categoriesSavedOrder ?? []) !!},
                hiddenCols: {!! json_encode($categoriesHiddenCols ?? []) !!},
                tableName: "categories"
            },
            {
                id: 'products',
                savedOrder: {!! json_encode($productsSavedOrder ?? []) !!},
                hiddenCols: {!! json_encode($productsHiddenCols ?? []) !!},
                tableName: "products"
            },
            {
                id: 'filters',
                savedOrder: {!! json_encode($filtersSavedOrder ?? []) !!},
                hiddenCols: {!! json_encode($filtersHiddenCols ?? []) !!},
                tableName: "filters"

            },
            {
                id: 'filter_values',
                savedOrder: {!! json_encode($filtersValuesSavedOrder ?? []) !!},
                hiddenCols: {!! json_encode($filtersValuesHiddenCols ?? []) !!},
                tableName: "filter_values"
            },
            {
                id: 'coupons',
                savedOrder: {!! json_encode($couponsSavedOrder ?? []) !!},
                hiddenCols: {!! json_encode($couponsHiddenCols ?? []) !!},
                tableName: "coupons"
            },
            {
                id: 'users',
                savedOrder: {!! json_encode($usersSaveOrder ?? []) !!},
                hiddenCols: {!! json_encode($usersHiddenCols ?? []) !!},
                tableName: "users"
            },
            {
                id: 'currencies',
                savedOrder: {!! json_encode($currenciesSavedOrder ?? []) !!},
                hiddenCols: {!! json_encode($currenciesHiddenCols ?? []) !!},
                tableName: "currencies"
            },
            {
                id: 'reviews',
                savedOrder: {!! json_encode($reviewsSavedOrder ?? []) !!},
                hiddenCols: {!! json_encode($reviewsHiddenCols ?? []) !!},
                tableName: "reviews"
            },
            {
                id: 'wallet_credits',
                savedOrder: {!! json_encode($walletCreditsSavedOrder ?? []) !!},
                hiddenCols: {!! json_encode($walletCreditsHiddenCols ?? []) !!},
                tableName: "wallet_credits"
            },
            {
                id: 'orders',
                savedOrder: {!! json_encode($ordersSavedOrder ?? []) !!},
                hiddenCols: {!! json_encode($ordersHiddenCols ?? []) !!},
                tableName: "orders"
            }
        ];

        // Inicialización de cada tabla
        // Inicialización de cada tabla
        tablesConfig.forEach(config => {
            const tableElement = $("#" + config.id);

            if (tableElement.length > 0) {
                // 1. Validar y procesar columnas ocultas
                const hiddenColumns = Array.isArray(config.hiddenCols) ?
                    config.hiddenCols.map(index => parseInt(index)).filter(index => !isNaN(index)) : [];

                // 2. Configuración BASE para todas las tablas
                let dtConfig = {
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'colvis',
                        className: 'btn-glass-colvis',
                        collectionTitle: 'Mostrar/Ocultar columnas',
                        collectionLayout: 'fixed columns',
                        text: 'Column visibility'
                    }],
                    order: [
                        [0, "desc"]
                    ],
                    colReorder: {
                        order: Array.isArray(config.savedOrder) ? config.savedOrder : []
                    },
                    columnDefs: hiddenColumns.map(index => ({
                        targets: index,
                        visible: false
                    })),
                    stateSave: true,
                    // Importante: DataTables a menudo calcula un ancho dinámico, déjalo activo.
                    autoWidth: true
                };

                // 3. SOBRESCRIBIR la configuración SOLO para la tabla 'users'
                // ESTO es lo que anula la generación de contenedores de scroll internos
                if (config.id === 'users') {
                    dtConfig.scrollY = ''; // Cadena vacía o false para deshabilitar el scroll vertical
                    dtConfig.scrollX = false;
                    dtConfig.scrollCollapse = false;
                    dtConfig.scroller = false;
                }

                // 4. Inicializar DataTables con la configuración consolidada
                let dataTable = tableElement.DataTable(dtConfig);

                // 5. Los manejadores de eventos se mantienen igual, usando la variable 'dataTable' recién inicializada

                // Manejar evento de reordenamiento de columnas
                dataTable.on('column-reorder', function() {
                    const order = dataTable.colReorder.order();
                    const hiddenCols = getHiddenColumnIndexes(dataTable);
                    savePreferences(config.tableName, order, hiddenCols);
                });

                // Manejar evento de visibilidad de columnas
                dataTable.on('column-visibility', function() {
                    const order = dataTable.colReorder.order();
                    const hiddenCols = getHiddenColumnIndexes(dataTable);
                    savePreferences(config.tableName, order, hiddenCols);
                });
            }
        });

        /**
         * Obtiene los índices de las columnas ocultas
         */
        function getHiddenColumnIndexes(dataTable) {
            let hidden = [];
            dataTable.columns().every(function(index) {
                if (!this.visible()) hidden.push(index);
            });
            return hidden;
        }

        /**
         * Guarda las preferencias de columnas en el servidor
         */
        function savePreferences(tableName, columnOrder, hiddenCols) {
            $.ajax({
                url: "{{ url('admin/save-column-visibility') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    table_key: tableName,
                    column_order: JSON.stringify(columnOrder),
                    hidden_cols: JSON.stringify(hiddenCols)
                },
                success: function(response) {
                    console.log("Preferencias guardadas para " + tableName + ":", response);
                },
                error: function(xhr) {
                    console.error("Error al guardar preferencias:", xhr.responseText);
                }
            });
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
<!-- iziToast CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
<!-- iziToast JS -->
<script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>

<style>
    /* Alinea el cuadro de búsqueda de DataTables a la derecha */
    div.dataTables_filter {
        text-align: right !important;
    }
</style>

<script>
    Dropzone.autoDiscover = false;

    let mainImageDropzone = new Dropzone("#mainImageDropzone", {
        url: "{{ route('product.upload.image') }}",
        maxFiles: 1,
        acceptedFiles: "image/*",
        maxFilesize: 3, // 500 KB
        addRemoveLinks: true,
        dictDefaultMessage: "Arrastra y suelta la imagen principal aquí o haz clic para seleccionar",
        dictRemoveFile: "Eliminar imagen",
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        init: function() {
            // Manejar éxito en la subida
            this.on("success", function(file, response) {
                if (response.fileName) {
                    document.getElementById('main_image_hidden').value = response.fileName;
                    file.uploadedFileName = response.fileName;

                    // Actualizar miniatura con la ruta correcta
                    this.emit("thumbnail", file, "{{ asset('front/images/products/') }}/" + response
                        .fileName);
                }
            });

            // Manejar eliminación de archivo
            this.on("removedfile", function(file) {
                if (file.uploadedFileName) {
                    // Mostrar loader o indicador de procesamiento
                    const removeButton = file.previewElement.querySelector(".dz-remove");
                    if (removeButton) {
                        removeButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
                    }

                    // Eliminar del servidor
                    $.ajax({
                        url: "{{ route('admin.products.delete-image') }}",
                        type: 'POST',
                        data: {
                            image: file
                                .uploadedFileName // Nombre exacto que espera tu controlador
                        },
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status !== 'deleted') {
                                showDropzoneError(
                                    'La imagen no se pudo eliminar del servidor');
                                // Opcional: volver a mostrar el archivo si falla
                                mainImageDropzone.addFile(file);
                            }
                        },
                        error: function(xhr) {
                            console.error('Error:', xhr.responseText);
                            showDropzoneError('Error de conexión con el servidor');
                            mainImageDropzone.addFile(file);
                        },
                        complete: function() {
                            // Restaurar botón de eliminar
                            if (removeButton) {
                                removeButton.innerHTML =
                                    '<i class="fa fa-trash"></i> Eliminar';
                            }
                        }
                    });
                }

                // Limpiar campo hidden siempre
                document.getElementById('main_image_hidden').value = '';
            });

            // Precargar imagen existente (para edición)
            const existingImage = document.getElementById('main_image_hidden').value;
            if (existingImage) {
                const mockFile = {
                    name: existingImage,
                    size: 2000,
                    type: 'image/jpeg',
                    uploadedFileName: existingImage,
                    status: Dropzone.ADDED
                };

                this.emit("addedfile", mockFile);
                this.emit("thumbnail", mockFile, "{{ asset('front/images/products/') }}/" + existingImage);
                this.emit("complete", mockFile);
            }

            // Manejar cuando se excede el límite de archivos
            this.on("maxfilesexceeded", function(file) {
                this.removeAllFiles();
                this.addFile(file);
            });
        },
        error: function(file, message) {
            if (!file.alreadyRejected) {
                showDropzoneError(typeof message === 'string' ? message : message.message);
                file.alreadyRejected = true;
            }
            this.removeFile(file);
        }
    });

    // Función para mostrar errores
    function showDropzoneError(message) {
        const errorContainer = document.getElementById('mainImageDropzoneError');
        if (errorContainer) {
            errorContainer.textContent = message;
            errorContainer.style.display = 'block';
            setTimeout(() => {
                errorContainer.style.display = 'none';
            }, 5000);
        }
    }
    //     error: function(file, response) {
    //   let message = response;
    //   // Si response es un objeto, intenta obtener el mensaje
    //   if (typeof response === "object" && response.message) {
    //     message = response.message;
    //   }
    //   alert(message);
    //   this.removeFile(file);
    // },
    //     init: function () {
    //       this.on("maxfilesexceeded", function(file) {
    //         this.removeFile(file);
    //         this.addFile(file);
    //       });
    //     }

    // Product images dropzone
    let productImagesDropzone = new Dropzone('#productImagesDropzone', {
        url: "{{ route('product.upload.images') }}",
        maxFiles: 10,
        acceptedFiles: "image/*",
        parallelUploads: 10,
        uploadMultiple: false,
        maxFilesize: 3,
        addRemoveLinks: true,
        dictDefaultMessage: "Arrastra y suelta archivos aquí o haz clic para seleccionar",
        dictRemoveFile: "Eliminar imagen",
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        init: function() {
            // Manejar éxito en la subida
            this.on("success", function(file, response) {
                if (response.fileName) {
                    let hiddenInput = document.getElementById("product_images_hidden");
                    let currentVal = hiddenInput.value;

                    if (currentVal === '') {
                        hiddenInput.value = response.fileName;
                    } else {
                        hiddenInput.value = currentVal + ',' + response.fileName;
                    }

                    file.uploadedFileName = response.fileName;
                    file.serverId = response.id || null;

                    // Actualizar miniatura
                    this.emit("thumbnail", file, "{{ asset('front/images/products/') }}/" +
                        response.fileName);
                }
            });

            // Manejar eliminación de archivo
            this.on("removedfile", function(file) {
                if (file.uploadedFileName) {
                    // Mostrar loader
                    const removeButton = file.previewElement.querySelector(".dz-remove");
                    if (removeButton) {
                        removeButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
                    }

                    // Actualizar campo hidden
                    let hiddenInput = document.getElementById('product_images_hidden');
                    let currentVal = hiddenInput.value;
                    let files = currentVal.split(',');
                    files = files.filter(name => name !== file.uploadedFileName);
                    hiddenInput.value = files.join(',');

                    // Eliminar del servidor (usando la ruta específica para imágenes alternas)
                    $.ajax({
                        url: "{{ route('product.delete.temp.altimage') }}", // Ruta específica para imágenes alternas
                        type: 'POST',
                        data: {
                            image: file
                                .uploadedFileName // Nombre del parámetro que espera tu controlador
                        },
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status !== 'deleted') {
                                showDropzoneError(
                                    'No se pudo eliminar la imagen del servidor');
                                productImagesDropzone.addFile(
                                    file); // Revertir eliminación
                            }
                        },
                        error: function(xhr) {
                            console.error('Error:', xhr.responseText);
                            showDropzoneError('Error de conexión con el servidor');
                            productImagesDropzone.addFile(file); // Revertir eliminación
                        },
                        complete: function() {
                            if (removeButton) {
                                removeButton.innerHTML =
                                    '<i class="fa fa-trash"></i> Eliminar';
                            }
                        }
                    });
                }
            });

            // Precargar imágenes existentes (para edición)
            const existingImages = document.getElementById('product_images_hidden').value;
            if (existingImages) {
                existingImages.split(',').forEach(imageName => {
                    if (imageName.trim()) {
                        const mockFile = {
                            name: imageName,
                            size: 2000,
                            type: 'image/jpeg',
                            uploadedFileName: imageName,
                            status: Dropzone.ADDED
                        };

                        this.emit("addedfile", mockFile);
                        this.emit("thumbnail", mockFile, "{{ asset('front/images/products/') }}/" +
                            imageName);
                        this.emit("complete", mockFile);
                    }
                });
            }

            // Manejar cuando se excede el límite de archivos
            this.on("maxfilesexceeded", function(file) {
                this.removeAllFiles();
                this.addFile(file);
            });
        },
        error: function(file, message) {
            if (!file.alreadyRejected) {
                const errorContainer = document.getElementById('productImagesDropzoneError');
                if (errorContainer) {
                    errorContainer.textContent = typeof message === 'string' ? message : message.message;
                    errorContainer.style.display = 'block';
                    setTimeout(() => {
                        errorContainer.style.display = 'none';
                    }, 5000);
                }
                file.alreadyRejected = true;
            }
            this.removeFile(file);
        }
    });

    // Función para mostrar errores (puede ser compartida)
    function showDropzoneError(message) {
        const errorContainer = document.getElementById('productImagesDropzoneError') ||
            document.getElementById('mainImageDropzoneError');
        if (errorContainer) {
            errorContainer.textContent = message;
            errorContainer.style.display = 'block';
            setTimeout(() => {
                errorContainer.style.display = 'none';
            }, 5000);
        }
    }
    // Product video dropzone
    let productVideoDropzone = new Dropzone("#productVideoDropzone", {
        url: "{{ route('product.upload.video') }}",
        maxFiles: 1,
        acceptedFiles: "video/*",
        maxFilesize: 2,
        addRemoveLinks: true,
        dictDefaultMessage: "Arrastra y suelta archivos aquí o haz clic para seleccionar",
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(file, response) {
            document.getElementById('product_video_hidden').value = response.fileName;
            file.uploadedFileName = response.fileName; // Guardar nombre para eliminación
        },
        error: function(file, response) {
            let message = response;
            if (typeof response === "object") {
                if (response.message) {
                    message = response.message;
                } else if (response.error) {
                    message = response.error;
                } else if (response.errors) {
                    message = Object.values(response.errors).join('\n');
                } else {
                    message = JSON.stringify(response);
                }
            }
            alert(message);
            this.removeFile(file);
        },
        init: function() {
            // Precargar video existente si hay uno
            const existingVideo = document.getElementById('product_video_hidden').value;
            if (existingVideo) {
                const mockFile = {
                    name: existingVideo,
                    size: 2000000, // Tamaño aproximado
                    type: 'video/*',
                    uploadedFileName: existingVideo,
                    status: Dropzone.ADDED
                };

                this.emit("addedfile", mockFile);
                this.emit("complete", mockFile);
                this.files.push(mockFile);
            }

            // Manejar cuando se excede el límite de archivos
            this.on("maxfilesexceeded", function(file) {
                this.removeAllFiles();
                this.addFile(file);
            });

            // Manejar eliminación de archivo (nuevo código)
            this.on("removedfile", function(file) {
                if (file.uploadedFileName) {
                    // Eliminar del servidor
                    $.ajax({
                        url: "{{ route('product.delete.temp.video') }}",
                        type: 'POST',
                        data: {
                            filename: file.uploadedFileName
                        },
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status !== 'deleted') {
                                console.error('Error al eliminar:', response.message);
                            }
                        },
                        error: function(xhr) {
                            console.error('Error:', xhr.responseText);
                        }
                    });
                }

                // Limpiar campo hidden
                document.getElementById('product_video_hidden').value = '';
            });
        }
    });
    // Product Image sortable
    $("#sortable-images").sortable({
        helper: 'clone',
        placeholder: "sortable-placeholder",
        forcePlaceholderSize: true,
        scroll: true,
        axis: 'x',
        update: function(event, ui) {
            // ✅ Declara la variable ANTES de usarla
            var sortedIds = []; // o `let sortedIds = [];`

            $("#sortable-images .sortable-item").each(function(index) {
                sortedIds.push({
                    id: $(this).data('id'),
                    sort: index
                });
            });

            $.ajax({
                url: "{{ route('admin.products.update-image-sorting') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    sorted_images: sortedIds // ✅ Ahora sí está definida
                },
                success: function(response) {
                    console.log("¡Orden guardado!");
                },
                error: function(xhr) {
                    console.error("Error al guardar el orden");
                }
            });
        }
    })
</script>

<script>
    // Solo necesario si tienes problemas con los eventos de Bootstrap
    $(document).ready(function() {
        // Usamos el evento de Bootstrap para mayor precisión
        $('.dropdown').on('show.bs.dropdown hide.bs.dropdown', function(e) {
            var $toggle = $(e.relatedTarget).closest('.dropdown-toggle');
            var $arrow = $toggle.find('.dropdown-arrow');

            // Alternar rotación basada en el evento
            if (e.type === 'show.bs.dropdown') {
                $arrow.css('transform', 'rotate(90deg)');
            } else {
                $arrow.css('transform', 'rotate(0deg)');
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Solución definitiva para submenús
        $('.dropdown-submenu a.dropdown-toggle').off('click').on('click', function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();

            // Cerrar otros submenús primero
            $('.dropdown-submenu .dropdown-menu').hide();

            // Mostrar ESTE submenú con timeout mínimo
            setTimeout(() => {
                $(this).next('.dropdown-menu')
                    .show()
                    .css('display', 'block');
            }, 50);
        });

        // Cerrar al hacer click fuera
        $(document).on('click', function() {
            $('.dropdown-submenu .dropdown-menu').hide();
        });

        // Evitar cierre cuando se clickea dentro del menú
        $('.dropdown-menu').on('click', function(e) {
            e.stopPropagation();
        });
    });
</script>
<script>
    window.appConfig = window.appConfig || {};
    window.appConfig.currencySwitchUrl = "{ route('currency.switch')}";
</script>
