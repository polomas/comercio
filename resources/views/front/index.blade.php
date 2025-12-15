@extends('front.layout.layout')
@section('content')
    <!-- Carousel Start -->
    <div id="header-carousel" class="carousel slide" data-ride="carousel">
        <div style="display: none;">
            @foreach ($homeSliderBanners as $key => $banner)
                Banner #{{ $banner['id'] }} - Sort: {{ $banner['sort'] }}<br>
            @endforeach
        </div>
        {{-- {{ $sliderBanner['link'] }} --}}
        <div class="carousel-inner">
            @foreach ($homeSliderBanners as $key => $sliderBanner)
                <div class="carousel-item @if ($key == 0) active @endif" style="height: 610px;">
                    <a href="#" title="{{ $sliderBanner['title'] }}">
                        <img class="img-fluid" src="{{ asset('front/images/banners/' . $sliderBanner['image']) }}"
                            alt="{{ $sliderBanner['alt'] }}" title="{{ $sliderBanner['title'] }}">
                    </a>
                </div>
            @endforeach
        </div>
        @if (count($homeSliderBanners) > 1)
            <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
                <div class="btn btn-dark" style="width: 45px; height: 45px;">
                    <span class="carousel-control-prev-icon mb-n2"></span>
                </div>
            </a>
            <a class="carousel-control-next" href="#header-carousel" data-slide="next">
                <div class="btn btn-dark" style="width: 45px; height: 45px;">
                    <span class="carousel-control-next-icon mb-n2"></span>
                </div>
            </a>
        @endif
    </div>
    <!-- Carousel End -->

    <!-- Featured Start -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5 pb-3">
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fa fa-check text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Quality Product</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fa fa-shipping-fast text-primary m-0 mr-2"></h1>
                    <h5 class="font-weight-semi-bold m-0">Free Shipping</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fas fa-exchange-alt text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">14-Day Return</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fa fa-phone-volume text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">24/7 Support</h5>
                </div>
            </div>
        </div>
    </div>
    <!-- Featured End -->

    <!-- Categories Start -->
    @if (count($categories) > 0)
        <div class="container-fluid pt-2">
            <div class="row px-xl-5 pb-3">
                @foreach ($categories as $category)
                    @php
                        $image = !empty($category['image'])
                            ? asset('front/images/categories/' . $category['image'])
                            : asset('front/images/no_image.jpg');
                    @endphp

                    <div class="col-lg-4 col-md-6 pb-1">
                        <div class="cat-item d-flex flex-column border mb-4" style="padding: 30px;">
                            <p class="text-right">{{ $category['product_count'] }} Products</p>
                            <a href="{{ url('category/' . $category['url']) }}"
                                class="cat-img position-relative overflow-hidden mb-3">
                                <img class="img-fluid" src="{{ $image }}" alt="{{ $category['name'] }}">
                            </a>
                            <h5 class="font-weight-semi-bold m-0">{{ $category['name'] }}</h5>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    <!-- Categories End -->

    <!-- Offer Start -->
    @if (count($homeFixBanners) > 0)
        <div class="container-fluid offer pt-2">
            <div class="row px-xl-5">
                @foreach ($homeFixBanners as $fixBanner)
                    <div class="col-md-6 pb-4">
                        <div class="position-relative bg-secondary text-center text-md-right text-white mb-2 py-5 px-5"
                            style="background-image: url('{{ asset('front/images/banners/' . $fixBanner['image']) }}'); background-size: cover;">
                            <div class="position-relative" style="z-index: 1;">
                                {{-- <h5 class="text-uppercase text-primary mb-3">20% off the all order</h5> --}}
                                <h1 class="mb-4 font-weight-semi-bold">{{ $fixBanner['title'] }}</h1>
                                <a href="{{ $fixBanner['link'] }}" class="btn btn-outline-primary py-md-2 px-md-3">Shop
                                    Now</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    <!-- Offer End -->

    <!-- Products Start -->
    <!-- Products Start -->
    @if (count($featuredProducts) > 0)
        <div class="container-fluid pt-3">
            <div class="text-center mb-4">
                <h2 class="section-title px-5"><span class="px-2">Featured Products</span></h2>
            </div>
            <div class="row px-xl-5 pb-3">
                @foreach ($featuredProducts as $product)
                    @php
                        // Simplificando la lógica de imágenes
                        $imagePath = $product['main_image'] ?? ($product['product_images'][0]['image'] ?? null);
                        $image = $imagePath
                            ? asset('product-image/medium/' . $imagePath)
                            : asset('front/images/no_image.jpg');

                        // Obtener divisa actual
                        $currentCurrency =
                            \App\Models\Currency::where('code', session('currency_code', 'USD'))->first() ?:
                            \App\Models\Currency::where('is_base', true)->first();
                        $finalPrice = $product['final_price'] * ($currentCurrency->rate ?? 1);
                        $originalPrice = $product['product_price'] * ($currentCurrency->rate ?? 1);
                    @endphp

                    <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                        <div class="card product-item border-0 mb-4">
                            <!-- Imagen del Producto -->
                            <div
                                class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                                <img class="img-fluid w-100" src="{{ $image }}"
                                    alt="{{ $product['product_name'] }}">
                            </div>

                            <!-- Cuerpo del Producto -->
                            <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                                <h6 class="text-truncate mb-3">{{ $product['product_name'] }}</h6>

                                <div class="d-flex justify-content-center">
                                    @if ($product['product_discount'] > 0)
                                        <!-- Mostrar precio con descuento -->
                                        <h6 class="text-danger">{{ $currentCurrency->symbol ?? '$' }}
                                            {{ number_format($finalPrice, 2) }}</h6>
                                        <h6 class="text-muted ml-2">
                                            <del>{{ $currentCurrency->symbol ?? '$' }}
                                                {{ number_format($originalPrice, 2) }}</del>
                                        </h6>
                                    @else
                                        <!-- Mostrar solo precio normal -->
                                        <h6>{{ $currentCurrency->symbol ?? '$' }} {{ number_format($originalPrice, 2) }}
                                        </h6>
                                    @endif
                                </div>
                            </div>
                            <!-- Footer del Producto -->
                            <div class="card-footer d-flex justify-content-between bg-light border">
                                <a href="" class="btn btn-sm text-dark p-0"><i
                                        class="fas fa-eye text-primary mr-1"></i>View Detail</a>
                                <a href="" class="btn btn-sm text-dark p-0"><i
                                        class="fas fa-shopping-cart text-primary mr-1"></i>Add To Cart</a>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    <!-- Products End -->
    <!-- Products End -->

    <!-- Subscribe Start -->
    <div class="container-fluid bg-secondary my-2">
        <div class="row justify-content-md-center py-5 px-xl-5">
            <div class="col-md-6 col-12 py-5">
                <div class="text-center mb-2 pb-2">
                    <h2 class="section-title px-5 mb-3"><span class="bg-secondary px-2">Stay Updated</span></h2>
                    <p>Stay updated with the latest products, offers & exclusive deals!</p>
                </div>
                <form action="{{ route('subscribe') }}" method="POST">
                    @csrf
                    @if (Session::has('success_message'))
                        <div class="alert alert-success">{{ Session::get('success_message') }}</div>
                    @endif
                    @if (Session::has('error_message'))
                        <div class="alert alert-danger">{{ Session::get('error_message') }}</div>
                    @endif
                    <div class="input-group">
                        <input type="email" name="email" class="form-control border-white p-4" placeholder="Enter your email" required>
                        <div class="input-group-append">
                            <button class="btn btn-primary px-4">Subscribe</button>
                        </div>
                    </div>
                </form>
                <script>
                    (function(){
                        // Auto-dismiss alerts after 5 seconds
                        const alerts = document.querySelectorAll('.alert');
                        if (!alerts.length) return;
                        alerts.forEach(function(alert){
                            // ensure visible
                            alert.style.transition = 'opacity 0.5s ease';
                            setTimeout(function(){
                                alert.style.opacity = '0';
                                setTimeout(function(){
                                    if (alert.parentNode) alert.parentNode.removeChild(alert);
                                }, 500);
                            }, 5000);
                        });
                    })();
                </script>
            </div>
        </div>
    </div>
    <!-- Subscribe End -->

    <!-- Products Start -->
    <!-- Products Start -->
    @if (count($newArrivalProducts) > 0)
        <div class="container-fluid pt-4">
            <div class="text-center mb-4">
                <h2 class="section-title px-5"><span class="px-2">New Arrivals</span></h2>
            </div>
            <div class="row px-xl-5 pb-3">
                @foreach ($newArrivalProducts as $product)
                    @php
                        // Simplificando la lógica de imágenes
                        $imagePath = $product['main_image'] ?? ($product['product_images'][0]['image'] ?? null);
                        $image = $imagePath
                            ? asset('product-image/medium/' . $imagePath)
                            : asset('front/images/no_image.jpg');

                        // Obtener divisa actual
                        $currentCurrency =
                            \App\Models\Currency::where('code', session('currency_code', 'USD'))->first() ?:
                            \App\Models\Currency::where('is_base', true)->first();
                        $finalPrice = $product['final_price'] * ($currentCurrency->rate ?? 1);
                        $originalPrice = $product['product_price'] * ($currentCurrency->rate ?? 1);
                    @endphp
                    <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                        <div class="card product-item border-0 mb-4">
                            <div
                                class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                                <img class="img-fluid w-100" src="{{ $image }}"
                                    alt="{{ $product['product_name'] }}">
                            </div>
                            <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                                <h6 class="text-truncate mb-3">{{ $product['product_name'] }}</h6>
                                <div class="d-flex justify-content-center">
                                    @if ($product['product_discount'] > 0)
                                        <!-- Mostrar precio con descuento -->
                                        <h6 class="text-danger">{{ $currentCurrency->symbol ?? '$' }}
                                            {{ number_format($finalPrice, 2) }}</h6>
                                        <h6 class="text-muted ml-2">
                                            <del>{{ $currentCurrency->symbol ?? '$' }}
                                                {{ number_format($originalPrice, 2) }}</del>
                                        </h6>
                                    @else
                                        <!-- Mostrar solo precio normal -->
                                        <h6>{{ $currentCurrency->symbol ?? '$' }} {{ number_format($originalPrice, 2) }}
                                        </h6>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-between bg-light border">
                                <a href="" class="btn btn-sm text-dark p-0"><i
                                        class="fas fa-eye text-primary mr-1"></i>View Detail</a>
                                <a href="" class="btn btn-sm text-dark p-0"><i
                                        class="fas fa-shopping-cart text-primary mr-1"></i>Add To Cart</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    <!-- Products End -->
    <!-- Products End -->

    <!-- Vendor Start -->
    @if (count($logoBanners) > 0)
        <div class="container-fluid py-2">
            <div class="row px-xl-5">
                <div class="col">
                    <div class="owl-carousel vendor-carousel">
                        @foreach ($logoBanners as $logo)
                            <div class="vendor-item border p-4">
                                <img src="{{ asset('front/images/banners/' . $logo['image']) }}"
                                    alt="{{ $logo['title'] ?? 'Logo' }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
    <!-- Vendor End -->
@endsection
