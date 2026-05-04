@extends('layouts.auth')

@section('title', 'Login')

@push('styles')
    <style>
        .bg-login-image {
            background: #f8f9fc url("{{ asset('img/undraw_profile.svg') }}") center / 65% no-repeat;
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Login User</h1>
                                    </div>

                                    <div id="login-alert" class="alert d-none" role="alert"></div>

                                    <form id="login-form" class="user" autocomplete="off">
                                        <div class="form-group">
                                            <input type="email" name="email" class="form-control form-control-user" placeholder="Email" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control form-control-user" placeholder="Password" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Login
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            const $form = $('#login-form');
            const $alert = $('#login-alert');
            const $button = $form.find('button[type="submit"]');

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            function showAlert(type, message) {
                $alert
                    .removeClass('d-none alert-success alert-danger')
                    .addClass('alert-' + type)
                    .text(message);
            }

            $form.on('submit', function (event) {
                event.preventDefault();

                $alert.addClass('d-none').removeClass('alert-success alert-danger').text('');
                $button.prop('disabled', true).text('Memproses...');

                $.ajax({
                    url: '{{ route('login.process') }}',
                    method: 'POST',
                    data: $form.serialize(),
                    dataType: 'json',
                    success: function (response) {
                        showAlert('success', response.message || 'Login berhasil.');
                        window.location.href = response.redirect;
                    },
                    error: function (xhr) {
                        let message = 'Login gagal. Periksa email dan password.';
                        const response = xhr.responseJSON || {};

                        if (response.errors) {
                            const firstField = Object.keys(response.errors)[0];
                            message = response.errors[firstField][0];
                        } else if (response.message) {
                            message = response.message;
                        }

                        showAlert('danger', message);
                    },
                    complete: function () {
                        $button.prop('disabled', false).text('Login');
                    }
                });
            });
        });
    </script>
@endpush
