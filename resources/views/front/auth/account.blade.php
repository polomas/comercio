@extends('front.layout.layout')
@section('content')
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px;">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">My Account</h1>
            <div class="d-inline-flex">
                <p class="mb-0"><a href="{{ url('/') }}">Home</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">My Account</p>
            </div>
        </div>
    </div>

    <div class="container-fluid pt-2">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Update Account Details</span></h2>
        </div>
        <div class="row px-xl-5 justify-content-center">
            <div class="col-lg-8 mb-5">
                <div class="contact-form">
                    <div id="accountSuccess" class="alert alert-success" style="display:none;"></div>
                    <form name="accountForm" id="accountForm" action="{{ route('user.account.update') }}" method="POST"
                        novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Personal Information -->
                        <h5 class="mb-3 border-bottom pb-2">Personal Information</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="control-group">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                        value="{{ old('name', $user->name) }}" required>
                                    <p class="help-block text-danger" data-error-for="name"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="control-group">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                        value="{{ old('email', $user->email) }}" readonly
                                        style="background-color: #f8f9fa;">
                                    <small class="form-text text-muted">Email cannot be changed</small>
                                    <p class="help-block text-danger" data-error-for="email"></p>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="control-group">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" name="phone" id="phone"
                                        value="{{ old('phone', $user->phone) }}">
                                    <p class="help-block text-danger" data-error-for="phone"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="control-group">
                                    <label class="form-label">Company</label>
                                    <input type="text" class="form-control" name="company" id="company"
                                        value="{{ old('company', $user->company) }}">
                                    <p class="help-block text-danger" data-error-for="company"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <h5 class="mb-3 mt-4 border-bottom pb-2">Address Information</h5>
                        <div class="control-group mb-3">
                            <label class="form-label">Address Line 1</label>
                            <input type="text" class="form-control" name="address_line_1" id="address_line_1"
                                value="{{ old('address_line_1', $user->address_line_1) }}">
                            <p class="help-block text-danger" data-error-for="address_line_1"></p>
                        </div>

                        <div class="control-group mb-3">
                            <label class="form-label">Address Line 2</label>
                            <input type="text" class="form-control" name="address_line_2" id="address_line_2"
                                value="{{ old('address_line_2', $user->address_line_2) }}">
                            <p class="help-block text-danger" data-error-for="address_line_2"></p>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="control-group">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="city" id="city"
                                        value="{{ old('city', $user->city) }}">
                                    <p class="help-block text-danger" data-error-for="city"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="control-group">
                                    <label class="form-label">Province</label>
                                    <input type="text" class="form-control" name="province" id="province"
                                        value="{{ old('province', $user->province) }}">
                                    <p class="help-block text-danger" data-error-for="province"></p>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="control-group">
                                    <label class="form-label">Country</label>
                                    <select class="form-control" name="country" id="country">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->name }}"
                                                {{ old('country', $user->country) == $country->name ? 'selected' : '' }}>
                                                {{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="help-block text-danger" data-error-for="country"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="control-group">
                                    <label class="form-label">Postcode</label>
                                    <input type="text" class="form-control" name="postcode" id="postcode"
                                        value="{{ old('postcode', $user->postcode) }}">
                                    <p class="help-block text-danger" data-error-for="postcode"></p>
                                </div>
                            </div>
                        </div>

                        <!-- County Field with Dynamic Behavior -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="control-group" id="countySelectGroup"
                                    style="{{ old('country', $user->country) == 'United Kingdom' ? '' : 'display:none;' }}">
                                    <label class="form-label">County (UK)</label>
                                    <select class="form-control" name="county" id="county">
                                        <option value="">Select County</option>
                                        @foreach ($ukStates as $state)
                                            <option value="{{ $state->name }}"
                                                {{ old('county', $user->county) == $state->name ? 'selected' : '' }}>
                                                {{ $state->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="help-block text-danger" data-error-for="county"></p>
                                </div>

                                <div class="control-group" id="countyTextGroup"
                                    style="{{ old('country', $user->country) != 'United Kingdom' ? '' : 'display:none;' }}">
                                    <label class="form-label">County/Parish</label>
                                    <input type="text" class="form-control" name="county_text" id="county_text"
                                        value="{{ old('county_text', $user->county) }}">
                                    <p class="help-block text-danger" data-error-for="county_text"></p>
                                </div>
                            </div>
                        </div>

                        <div class="control-group mt-4">
                            <button class="btn btn-primary py-2 px-4" type="submit" id="updateButton">
                                Update Account
                            </button>
                            <a href="{{ route('user.account') }}" class="btn btn-secondary py-2 px-4 ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('accountForm');
            const alertDiv = document.getElementById('accountSuccess');
            const updateButton = document.getElementById('updateButton');
            const postcodeInput = document.getElementById('postcode');
            const cityInput = document.getElementById('city');
            const countyInput = document.getElementById('county');
            const countyTextInput = document.getElementById('county_text');
            const countrySelect = document.getElementById('country');

            // ========== ALERT FUNCTIONALITY ==========
            // Función para mostrar alerta
            function showAlert(message, type = 'success') {
                alertDiv.textContent = message;
                alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
                alertDiv.style.display = 'block';

                // Scroll suave hasta la alerta
                alertDiv.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

                // Auto-ocultar después de 5 segundos
                setTimeout(() => {
                    alertDiv.style.display = 'none';
                }, 5000);
            }

            // Manejar el envío del formulario
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const originalText = updateButton.innerHTML;
                updateButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating...';
                updateButton.disabled = true;

                // Limpiar errores previos
                document.querySelectorAll('.help-block.text-danger').forEach(el => {
                    el.textContent = '';
                });

                fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: new FormData(this)
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);

                        if (data.success) {
                            showAlert(data.message || 'Account updated successfully!');
                        } else {
                            if (data.errors) {
                                Object.keys(data.errors).forEach(field => {
                                    const errorElement = document.querySelector(
                                        `[data-error-for="${field}"]`);
                                    if (errorElement) {
                                        errorElement.textContent = data.errors[field][0];
                                    }
                                });
                                showAlert('Please fix the errors above.', 'danger');
                            } else {
                                showAlert(data.message || 'Error updating account.', 'danger');
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('Error updating account. Please try again.', 'danger');
                    })
                    .finally(() => {
                        updateButton.innerHTML = originalText;
                        updateButton.disabled = false;
                    });
            });

            // ========== POSTCODE FUNCTIONALITY ==========
            // Función para limpiar y formatear el postcode
            function cleanPostcode(postcode) {
                return postcode.toUpperCase().replace(/\s+/g, '').trim();
            }

            // Función para buscar el código postal
            async function lookupPostcode(postcode) {
                if (!postcode || postcode.length < 3) return;

                const cleanPostcodeValue = cleanPostcode(postcode);

                try {
                    // Mostrar loading
                    postcodeInput.classList.add('loading');

                    // CORRECCIÓN: Usar postcode limpio sin encodeURIComponent extra
                    const response = await fetch(`/user/postcode-lookup/${cleanPostcodeValue}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    if (data.success) {
                        // Autocompletar ciudad
                        if (data.city && cityInput) {
                            cityInput.value = data.city;
                        }

                        // Autocompletar condado
                        if (data.county) {
                            if (countrySelect && countrySelect.value === 'United Kingdom') {
                                if (countyInput) {
                                    countyInput.value = data.county;

                                    // Si no encuentra una opción exacta, buscar la más cercana
                                    const optionExists = Array.from(countyInput.options).some(option =>
                                        option.value === data.county
                                    );
                                    if (!optionExists) {
                                        // Agregar la opción si no existe
                                        const newOption = new Option(data.county, data.county);
                                        countyInput.add(newOption);
                                        countyInput.value = data.county;
                                    }
                                }
                            } else {
                                if (countyTextInput) {
                                    countyTextInput.value = data.county;
                                }
                            }
                        }

                        // Si el país es UK, establecerlo automáticamente
                        if (data.country && data.country.toLowerCase().includes('uk') && countrySelect) {
                            countrySelect.value = 'United Kingdom';
                            countrySelect.dispatchEvent(new Event('change'));
                        }

                        showMessage('Address details auto-filled successfully!', 'success');
                    } else {
                        showMessage('Postcode not found. Please check and try again.', 'warning');
                    }
                } catch (error) {
                    console.error('Postcode lookup error:', error);
                    showMessage('Error looking up postcode. Please try again.', 'error');
                } finally {
                    postcodeInput.classList.remove('loading');
                }
            }

            // Función para mostrar mensajes del postcode
            function showMessage(message, type) {
                // Crear elemento de mensaje temporal
                const messageDiv = document.createElement('div');
                messageDiv.className =
                    `alert alert-${type === 'error' ? 'danger' : type === 'warning' ? 'warning' : 'success'} alert-dismissible fade show`;
                messageDiv.innerHTML = `
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            `;

                // Insertar después del campo postcode
                const postcodeGroup = postcodeInput.closest('.control-group');
                const existingAlert = postcodeGroup.querySelector('.alert');
                if (existingAlert) {
                    existingAlert.remove();
                }
                postcodeGroup.appendChild(messageDiv);

                // Auto-remover después de 5 segundos
                setTimeout(() => {
                    if (messageDiv.parentNode) {
                        messageDiv.remove();
                    }
                }, 5000);
            }

            // Event listener para el postcode
            let postcodeTimeout;
            postcodeInput.addEventListener('input', function() {
                clearTimeout(postcodeTimeout);
                const postcode = this.value.trim();

                if (postcode.length >= 5) { // Solo buscar con postcodes más completos
                    postcodeTimeout = setTimeout(() => {
                        lookupPostcode(postcode);
                    }, 800);
                }
            });

            // También buscar cuando el campo pierde el foco
            postcodeInput.addEventListener('blur', function() {
                const postcode = this.value.trim();
                if (postcode.length >= 5) {
                    lookupPostcode(postcode);
                }
            });

            // Prevenir el envío del formulario con Enter en el campo postcode
            postcodeInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const postcode = this.value.trim();
                    if (postcode.length >= 5) {
                        lookupPostcode(postcode);
                    }
                }
            });
        });
    </script>

    <style>
        .loading {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23333' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px 16px;
            padding-right: 35px;
            border-color: #007bff;
        }

        .fa-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
@endpush
