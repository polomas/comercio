@extends('admin.layout.layout')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --success: #06d6a0;
            --danger: #ef476f;
            --warning: #ffd166;
            --dark: #212529;
            --light: #f8f9fa;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --border-radius: 12px;
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        .modern-background {
            background: transparent;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .app-content-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius);
            padding: 25px 30px;
            box-shadow: var(--box-shadow);
            border: 1px solid rgba(255, 255, 255, 0.15);
            margin-bottom: 30px;
        }

        .app-content {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: none;
            background: transparent;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 20px 25px;
            border: none;
        }

        .card-title {
            font-weight: 600;
            font-size: 1.4rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            font-size: 1.2rem;
        }

        .card-body {
            padding: 30px;
            background: transparent;
        }

        .form-section {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid rgba(67, 97, 238, 0.1);
        }

        .section-title {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            font-size: 1.1rem;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: white;
            display: flex;
            align-items: center;
            gap: 8px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .form-label i {
            color: var(--primary);
            font-size: 0.9rem;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: var(--transition);
            font-size: 0.95rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: white;
        }

        .form-control::placeholder {
            /* color: rgba(255, 255, 255, 0.6); */
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
            /* color: white; */
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon .form-control {
            padding-left: 40px;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            z-index: 5;
        }

        .btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.5);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #05c290);
            box-shadow: 0 4px 15px rgba(6, 214, 160, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #e83e6c);
            box-shadow: 0 4px 15px rgba(239, 71, 111, 0.4);
        }

        .btn-sm {
            padding: 8px 15px;
            font-size: 0.875rem;
        }

        .btn-success:hover,
        .btn-danger:hover {
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
            margin: 15px;
            backdrop-filter: blur(15px);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 71, 111, 0.9), rgba(239, 71, 111, 0.7));
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Estilos para la tabla de atributos existentes */
        .table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 15px;
            font-weight: 600;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            border-color: rgba(255, 255, 255, 0.1);
            background: transparent;
            color: white;
        }

        .table .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .table .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        /* Estilos para filas de atributos nuevos */
        .attribute_row {
            background: rgba(67, 97, 238, 0.1);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            border: 1px solid rgba(67, 97, 238, 0.2);
            backdrop-filter: blur(10px);
        }

        .attribute_row .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .sortable-wrapper {
            min-height: 100px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            border: 2px dashed var(--primary);
            backdrop-filter: blur(15px);
        }

        .sortable-item {
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sortable-item:hover {
            transform: scale(1.05);
            background: rgba(255, 255, 255, 0.08);
        }

        .dropzone {
            border: 2px dashed var(--primary);
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            background: rgba(67, 97, 238, 0.05);
            transition: var(--transition);
            backdrop-filter: blur(10px);
        }

        .dropzone:hover {
            background: rgba(67, 97, 238, 0.1);
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 0;
        }

        .breadcrumb-item a {
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .breadcrumb-item a:hover {
            color: var(--secondary);
        }

        .breadcrumb-item.active {
            color: rgba(255, 255, 255, 0.8);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .header-title {
            font-weight: 700;
            font-size: 1.8rem;
            color: white;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        /* Estilos para Tom Select mejorados */
        .ts-control {
            border-radius: 10px !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            padding: 10px 15px !important;
            transition: var(--transition) !important;
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(15px) !important;
            color: white !important;
        }

        .ts-control.focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25) !important;
            background: rgba(255, 255, 255, 0.15) !important;
        }

        .ts-dropdown {
            border-radius: 10px !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            box-shadow: var(--box-shadow) !important;
            background: rgba(30, 30, 30, 0.95) !important;
            backdrop-filter: blur(20px) !important;
        }

        .ts-dropdown .option {
            color: white !important;
            background: transparent !important;
        }

        .ts-dropdown [data-selectable].option.active,
        .ts-dropdown [data-selectable].option:hover,
        .ts-dropdown [data-selectable].option:focus {
            background: linear-gradient(135deg, var(--primary), var(--secondary)) !important;
            color: #fff !important;
        }

        .ts-dropdown [data-selectable].option.selected {
            background: linear-gradient(135deg, var(--success), #05c290) !important;
            color: #fff !important;
        }

        /* Columnas del formulario */
        .form-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        @media (max-width: 768px) {
            .form-columns {
                grid-template-columns: 1fr;
            }

            .app-content-header {
                padding: 20px;
            }

            .card-body {
                padding: 20px;
            }

            .form-section {
                padding: 15px;
            }
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Estilos para textareas */
        textarea.form-control {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            resize: vertical;
            min-height: 100px;
            color: white;
        }

        textarea.form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        textarea.form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        /* Estilos para elementos de acción en tablas */
        .updateAttributeStatus,
        .confirmDelete {
            transition: var(--transition);
            padding: 5px;
            border-radius: 5px;
            color: white !important;
        }

        .updateAttributeStatus:hover,
        .confirmDelete:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.1);
        }

        /* Estilos para imágenes en sortable-wrapper */
        .sortable-wrapper img {
            border-radius: 8px;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .sortable-wrapper img:hover {
            transform: scale(1.02);
            border-color: var(--primary);
        }

        /* Mejoras para elementos de confirmación de eliminación */
        .confirmDeleted {
            transition: var(--transition);
            background: rgba(239, 71, 111, 0.8);
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .confirmDeleted:hover {
            transform: scale(1.2);
            background: rgba(239, 71, 111, 1);
        }

        /* Texto general para mejor contraste */
        .text-muted {
            color: rgba(255, 255, 255, 0.7) !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .drag-instruction {
            color: rgba(255, 255, 255, 0.8) !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: var(--transition);
            font-size: 0.95rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: white;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='%234361ee' viewBox='0 0 16 16'%3e%3cpath d='m7.247 11.14-4.796-5.481c-.566-.647-.106-1.659.753-1.659h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px 12px;
            padding-right: 40px !important;
        }

        .form-select::-ms-expand {
            display: none;
        }

        .form-select option {
            background: rgba(30, 30, 30, 0.95);
            color: white;
        }
    </style>

    <main class="app-main modern-background">
        <!-- Header del Contenido -->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h3 class="header-title">
                            <i class="fas fa-boxes"></i>
                            Product Management
                        </h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenido Principal -->
        <div class="app-content">
            <div class="container-fluid">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="card-title">
                                    <i class="fas fa-edit"></i>
                                    {{ $title }}
                                </div>
                            </div>

                            <!-- Mensajes de Sesión -->
                            @if (Session::has('error_message'))
                                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                                    <strong><i class="fas fa-exclamation-triangle"></i> Error</strong>
                                    {{ Session::get('error_message') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            @if (Session::has('success_message'))
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        iziToast.success({
                                            title: 'Éxito',
                                            message: '{{ Session::get('success_message') }}',
                                            position: 'topRight',
                                            timeout: 3000,
                                            progressBar: true,
                                            close: true
                                        });
                                    });
                                </script>
                            @endif

                            <!-- Errores de Validación -->
                            @foreach ($errors->all() as $error)
                                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                                    <strong><i class="fas fa-exclamation-circle"></i> Error!</strong>
                                    {!! $error !!}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endforeach

                            <!-- Formulario del Producto -->
                            <form name="productForm" id="productForm"
                                action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}"
                                method="POST">
                                @csrf
                                @if (isset($product))
                                    @method('PUT')
                                @endif

                                <div class="card-body">
                                    <div class="form-columns">
                                        <!-- Sección: Categorías -->
                                        <div class="form-section full-width">
                                            <h4 class="section-title">
                                                <i class="fas fa-sitemap"></i>
                                                Categorías del Producto
                                            </h4>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="category_id" class="form-label">
                                                            <i class="fas fa-tag"></i>
                                                            Categoría Principal*
                                                        </label>
                                                        <select name="category_id" class="form-control">
                                                            <option value="">Seleccionar Categoría</option>
                                                            @foreach ($getCategories as $cat)
                                                                <option value="{{ $cat['id'] }}"
                                                                    @selected(old('category_id', $product->category_id ?? null) == $cat['id'])>
                                                                    {{ $cat['name'] }}
                                                                </option>

                                                                @if (!empty($cat['subcategories']))
                                                                    @foreach ($cat['subcategories'] as $subcat)
                                                                        <option value="{{ $subcat['id'] }}"
                                                                            @selected(old('category_id', $product->category_id ?? null) == $subcat['id'])>
                                                                            &nbsp;&nbsp;» {{ $subcat['name'] }}
                                                                        </option>

                                                                        @if (!empty($subcat['subcategories']))
                                                                            @foreach ($subcat['subcategories'] as $subsubcat)
                                                                                <option value="{{ $subsubcat['id'] }}"
                                                                                    @selected(old('category_id', $product->category_id ?? null) == $subsubcat['id'])>
                                                                                    &nbsp;&nbsp;&nbsp;&nbsp;»
                                                                                    {{ $subsubcat['name'] }}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="other_categories" class="form-label">
                                                            <i class="fas fa-tags"></i>
                                                            Otras Categorías*
                                                        </label>
                                                        <select name="other_categories[]" id="other_categories" multiple>
                                                            @php
                                                                $selectedCategories =
                                                                    !empty($product) && isset($product->otherCategories)
                                                                        ? $product->otherCategories
                                                                            ->pluck('category_id')
                                                                            ->toArray()
                                                                        : [];
                                                            @endphp

                                                            @foreach ($getCategories as $cat)
                                                                <option value="{{ $cat['id'] }}"
                                                                    {{ in_array($cat['id'], $selectedCategories) ? 'selected' : '' }}>
                                                                    {{ $cat['name'] }}
                                                                </option>

                                                                @if (!empty($cat['subcategories']))
                                                                    @foreach ($cat['subcategories'] as $subcat)
                                                                        <option value="{{ $subcat['id'] }}"
                                                                            {{ in_array($subcat['id'], $selectedCategories) ? 'selected' : '' }}>
                                                                            &nbsp;&nbsp;» {{ $subcat['name'] }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="action-buttons">
                                                        <button type="button" id="select-all"
                                                            class="btn btn-success btn-sm">
                                                            <i class="fas fa-check-double"></i>
                                                            Seleccionar todo
                                                        </button>
                                                        <button type="button" id="deselect-all"
                                                            class="btn btn-danger btn-sm">
                                                            <i class="fas fa-times-circle"></i>
                                                            Deseleccionar todo
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Sección: Información Básica -->
                                        <div class="form-section">
                                            <h4 class="section-title">
                                                <i class="fas fa-info-circle"></i>
                                                Información Básica
                                            </h4>

                                            <div class="mb-3">
                                                <label for="brand_id" class="form-label">
                                                    <i class="fas fa-copyright"></i>
                                                    Marca
                                                </label>
                                                <select name="brand_id" class="form-control">
                                                    <option value="">Seleccionar Marca</option>
                                                    @foreach ($brands as $brand)
                                                        <option value="{{ $brand['id'] }}"
                                                            {{ old('brand_id', $product->brand_id ?? '') == $brand['id'] ? 'selected' : '' }}>
                                                            {{ $brand['name'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="product_name">
                                                    <i class="fas fa-pencil-alt"></i>
                                                    Nombre del Producto*
                                                </label>
                                                <i class="fas fa-box input-icon"></i>
                                                <input type="text" class="form-control" id="product_name"
                                                    name="product_name"
                                                    value="{{ old('product_name', $product->product_name ?? '') }}"
                                                    placeholder="Ingrese el nombre del producto">
                                            </div>

                                            @if (!empty($product->id))
                                                <div class="mb-3 input-with-icon">
                                                    <label class="form-label" for="product_url">
                                                        <i class="fas fa-link"></i>
                                                        URL del Producto*
                                                    </label>
                                                    <i class="fas fa-globe input-icon"></i>
                                                    <input type="text" class="form-control" id="product_url"
                                                        name="product_url"
                                                        value="{{ old('product_url', $product->product_url ?? '') }}"
                                                        placeholder="Ingrese la URL del producto">
                                                </div>
                                            @endif

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="product_code">
                                                    <i class="fas fa-barcode"></i>
                                                    Código del Producto*
                                                </label>
                                                <i class="fas fa-hashtag input-icon"></i>
                                                <input type="text" class="form-control" id="product_code"
                                                    name="product_code"
                                                    value="{{ old('product_code', $product->product_code ?? '') }}"
                                                    placeholder="Ingrese el código del producto">
                                            </div>
                                        </div>

                                        <!-- Sección: Colores y Precios -->
                                        <div class="form-section">
                                            <h4 class="section-title">
                                                <i class="fas fa-palette"></i>
                                                Colores y Precios
                                            </h4>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="product_color">
                                                    <i class="fas fa-fill-drip"></i>
                                                    Color del Producto*
                                                </label>
                                                <i class="fas fa-tint input-icon"></i>
                                                <input type="text" class="form-control" id="product_color"
                                                    name="product_color"
                                                    value="{{ old('product_color', $product->product_color ?? '') }}"
                                                    placeholder="Ingrese el color del producto">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label" for="family_color">
                                                    <i class="fas fa-palette"></i>
                                                    Familia de Color*
                                                </label>
                                                <select name="family_color" class="form-control">
                                                    <option value="">Seleccionar Familia de Color</option>
                                                    @foreach (\App\Models\Color::all() as $color)
                                                        <option value="{{ $color->name }}" @selected(old('family_color', $product->family_color ?? null) == $color->name)>
                                                            {{ $color->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="product_price">
                                                    <i class="fas fa-dollar-sign"></i>
                                                    Precio del Producto*
                                                </label>
                                                <i class="fas fa-money-bill-wave input-icon"></i>
                                                <input type="text" class="form-control" id="product_price"
                                                    name="product_price"
                                                    value="{{ old('product_price', $product->product_price ?? '') }}"
                                                    placeholder="Ingrese el precio del producto">
                                            </div>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="product_discount">
                                                    <i class="fas fa-percentage"></i>
                                                    Descuento del Producto
                                                </label>
                                                <i class="fas fa-tag input-icon"></i>
                                                <input type="number" step="0.01" class="form-control"
                                                    id="product_discount" name="product_discount"
                                                    value="{{ old('product_discount', $product->product_discount ?? '') }}"
                                                    placeholder="Ingrese el descuento">
                                            </div>
                                        </div>

                                        <!-- Sección: Información Adicional -->
                                        <div class="form-section">
                                            <h4 class="section-title">
                                                <i class="fas fa-cube"></i>
                                                Especificaciones
                                            </h4>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="group_code">
                                                    <i class="fas fa-layer-group"></i>
                                                    Código de Grupo
                                                </label>
                                                <i class="fas fa-object-group input-icon"></i>
                                                <input type="text" class="form-control" id="group_code"
                                                    name="group_code"
                                                    value="{{ old('group_code', $product->group_code ?? '') }}"
                                                    placeholder="Ingrese el código de grupo">
                                            </div>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="product_weight">
                                                    <i class="fas fa-weight-hanging"></i>
                                                    Peso (GRAM)
                                                </label>
                                                <i class="fas fa-balance-scale input-icon"></i>
                                                <input type="text" class="form-control" id="product_weight"
                                                    name="product_weight"
                                                    value="{{ old('product_weight', $product->product_weight ?? '') }}"
                                                    placeholder="Ingrese el peso del producto">
                                            </div>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="product_gst">
                                                    <i class="fas fa-receipt"></i>
                                                    GST (%)
                                                </label>
                                                <i class="fas fa-percent input-icon"></i>
                                                <input type="text" class="form-control" id="product_gst"
                                                    name="product_gst"
                                                    value="{{ old('product_gst', $product->product_gst ?? '') }}"
                                                    placeholder="Ingrese el GST">
                                            </div>
                                        </div>

                                        <!-- Sección: Atributos del Producto -->
                                        <div class="form-section full-width">
                                            <h4 class="section-title">
                                                <i class="fas fa-list-alt"></i>
                                                Atributos del Producto
                                            </h4>

                                            <div class="mb-3">
                                                <label class="form-label mb-1">
                                                    <i class="fas fa-plus-circle"></i>
                                                    Agregar Nuevos Atributos
                                                </label>
                                                <div class="field_wrapper">
                                                    <div class="d-flex align-items-center gap-2 mb-2 attribute_row">
                                                        <input name="size[]" type="text"
                                                            class="form-control flex-fill col-2" placeholder="Talla">
                                                        <input name="sku[]" type="text"
                                                            class="form-control flex-fill col-2" placeholder="SKU">
                                                        <input name="price[]" type="text"
                                                            class="form-control flex-fill col-2" placeholder="Precio">
                                                        <input name="stock[]" type="text"
                                                            class="form-control flex-fill col-2" placeholder="Stock">
                                                        <input name="sort[]" type="text"
                                                            class="form-control flex-fill col-2" placeholder="Orden">
                                                        <div style="width: 60px;">
                                                            <a href="javascript:void(0);"
                                                                class="btn btn-sm btn-success add_button"
                                                                title="Agregar Fila">
                                                                <i class="fa fa-plus"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Atributos Existentes -->
                                            @if (isset($product['attributes']) && $product['attributes']->isNotEmpty())
                                                <div class="mb-3">
                                                    <label class="form-label mb-1">
                                                        <i class="fas fa-database"></i>
                                                        Atributos Existentes
                                                    </label>
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered align-middle mb-0">
                                                            <thead class="table-light text-center">
                                                                <tr>
                                                                    <th style="width: 15%;">Talla</th>
                                                                    <th style="width: 15%;">SKU</th>
                                                                    <th style="width: 15%;">Precio</th>
                                                                    <th style="width: 15%;">Stock</th>
                                                                    <th style="width: 15%;">Orden</th>
                                                                    <th style="width: 15%;">Acciones</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($product['attributes'] as $attribute)
                                                                    <input type="hidden" name="attrId[]"
                                                                        value="{{ $attribute['id'] }}">
                                                                    <tr class="text-center">
                                                                        <td>{{ $attribute['size'] }}</td>
                                                                        <td>{{ $attribute['sku'] }}</td>
                                                                        <td>
                                                                            <input type="number" name="update_price[]"
                                                                                value="{{ $attribute['price'] }}"
                                                                                class="form-control text-center" required>
                                                                        </td>
                                                                        <td>
                                                                            <input type="number" name="update_stock[]"
                                                                                value="{{ $attribute['stock'] }}"
                                                                                class="form-control text-center" required>
                                                                        </td>
                                                                        <td>
                                                                            <input type="number" name="update_sort[]"
                                                                                value="{{ $attribute['sort'] }}"
                                                                                class="form-control text-center" required>
                                                                        </td>
                                                                        <td>
                                                                            @if ($attribute['status'] == 1)
                                                                                <a href="javascript:void(0)"
                                                                                    class="updateAttributeStatus"
                                                                                    data-attribute-id="{{ $attribute->id }}"
                                                                                    style="color:#3f6ed3">
                                                                                    <i class="fas fa-toggle-on"
                                                                                        data-status="Active"></i>
                                                                                </a>
                                                                            @else
                                                                                <a href="javascript:void(0)"
                                                                                    style="color:grey"
                                                                                    class="updateAttributeStatus"
                                                                                    data-attribute-id="{{ $attribute->id }}">
                                                                                    <i class="fas fa-toggle-off"
                                                                                        data-status="Inactive"></i>
                                                                                </a>
                                                                            @endif
                                                                            <a title="Eliminar Atributo"
                                                                                href="javascript:void(0)"
                                                                                class="confirmDelete text-danger"
                                                                                data-module="product-attribute"
                                                                                data-id="{{ $attribute['id'] }}">
                                                                                <i class="fas fa-trash-alt"></i>
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Sección: Multimedia -->
                                        <div class="form-section">
                                            <h4 class="section-title">
                                                <i class="fas fa-images"></i>
                                                Imágenes
                                            </h4>

                                            <div class="mb-3">
                                                <label for="mainImageDropzone" class="form-label">
                                                    <i class="fas fa-image"></i>
                                                    Imagen Principal (Máx. 500 KB)
                                                </label>
                                                <div class="dropzone" id="mainImageDropzone"></div>
                                                <input type="hidden" name="main_image" id="main_image_hidden">
                                                <div id="mainImageDropzoneError" class="text-danger mt-1"
                                                    style="display: none;"></div>

                                                @if (!empty($product->main_image) && file_exists(public_path('front/images/products/' . $product->main_image)))
                                                    <div class="sortable-wrapper d-flex gap-3 py-2">
                                                        <div class="sortable-item" style="width: 120px;">
                                                            <div class="d-flex flex-column align-items-center">
                                                                <div class="position-relative mb-2">
                                                                    <a target="_blank"
                                                                        href="{{ url('front/images/products/' . $product->main_image) }}">
                                                                        <img src="{{ url('product-image/thumbnail/' . $product->main_image) }}"
                                                                            style="width: 80px; height: 80px; object-fit: cover;"
                                                                            alt="Main product image">
                                                                    </a>
                                                                    <a href="javascript:void(0)"
                                                                        class="confirmDeleted btn btn-sm btn-link p-0 m-0 border-0 position-absolute"
                                                                        style="top: -8px; right: -8px;"
                                                                        data-module="product-main-image"
                                                                        data-id="{{ $product->id }}"
                                                                        data-image="{{ $product->main_image }}">
                                                                        <i class="fa fa-trash text-danger"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="mb-3">
                                                <label for="productImagesDropzone" class="form-label">
                                                    <i class="fas fa-images"></i>
                                                    Imágenes Alternativas (Máx. 500 KB)
                                                </label>
                                                <div class="dropzone" id="productImagesDropzone"></div>
                                                <input type="hidden" name="product_images" id="product_images_hidden">
                                            </div>
                                        </div>

                                        <!-- Sección: Video y Filtros -->
                                        <div class="form-section">
                                            <h4 class="section-title">
                                                <i class="fas fa-film"></i>
                                                Video y Filtros
                                            </h4>

                                            <div class="mb-3">
                                                <label class="form-label" for="product_video_dropzone">
                                                    <i class="fas fa-video"></i>
                                                    Video del Producto (Máx. 2 MB)
                                                </label>
                                                <div class="dropzone" id="productVideoDropzone"></div>
                                                <input type="hidden" name="product_video" id="product_video_hidden">

                                                @if (!empty($product->product_video))
                                                    <div class="d-flex align-items-center mt-2" style="gap: 10px;">
                                                        <a target="_blank"
                                                            href="{{ url('front/videos/products/' . $product['product_video']) }}"
                                                            class="btn btn-sm btn-info d-flex align-items-center"
                                                            style="height: 32px;">
                                                            <i class="fa fa-eye me-1"></i> Ver Video
                                                        </a>
                                                        <button type="button"
                                                            class="confirmDelete btn btn-sm btn-link p-0 m-0 border-0"
                                                            style="height: 32px; width: 32px;" data-module="product_video"
                                                            data-id="{{ $product['id'] }}"
                                                            data-image="{{ $product['product_video'] }}">
                                                            <i class="fa fa-trash text-danger"></i>
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>

                                            @php
                                                $filters = \App\Models\Filter::with([
                                                    'values' => function ($q) {
                                                        $q->where('status', 1)->orderBy('sort', 'asc');
                                                    },
                                                ])
                                                    ->where('status', 1)
                                                    ->orderBy('sort', 'asc')
                                                    ->get();

                                                $selectedValues = isset($product)
                                                    ? $product->filterValues->pluck('id')->toArray()
                                                    : [];
                                            @endphp

                                            @foreach ($filters as $filter)
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-filter"></i>
                                                        {{ ucwords($filter->filter_name) }}
                                                    </label>
                                                    <select name="filter_values[{{ $filter->id }}]"
                                                        class="form-control">
                                                        <option value="">-- Seleccionar
                                                            {{ ucwords($filter->filter_name) }} --</option>
                                                        @foreach ($filter->values as $value)
                                                            <option value="{{ $value->id }}"
                                                                {{ in_array($value->id, $selectedValues) ? 'selected' : '' }}>
                                                                {{ ucfirst($value->value) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- Sección: Descripciones -->
                                        <div class="form-section">
                                            <h4 class="section-title">
                                                <i class="fas fa-file-alt"></i>
                                                Descripciones
                                            </h4>

                                            <div class="mb-3">
                                                <label class="form-label" for="wash_care">
                                                    <i class="fas fa-tshirt"></i>
                                                    Cuidado de Lavado
                                                </label>
                                                <textarea class="form-control" name="wash_care" rows="3">{{ old('wash_care', $product->wash_care ?? '') }}</textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label" for="product_description">
                                                    <i class="fas fa-align-left"></i>
                                                    Descripción del Producto
                                                </label>
                                                <textarea class="form-control" name="description" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label" for="search_keywords">
                                                    <i class="fas fa-search"></i>
                                                    Palabras Clave de Búsqueda
                                                </label>
                                                <textarea class="form-control" name="search_keywords" rows="3">{{ old('search_keywords', $product->search_keywords ?? '') }}</textarea>
                                            </div>
                                        </div>

                                        <!-- Sección: SEO y Configuración -->
                                        <div class="form-section">
                                            <h4 class="section-title">
                                                <i class="fas fa-search-plus"></i>
                                                SEO y Configuración
                                            </h4>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="meta_title">
                                                    <i class="fas fa-heading"></i>
                                                    Meta Título
                                                </label>
                                                <i class="fas fa-tag input-icon"></i>
                                                <input class="form-control" name="meta_title"
                                                    value="{{ old('meta_title', $product->meta_title ?? '') }}">
                                            </div>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="meta_description">
                                                    <i class="fas fa-align-left"></i>
                                                    Meta Descripción
                                                </label>
                                                <i class="fas fa-file-alt input-icon"></i>
                                                <input class="form-control" name="meta_description"
                                                    value="{{ old('meta_description', $product->meta_description ?? '') }}">
                                            </div>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="meta_keywords">
                                                    <i class="fas fa-key"></i>
                                                    Meta Keywords
                                                </label>
                                                <i class="fas fa-hashtag input-icon"></i>
                                                <input class="form-control" name="meta_keywords"
                                                    value="{{ old('meta_keywords', $product->meta_keywords ?? '') }}">
                                            </div>

                                            <div class="mb-3 input-with-icon">
                                                <label class="form-label" for="sort">
                                                    <i class="fas fa-sort"></i>
                                                    Orden
                                                </label>
                                                <i class="fas fa-sort-numeric-down input-icon"></i>
                                                <input class="form-control" name="sort"
                                                    value="{{ old('sort', $product->sort ?? '') }}">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label" for="is_featured">
                                                    <i class="fas fa-star"></i>
                                                    ¿Es Destacado?
                                                </label>
                                                <select name="is_featured" class="form-select featured-select">
                                                    <option value="No" @selected(old('is_featured', $product->is_featured ?? 'No') == 'No')>No</option>
                                                    <option value="Yes" @selected(old('is_featured', $product->is_featured ?? 'No') == 'Yes')>Sí</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Imágenes Alternativas Existentes -->
                                        @isset($product)
                                            @if ($product->relationLoaded('product_images') && $product->product_images->isNotEmpty())
                                                <div class="form-section full-width">
                                                    <h4 class="section-title">
                                                        <i class="fas fa-images"></i>
                                                        Imágenes Alternativas Existentes
                                                    </h4>

                                                    @if ($product->product_images->count() > 1)
                                                        <p class="drag-instruction text-muted small mt-2">
                                                            <i class="fas fa-arrows-alt me-1"></i>
                                                            Arrastra y suelta las imágenes para reordenarlas.
                                                        </p>
                                                    @endif

                                                    <div id="sortable-images"
                                                        class="sortable-wrapper d-flex gap-3 overflow-auto py-2">
                                                        @foreach ($product->product_images as $img)
                                                            @if ($img->image && file_exists(public_path('front/images/products/' . $img->image)))
                                                                <div class="sortable-item" data-id="{{ $img->id }}"
                                                                    style="width: 120px;">
                                                                    <div class="d-flex flex-column align-items-center">
                                                                        <div class="position-relative mb-2">
                                                                            <a target="_blank"
                                                                                href="{{ url('front/images/products/' . $img->image) }}">
                                                                                <img src="{{ url('product-image/thumbnail/' . $img->image) }}"
                                                                                    class="img-thumbnail"
                                                                                    style="width: 80px; height: 80px; object-fit: cover;"
                                                                                    alt="Product image">
                                                                            </a>
                                                                            <a class="confirmDelete btn btn-sm btn-link p-0 m-0 border-0 position-absolute"
                                                                                style="top: -8px; right: -8px;"
                                                                                data-module="product-image"
                                                                                data-id="{{ $img->id }}"
                                                                                data-image="{{ $img->image }}">
                                                                                <i class="fa fa-trash text-danger"></i>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        @endisset
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i>
                                        {{ isset($product) ? 'Actualizar Producto' : 'Crear Producto' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Inicializa Tom-Select para otras categorías
            const tomSelectInstance = new TomSelect("#other_categories", {
                plugins: ['remove_button'],
                persist: false,
                create: false,
                hideSelected: true,
                maxItems: null,
                render: {
                    // Se mantiene vacío, ya que los estilos se manejan con CSS
                }
            });

            // Agrega el evento al botón "Seleccionar todo"
            document.getElementById('select-all').addEventListener('click', function() {
                const allValues = Object.keys(tomSelectInstance.options);
                tomSelectInstance.setValue(allValues);
            });

            // Agrega el evento al botón "Deseleccionar todo"
            document.getElementById('deselect-all').addEventListener('click', function() {
                tomSelectInstance.clear();
            });
        });
    </script>
@endsection

@section('scripts')
    <!-- Scripts específicos para esta vista -->
    <script>
        // Validación del formulario
        (() => {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();

        function waitForStyles(callback) {
            if (document.readyState === 'complete') {
                callback();
            } else {
                window.addEventListener('load', callback);
            }
        }

        waitForStyles(function() {
            // Pequeño delay adicional para estilos CSS
            setTimeout(function() {
                const tomSelectInstance = new TomSelect("#other_categories", {
                    plugins: ['remove_button'],
                    persist: false,
                    create: false,
                    hideSelected: true,
                    maxItems: null,
                    load: function(query, callback) {
                        callback();
                    },
                    onInitialize: function() {
                        // Forzar reflow y aplicar estilos
                        this.wrapper.offsetHeight;
                        this.wrapper.classList.add('ts-initialized');
                        this.control.classList.add('ts-initialized');
                    }
                });

                // Eventos de los botones
                document.getElementById('select-all')?.addEventListener('click', function() {
                    const allValues = Object.keys(tomSelectInstance.options);
                    tomSelectInstance.setValue(allValues);
                });

                document.getElementById('deselect-all')?.addEventListener('click', function() {
                    tomSelectInstance.clear();
                });
            }, 150);
        });
    </script>
@endsection
