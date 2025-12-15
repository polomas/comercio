<!-- Back to Top -->
<a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('front/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('front/lib/owlcarousel/owl.carousel.min.js') }}"></script>

<!-- Contact Javascript File -->
<script src="{{ asset('front/mail/jqBootstrapValidation.min.js') }}"></script>
<script src="{{ asset('front/mail/contact.js') }}"></script>

<!-- ✅ DEFINIR isLoggedIn ANTES de custom.js -->
<script>
    window.isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
</script>

<!-- Template Javascript -->
<script src="{{ asset('front/js/main.js') }}"></script>
<script src="{{ asset('front/js/custom.js') }}"></script>
{{-- <script src="{{ asset('front/js/checkou') }}"></script> --}}
<script src="{{ asset('front/js/filters.js') }}"></script>
