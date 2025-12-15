@extends('front.layout.layout')
@section('content')
    <!-- Carousel Start -->
    <div class="container-fluid pt-2">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Forgot Password</span></h2>
        </div>

        <div class="row px-xl-5 justify-content-center">
            <div class="col-lg-5 mb-5">
                <div class="contact-form">
                    <div id="forgotSuccess"></div>
                    <form action="{{ route('user.password.forgot.post') }}" method="POST" name="forgotForm" id="forgotForm">
                        @csrf
                        <div class="control-group mb-3">
                            <input type="email" class="form-control" name="email" id="forgotEmail"
                                placeholder="Enter your account Email" required>
                            <p class="help-block text-danger" data-error-for="email"></p>
                        </div>

                        <div>
                            <button class="btn btn-primary py-2 px-4" type="submit" id="forgotButton">
                                <span id="forgotButtonText">Send Reset Link</span>
                                <div id="forgotSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </button>
                        </div>
                    </form>
                    <p class="mt-3">
                        <a href="{{ route('user.login') }}">Back to Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->
@endsection

@push('scripts')
    <script>
        document.getElementById('forgotForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const button = document.getElementById('forgotButton');
            const buttonText = document.getElementById('forgotButtonText');
            const spinner = document.getElementById('forgotSpinner');

            // Show loading state
            button.disabled = true;
            buttonText.textContent = 'Sending...';
            spinner.classList.remove('d-none');

            // Clear previous messages
            document.getElementById('forgotSuccess').innerHTML = '';
            document.querySelectorAll('.help-block.text-danger').forEach(el => {
                el.textContent = '';
            });

            // Submit form via AJAX
            fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: new FormData(this)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        document.getElementById('forgotSuccess').innerHTML = `
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;

                        // Clear form
                        document.getElementById('forgotForm').reset();
                    } else {
                        // Show errors
                        if (data.errors) {
                            for (const [field, messages] of Object.entries(data.errors)) {
                                const errorElement = document.querySelector(`[data-error-for="${field}"]`);
                                if (errorElement) {
                                    errorElement.textContent = messages[0];
                                }
                            }
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('forgotSuccess').innerHTML = `
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                An unexpected error occurred. Please try again.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
                })
                .finally(() => {
                    // Reset button state
                    button.disabled = false;
                    buttonText.textContent = 'Send Reset Link';
                    spinner.classList.add('d-none');
                });
        });
    </script>
@endpush
