<?php use App\Models\ProductFilter; ?>

<div class="col-lg-3 col-md-12">
    @php
        $mainCategory = $categoryDetails ?? null;
        $selectedCategories = [];

        if (request()->has('category')) {
            $categoryRequest = request()->get('category');

            // Si viene como array (por los checkboxes con name="category[]")
            if (is_array($categoryRequest)) {
                $selectedCategories = $categoryRequest;
            } else {
                // Si en algún caso lo mandas como string con "~"
                $selectedCategories = explode('~', $categoryRequest);
            }
        }
    @endphp

    @if (!empty($mainCategory) && $mainCategory->subcategories->count() > 0)
        <div class="border-button mb-4 pb-4">
            <h5 class="font-weight-semi-bold mb-4">Filter by Categories</h5>

            @foreach ($mainCategory->subcategories as $subcategory)
                <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-2">
                    <input type="checkbox" name="category[]" id="category{{ $subcategory->id }}"
                        value="{{ $subcategory->id }}" class="custom-control-input filterAjax"
                        {{ in_array($subcategory->id, $selectedCategories) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="category{{ $subcategory->id }}">
                        {{ $subcategory->name }}
                    </label>
                </div>
            @endforeach
        </div>
    @endif



    <!-- Price Start -->
    <div class="border-bottom mb-4 pb-4">
        <h5 class="font-weight-semi-bold mb-4">Filter by Price</h5>

        @php
            // Definir rangos de precios con formato de moneda
            $priceRanges = [
                ['min' => 0, 'max' => 1000, 'label' => '0-1000'],
                ['min' => 1000, 'max' => 2000, 'label' => '1000-2000'],
                ['min' => 2000, 'max' => 5000, 'label' => '2000-5000'],
                ['min' => 5000, 'max' => 10000, 'label' => '5000-10000'],
                ['min' => 10000, 'max' => 100000, 'label' => '10000-100000'],
            ];

            $rawPrices = request()->get('price', []);
            $selectedPrices = [];

            if (is_array($rawPrices)) {
                $selectedPrices = $rawPrices;
            } elseif (is_string($rawPrices)) {
                $selectedPrices = explode('~', $rawPrices);
            }
        @endphp

        @foreach ($priceRanges as $key => $range)
            <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-2">
                <input type="checkbox" name="price[]" id="price{{ $key }}" value="{{ $range['label'] }}"
                    class="custom-control-input filterAjax"
                    {{ in_array($range['label'], $selectedPrices) ? 'checked' : '' }}>

                <label class="custom-control-label" for="price{{ $key }}">
                    <div class="d-flex justify-content-center align-items-center">
                        @php
                            // Simular un producto con descuento para mostrar el formato
                            // Puedes ajustar estos valores según tu lógica de negocio
                            $hasDiscount = rand(0, 1); // Ejemplo aleatorio, ajusta según necesites
                            $originalPrice = $range['max'];
                            $discountedPrice = $hasDiscount ? $range['max'] * 0.8 : $range['max']; // 20% de descuento ejemplo
                        @endphp

                        <h6 class="mb-0">{!! formatCurrency($discountedPrice) !!}</h6>
                        @if ($hasDiscount && $discountedPrice < $originalPrice)
                            <h6 class="text-muted ml-2 mb-0"><del>{!! formatCurrency($originalPrice) !!}</del></h6>
                        @endif
                    </div>
                </label>
            </div>
        @endforeach
    </div>


    <!-- Price End -->

    <!-- Color Start -->
    <div class="border-bottom mb-4 pb-4">
        <h5 class="font-weight-semi-bold mb-4">Filter by Color</h5>
        @php
            $getColors = ProductFilter::getColors($catIds);
            $selectedColors = [];
            if (request()->has('color')) {
                $selectedColors = is_array(request()->get('color'))
                    ? request()->get('color')
                    : explode('~', request()->get('color'));
            }
        @endphp
        <div>
            @foreach ($getColors as $key => $color)
                <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between">
                    <input type="checkbox" name="color" id="color{{ $key }}" value="{{ $color }}"
                        class="custom-control-input filterAjax"
                        {{ in_array($color, $selectedColors) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="color{{ $key }}">{{ ucfirst($color) }}</label>
                </div>
            @endforeach
        </div>

    </div>
    <!-- Color End -->

    <!-- Size Start -->
    <div class="border-button mb-4 pb-4">
        <h5 class="font-weight-semi-bold mb-4">Filter by Size</h5>
        @php
            $getSizes = ProductFilter::getSizes($catIds);
            $selectedSizes = request()->has('size') ? explode('~', request()->get('size')) : [];
        @endphp
        <div>
            @foreach ($getSizes as $key => $size)
                <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                    <input type="checkbox" name="size" id="size{{ $key }}" value="{{ $size }}"
                        class="custom-control-input filterAjax" {{ in_array($size, $selectedSizes) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="size{{ $key }}">
                        {{ strtoupper($size) }}
                    </label>
                </div>
            @endforeach
        </div>
    </div>
    <div class="border-button mb-4 pb-4">
        <h5 class="font-weight-semi-bold mb-4">Filter by Brand</h5>
        @php
            $getBrands = ProductFilter::getBrands($catIds);
            $selectedBrands = request()->get('brand', []);

            // Si es string, convertir a array por el separador "~"
            if (is_string($selectedBrands)) {
                $selectedBrands = explode('~', $selectedBrands);
            }
        @endphp
        <div>
            @foreach ($getBrands as $key => $brand)
                <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between">
                    <input type="checkbox" name="brand[]" id="brand{{ $key }}" value="{{ $brand['name'] }}"
                        class="custom-control-input filterAjax"
                        {{ in_array($brand['name'], $selectedBrands) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="brand{{ $key }}">
                        {{ ucwords($brand['name']) }}
                    </label>
                </div>
            @endforeach <!-- Size End -->
        </div>
    </div>
    {{-- Brand End   --}}

    {{-- Dinamic Filters --}}

    @foreach ($filters as $filter)
        @php
            $filterValues = $filter
                ->values()
                ->whereHas('products', function ($q) use ($catIds) {
                    $q->whereIn('category_id', $catIds);
                })
                ->pluck('value')
                ->unique()
                ->toArray();

            $selectedValues = request()->has($filter->filter_name)
                ? explode('~', request()->get($filter->filter_name))
                : [];
        @endphp

        @if (!empty($filterValues))
            <div class="border-button mb-4 pb-4">
                <h5>Filter by {{ ucwords($filter->filter_name) }}</h5>
                @foreach ($filterValues as $key => $value)
                    <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-2">
                        <input type="checkbox" name="{{ $filter->filter_name }}"
                            id="filter{{ $filter->filter_name }}{{ $key }}" value="{{ $value }}"
                            class="custom-control-input filterAjax"
                            {{ in_array($value, $selectedValues) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="filter{{ $filter->filter_name }}{{ $key }}">
                            {{ ucfirst($value) }}
                        </label>
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach
</div>
