@extends('front.layout.layout')
@section('content')
    <div class="container-fluid pt-2">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Reset Password</span></h2>
        </div>

        <div class="row px-xl-5 justify-content-center">
            <div class="col-lg-5 mb-5">
                <div class="contact-form">
                    <div id="resetSuccess"></div>
                    <div id="resetErrors"></div>

                    <form action="{{ route('user.password.reset.post') }}" method="POST" name="resetForm" id="resetForm">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token ?? request()->token }}">
                        <input type="hidden" name="email" value="{{ $email ?? request()->email }}">

                        <div class="control-group mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="emailDisplay"
                                value="{{ $email ?? request()->email }}" disabled>
                        </div>

                        <div class="control-group mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control" name="password" id="password"
                                placeholder="Enter your new password" required>
                            <p class="help-block text-danger" data-error-for="password"></p>
                        </div>

                        <!-- ESTE CAMPO ES EL QUE FALTA -->
                        <div class="control-group mb-3">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="password_confirmation"
                                id="password_confirmation" placeholder="Confirm your new password" required>
                            <p class="help-block text-danger" data-error-for="password_confirmation"></p>
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-primary py-2 px-4" type="submit" id="resetButton">
                                Reset Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const button = document.getElementById('resetButton');

            // Clear previous errors
            document.querySelectorAll('.help-block.text-danger').forEach(el => {
                el.textContent = '';
            });
            document.getElementById('resetErrors').innerHTML = '';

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
                        document.getElementById('resetSuccess').innerHTML = `
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;

                        if (data.redirect) {
                            setTimeout(() => {
                                window.location.href = data.redirect;
                            }, 2000);
                        }
                    } else {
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
                });
        });
    </script>
@endpush
