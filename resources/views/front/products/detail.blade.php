@extends('front.layout.layout')
@section('content')
    <style>
        .color-swatch {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            margin: 4px;
            display: inline-block;
            position: relative;
            backdrop-filter: blur(6px);
            background-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .color-swatch:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .color-swatch.active {
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.2);
        }

        .carousel-inner {
            overflow: hidden;
        }

        .img-magnifier-container {
            position: relative;
            cursor: none;
        }

        .img-magnifier-lens {
            position: absolute;
            border: 1px solid #d4d4d4;
            width: 150px;
            height: 150px;
            visibility: hidden;
            border-radius: 50%;
            z-index: 99;
        }

        .star-rating {
            cursor: pointer;
        }
    </style>

    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 150px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">{{ $product->product_name }}</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="{{ url('/') }}">Home</a></p>

                @if ($product->category)
                    @if ($product->category->parentCategory)
                        <p class="m-0 px-2">-</p>
                        <p class="m-0">
                            <a href="{{ url($product->category->parentCategory->url) }}">
                                {{ $product->category->parentCategory->name }}
                            </a>
                        </p>
                    @endif
                    <p class="m-0 px-2">-</p>
                    <p class="m-0">
                        <a href="{{ url($product->category->url) }}">{{ $product->category->name }}</a>
                    </p>
                @endif
                <p class="m-0 px-2">-</p>
                <p class="m-0">{{ $product->product_name }}</p>
            </div>
        </div>
    </div>

    <div class="container-fluid py-5">
        <div class="row px-xl-5">
            <div class="col-lg-5 pb-5">
                <div id="product-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner border">
                        @php
                            $images = [];
                            if ($product->main_image) {
                                $images[] = $product->main_image;
                            }
                            foreach ($product->product_images as $imageObject) {
                                $images[] = $imageObject->image;
                            }
                            $approvedReviews = $product->reviews()->where('status', 1);
                            $approvedCount = $approvedReviews->count();
                            $averageRating = $approvedCount ? round($approvedReviews->avg('rating'), 1) : 0;
                        @endphp

                        @if (!empty($images))
                            @foreach ($images as $key => $img)
                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                    <div class="img-magnifier-container">
                                        <img id="myimage-{{ $key }}" class="w-100 h-100"
                                            src="{{ asset('front/images/products/' . $img) }}"
                                            alt="{{ $product->product_name }}">
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="carousel-item active">
                                <div class="img-magnifier-container">
                                    <img id="myimage-placeholder" class="w-100 h-100"
                                        src="{{ asset('front/images/products/no_image.jpg') }}"
                                        alt="No hay imagen disponible">
                                </div>
                            </div>
                        @endif

                        @if (!empty($product->product_video))
                            <div class="carousel-item">
                                <video class="w-100 h-100" controls>
                                    <source src="{{ asset('front/videos/products/' . $product->product_video) }}"
                                        type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        @endif
                    </div>

                    @if (count($images) > 1)
                        <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                            <i class="fa fa-2x fa-angle-left text-dark"></i>
                        </a>
                        <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                            <i class="fa fa-2x fa-angle-right text-dark"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-lg-7 pb-5">
                <form id="addToCart" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <h3 class="font-weight-semi-bold">{{ $product->product_name }}</h3>

                    <div class="d-flex mb-3 align-items-center">
                        <div class="product-starts text-primary mr-2">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= floor($averageRating))
                                    <small class="fas fa-star"></small>
                                @elseif($i == ceil($averageRating) && $averageRating - floor($averageRating) >= 0.5)
                                    <small class="fas fa-star-half-alt"></small>
                                @else
                                    <small class="far fa-star"></small>
                                @endif
                            @endfor
                        </div>
                        <small class="pt-1">({{ $approvedCount }} Reviews)</small>
                    </div>

                    <h3 class="font-weight-semi-bold mb-4 getAttributePrice">
                        @if (!empty($pricing['has_discount']) && $pricing['has_discount'])
                            <span class="text-danger final_price">{!! formatCurrency($pricing['final_price']) !!}</span>
                            <del class="text-muted original_price">{!! formatCurrency($pricing['base_price']) !!}</del>
                        @else
                            <span class="final_price">{!! formatCurrency($pricing['base_price']) !!}</span>
                        @endif
                    </h3>

                    @if (!empty($product->description))
                        <p class="mb-4">{{ $product->description }}</p>
                    @endif

                    @if ($product->attributes->count() > 0)
                        <div class="d-flex mb-3 align-items-center">
                            <p class="text-dark font-weight-medium mb-0 mr-3">Sizes:</p>
                            @foreach ($product->attributes as $looAttr)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input getPrice"
                                        id="size{{ $looAttr->id }}" name="size" value="{{ $looAttr->size }}"
                                        data-attrid="{{ $looAttr->id }}" data-productid="{{ $product->id }}"
                                        {{ $pricing['preselected_size'] === $looAttr->size ? 'checked' : ($loop->first ? 'checked' : '') }}>
                                    <label class="custom-control-label" for="size{{ $looAttr->id }}">
                                        {{ $looAttr->size }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Colors --}}
                    @if ($product->group_products->count() > 0)
                        <div class="d-flex mb-3 align-items-center">
                            <p class="text-dark font-weight-medium mb-0 mr-3">Colors:</p>
                            @foreach ($product->group_products as $gp)
                                @php
                                    $color = strtolower($gp->family_color);
                                    $title = ucfirst($gp->family_color);
                                    $customBg =
                                        $color === 'white' ? 'background-color: #fff;' : "background-color: {$color};";
                                @endphp

                                @if ($gp->id === $product->id)
                                    <span class="color-swatch active" style="{{ $customBg }}"
                                        title="{{ $title }}"></span>
                                @else
                                    <a href="{{ route('product.detail', ['product_url' => $gp->product_url]) }}"
                                        class="color-swatch" style="{{ $customBg }}" title="{{ $title }}"></a>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if ($product->attributes->count() > 0)
                        <div class="d-flex align-items-center mb-4 pt-2">
                            <div class="input-group quantity mr-3" style="width: 130px;">
                                <div class="input-group-btn">
                                    <button type="button" class="btn btn-primary btn-minus">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </div>
                                <input type="text" name="product_qty" class="form-control bg-secondary text-center"
                                    value="1" min="1" max="99">
                                <div class="input-group-btn">
                                    <button type="button" class="btn btn-primary btn-plus">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary px-3 addToCart"
                                data-product-id="{{ $product->id }}" data-url="{{ route('cart.store') }}">
                                <i class="fa fa-shopping-cart mr-1"></i> Add To Cart
                            </button>
                        </div>
                        <div id="cart-message" class="mt-2"></div>
                    @else
                        <p class="text-danger">This Product is not available for purchase.</p>
                    @endif
                </form>

                <div class="d-flex mt-2">
                    <p class="text-dark font-weight-medium mb-0 mr-2">Share on:</p>
                    <div class="d-flex pt-2">
                        <a class="text-dark px-2" href=""><i class="fab fa-facebook"></i></a>
                        <a class="text-dark px-2" href=""><i class="fab fa-twitter"></i></a>
                        <a class="text-dark px-2" href=""><i class="fab fa-linkedin-in"></i></a>
                        <a class="text-dark px-2" href=""><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row px-xl-5">
            <div class="col">
                <div class="nav nav-tabs justify-content-center border-secondary mb-4">
                    <a class="nav-item nav-link active" data-toggle="tab" href="#tab-pane-1">Description</a>
                    <a class="nav-item nav-link" data-toggle="tab" href="#tab-pane-2">Wash Care</a>
                    <a class="nav-item nav-link" data-toggle="tab" href="#tab-pane-3">Reviews ({{ $approvedCount }})</a>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tab-pane-1">
                        <p class="mb-4">{{ $product->description ?? 'No description available.' }}</p>
                    </div>

                    <div class="tab-pane fade" id="tab-pane-2">
                        <p class="mb-4">{{ $product->wash_care ?? 'No wash care info available.' }}</p>
                    </div>

                    <div class="tab-pane fade" id="tab-pane-3">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="mb-4">{{ $approvedCount }} review(s) for "{{ $product->product_name }}"</h4>
                                @php
                                    $approvedReviewsList = $product->reviews()->latest()->get();
                                @endphp
                                @forelse ($approvedReviewsList as $review)
                                    <div class="media mb-4">
                                        <img src="{{ $review->user && $review->user->avatar
                                            ? asset('storage/' . $review->user->avatar)
                                            : asset('front/images/default_user.jpg') }}"
                                            class="img-fluid mr-3 mt-1" style="width: 45px;" alt="User Image">
                                        <div class="media-body">
                                            <h6>{{ $review->user->name ?? 'Guest' }}<small> -
                                                    <i>{{ $review->created_at->format('d M Y') }}</i></small></h6>
                                            <div class="text-primary mb-2">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= $review->rating)
                                                        <i class="fas fa-star"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <p>{{ $review->review }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted">No reviews yet. Be the first to review this product</p>
                                @endforelse
                            </div>

                            <div class="col-md-6">
                                <h4 class="mb-4">Leave a review</h4>
                                <small>Your email address will not be published. Required fields are marked *</small>

                                {{-- Flash messages --}}
                                @if (session('success_message'))
                                    <div class="alert alert-success mt-3">
                                        {{ session('success_message') }}
                                    </div>
                                @endif
                                @if (session('error_message'))
                                    <div class="alert alert-danger mt-3">
                                        {{ session('error_message') }}
                                    </div>
                                @endif

                                @auth
                                    @php
                                        $hasReviewed = $product
                                            ->reviews()
                                            ->where('user_id', auth()->id())
                                            ->exists();
                                    @endphp
                                    @if ($hasReviewed)
                                        <div class="alert alert-info mt-3">
                                            You have already submitted a review for this product. Thank you!
                                        </div>
                                    @else
                                        <div class="d-flex my-3">
                                            <p class="mb-0 mr-2">Your Rating*:</p>
                                            <div id="star-rating" class="text-primary star-rating" style="font-size: 20px;">
                                                <i class="far fa-star" data-value="1"></i>
                                                <i class="far fa-star" data-value="2"></i>
                                                <i class="far fa-star" data-value="3"></i>
                                                <i class="far fa-star" data-value="4"></i>
                                                <i class="far fa-star" data-value="5"></i>
                                            </div>
                                        </div>
                                        <form action="{{ route('product.review.store') }}" id="reviewForm" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="rating" id="rating-input" value="0">

                                            <div class="form-group">
                                                <label for="name">Your Name *</label>
                                                <input type="text" class="form-control" id="name"
                                                    value="{{ auth()->user()->name }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="email">Your Email *</label>
                                                <input type="email" class="form-control" id="email"
                                                    value="{{ auth()->user()->email }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="review_text">Your Review *</label>
                                                <textarea class="form-control" id="review_text" name="review" rows="4" required></textarea>
                                            </div>

                                            <!-- Contenedor para mensajes -->
                                            <div id="review-message-container" class="mt-3"></div>

                                            <div class="form-group mb-0">
                                                <button type="submit" class="btn btn-primary px-3">Leave Your Review</button>
                                            </div>
                                        </form>

                                        <script>
                                            document.addEventListener('DOMContentLoaded', function() {
                                                const reviewForm = document.getElementById('reviewForm');
                                                const messageContainer = document.getElementById('review-message-container');
                                                const ratingInput = document.getElementById('rating-input');
                                                const reviewText = document.getElementById('review_text');
                                                const submitBtn = reviewForm.querySelector('button[type="submit"]');

                                                // Variable para controlar si ya mostramos un mensaje
                                                let hasShownRatingError = false;

                                                // Función para mostrar mensaje en línea
                                                function showMessage(message, type) {
                                                    // Solo mostrar un mensaje a la vez
                                                    messageContainer.innerHTML = '';

                                                    const messageClass = type === 'success' ? 'alert alert-success' : 'alert alert-danger';

                                                    messageContainer.innerHTML = `
            <div class="${messageClass} alert-dismissible fade show">
                <strong>${type === 'success' ? '✓ ' : '⚠ '}</strong>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

                                                    // Auto-remover después de 8 segundos para éxito
                                                    if (type === 'success') {
                                                        setTimeout(() => {
                                                            messageContainer.innerHTML = '';
                                                        }, 8000);
                                                    }

                                                    // Para errores, resetear la bandera después de 3 segundos
                                                    if (type === 'error') {
                                                        setTimeout(() => {
                                                            hasShownRatingError = false;
                                                        }, 3000);
                                                    }
                                                }

                                                // Manejar envío del formulario
                                                reviewForm.addEventListener('submit', function(e) {
                                                    e.preventDefault();
                                                    e.stopPropagation(); // Prevenir que otros event listeners se ejecuten

                                                    // Resetear bandera
                                                    hasShownRatingError = false;

                                                    // Validar calificación - SOLO UNA VEZ
                                                    const currentRating = parseInt(ratingInput.value);
                                                    if (!currentRating || currentRating === 0) {
                                                        if (!hasShownRatingError) {
                                                            showMessage("Please select a rating before submitting.", "error");
                                                            hasShownRatingError = true;
                                                        }
                                                        return false;
                                                    }

                                                    // Validar review
                                                    if (!reviewText.value.trim()) {
                                                        showMessage("Please write your review before submitting.", "error");
                                                        return false;
                                                    }

                                                    // Mostrar loading
                                                    const originalText = submitBtn.innerHTML;
                                                    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Submitting...';
                                                    submitBtn.disabled = true;

                                                    // Enviar via AJAX
                                                    fetch(reviewForm.action, {
                                                            method: 'POST',
                                                            headers: {
                                                                'Content-Type': 'application/x-www-form-urlencoded',
                                                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                                                    .getAttribute('content'),
                                                                'X-Requested-With': 'XMLHttpRequest'
                                                            },
                                                            body: new URLSearchParams(new FormData(reviewForm))
                                                        })
                                                        .then(response => response.json())
                                                        .then(data => {
                                                            if (data.status === "success") {
                                                                showMessage("Thank you for your rating and review!", "success");
                                                                // Resetear formulario
                                                                reviewForm.reset();
                                                                ratingInput.value = "0";
                                                                // Resetear estrellas visualmente si es necesario
                                                                resetStars();
                                                            } else {
                                                                showMessage(data.message, "error");
                                                            }
                                                        })
                                                        .catch(error => {
                                                            console.error('Error:', error);
                                                            showMessage("An error occurred while submitting your review.", "error");
                                                        })
                                                        .finally(() => {
                                                            // Restaurar botón
                                                            submitBtn.innerHTML = originalText;
                                                            submitBtn.disabled = false;
                                                        });
                                                });

                                                // Función para resetear estrellas visualmente
                                                function resetStars() {
                                                    // Si tienes estrellas visuales, resetea su apariencia aquí
                                                    const stars = document.querySelectorAll('.fa-star, .star');
                                                    stars.forEach(star => {
                                                        star.classList.remove('fas', 'active');
                                                        star.classList.add('far');
                                                    });
                                                }

                                                // También asegúrate de que cuando el usuario seleccione una estrella, 
                                                // se actualice el valor correctamente
                                                document.addEventListener('click', function(e) {
                                                    if (e.target.classList.contains('fa-star') || e.target.classList.contains('star')) {
                                                        // Esto asegura que el sistema de estrellas esté funcionando
                                                        console.log('Star clicked, rating should be set');
                                                    }
                                                });
                                            });
                                        </script>
                                    @endif
                                @else
                                    <div class="alert alert-warning mt-3">
                                        Please <a href="{{ route('user.login') }}">login</a> to submit a review.
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid py-5">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">You May Also Like</span></h2>
        </div>
        <div class="row px-xl-5">
            <div class="col">
                <div class="row px-xl-5">
                    @foreach ($product->similar_products as $similar)
                        @php
                            $fallbackImage = asset('front/images/products/no_image.png');
                            $image = '';

                            if (!empty($similar->main_image)) {
                                $image = asset('product-image/medium/' . $similar->main_image);
                            } elseif (!empty($similar->product_images[0]['image'])) {
                                $image = asset('product-image/medium/' . $similar->product_images[0]['image']);
                            } else {
                                $image = $fallbackImage;
                            }
                        @endphp
                        <div class="col-lg-4 col-md-6 col-sm-12 pb-1">
                            <div class="card product-item border-0 mb-4">
                                <div
                                    class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                                    <a href="{{ url('product/' . $similar->product_url) }}">
                                        <img class="img-fluid w-100" src="{{ $image }}"
                                            alt="{{ $similar->product_name }}">
                                    </a>
                                </div>
                                <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                                    <h6 class="text-truncate mb-3">{{ $similar->product_name }}</h6>
                                    <div class="d-flex justify-content-center">
                                        <h6>${{ $similar->final_price ?? $similar->product_price }}</h6>
                                        @if (!empty($similar->product_discount) && $similar->product_discount > 0)
                                            <h6 class="text-muted ml-2">
                                                <del>${{ $similar->product_price }}</del>
                                            </h6>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer d-flex justify-content-between bg-light border">
                                    <a href="{{ url('product/' . $similar->product_url) }}"
                                        class="btn btn-sm text-dark p-0">
                                        <i class="fas fa-eye text-primary mr-1"></i>View Detail
                                    </a>
                                    <a href="{{ url('product/' . $similar->product_url) }}"
                                        class="btn btn-sm text-dark p-0 addToCartBtn" data-id="{{ $similar->id }}">
                                        <i class="fas fa-shopping-cart text-primary mr-1"></i>Add To Cart
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function replaceFragments(resp) {
            if (resp.items_html !== undefined) {
                $("#cart-items-body").html(resp.items_html);
            }
            if (resp.summary_html !== undefined) {
                $("#cart-summary-container").html(resp.summary_html);
            }
            if (resp.totalCartItems !== undefined) {
                $('.totalCartItems').html(resp.totalCartItems);
            }
        }

        $(document).ready(function() {
            console.log('Document ready loaded');

            // Botones de cantidad
            $('.btn-plus').on('click', function() {
                let $input = $('input[name="product_qty"]');
                let qty = parseInt($input.val());
                if (qty < 99) {
                    $input.val(qty + 1);
                }
            });

            $('.btn-minus').on('click', function() {
                let $input = $('input[name="product_qty"]');
                let qty = parseInt($input.val());
                if (qty > 1) {
                    $input.val(qty - 1);
                }
            });

            // Agregar al carrito
            $('.addToCart').on('click', function(e) {
                e.preventDefault();

                $('#cart-message').removeClass('text-success text-danger').html('');

                let $btn = $(this);
                let productId = $btn.data('product-id');
                let url = $btn.data('url');
                let size = $('input[name="size"]:checked').val();
                let qty = parseInt($('input[name="product_qty"]').val());
                let token = $('meta[name="csrf-token"]').attr('content');

                if (!size) {
                    $('#cart-message')
                        .addClass('text-danger')
                        .html('Please select a size');
                    return;
                }

                $btn.prop('disabled', true)
                    .html('<i class="fa fa-spinner fa-spin"></i> Adding...');

                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    data: {
                        product_id: productId,
                        size: size,
                        qty: qty
                    },
                    success: function(response) {
                        console.log('Response:', response);
                        if (response.status) {
                            $('#cart-message')
                                .removeClass('text-danger')
                                .addClass('text-success')
                                .html(response.message + ' <a href="/cart">View Cart</a>');
                            replaceFragments(response);
                        } else {
                            $('#cart-message')
                                .removeClass('text-success')
                                .addClass('text-danger')
                                .html(response.message || 'Error adding to cart');
                            // If server returns max_qty, show stock warning and set qty to max
                            if (response.max_qty !== undefined && response.message && response.message.includes('not available')) {
                                $('#cart-message').append(`<div class="mt-2 text-muted">Maximum available quantity: ${response.max_qty}</div>`);
                                $('input[name="product_qty"]').val(response.max_qty);
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error details:', {
                            status: status,
                            error: error,
                            response: xhr.responseText
                        });
                        $('#cart-message')
                            .removeClass('text-success')
                            .addClass('text-danger')
                            .html('Error adding to cart: ' + (xhr.responseJSON?.message ||
                                'Unknown error'));
                    },
                    complete: function() {
                        $btn.prop('disabled', false)
                            .html('<i class="fa fa-shopping-cart mr-1"></i> Add To Cart');
                    }
                });
            });

            // Star rating functionality
            $('#star-rating i').on('click', function() {
                const rating = $(this).data('value');
                $('#rating-input').val(rating);

                $('#star-rating i').each(function() {
                    if ($(this).data('value') <= rating) {
                        $(this).removeClass('far').addClass('fas');
                    } else {
                        $(this).removeClass('fas').addClass('far');
                    }
                });
            });

            $('#star-rating i').on('mouseenter', function() {
                const rating = $(this).data('value');
                $('#star-rating i').each(function() {
                    if ($(this).data('value') <= rating) {
                        $(this).removeClass('far').addClass('fas');
                    } else {
                        $(this).removeClass('fas').addClass('far');
                    }
                });
            }).on('mouseleave', function() {
                const currentRating = $('#rating-input').val();
                $('#star-rating i').each(function() {
                    if ($(this).data('value') <= currentRating) {
                        $(this).removeClass('far').addClass('fas');
                    } else {
                        $(this).removeClass('fas').addClass('far');
                    }
                });
            });
        });
    </script>
@endpush
