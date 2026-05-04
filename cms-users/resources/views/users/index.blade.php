@extends('layouts.dashboard')

@section('title', 'List User')
@section('page_title', 'List User')

@push('styles')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h2 class="h3 mb-0 text-gray-800">Data User Terdaftar</h2>
        <button type="button" id="btn-add-user" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i>
            Tambah User
        </button>
    </div>

    <div id="user-alert" class="alert d-none" role="alert"></div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary">Tabel User</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="users-table" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Nama</th>
                            <th>Image</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="user-modal" tabindex="-1" role="dialog" aria-labelledby="user-modal-title" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="user-form" enctype="multipart/form-data" autocomplete="off">
                    <div class="modal-header">
                        <h5 class="modal-title" id="user-modal-title">Tambah User</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">x</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="user_id">

                        <div class="form-group">
                            <label for="name">Nama</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                            <small class="invalid-feedback d-block" data-error="name"></small>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                            <small class="invalid-feedback d-block" data-error="email"></small>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control">
                            <small class="text-muted">Wajib diisi saat tambah user. Kosongkan saat edit jika tidak ingin mengganti password.</small>
                            <small class="invalid-feedback d-block" data-error="password"></small>
                        </div>

                        <div class="form-group">
                            <label for="profile_image">Image Profile</label>
                            <input type="file" name="profile_image" id="profile_image" class="form-control-file" accept="image/*">
                            <small class="invalid-feedback d-block" data-error="profile_image"></small>
                        </div>

                        <div id="image-preview-wrapper" class="d-none">
                            <img id="image-preview" src="" alt="Preview image profile" width="200" height="200" class="img-thumbnail" style="object-fit: cover;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script>
        $(function () {
            const $modal = $('#user-modal');
            const $form = $('#user-form');
            const $alert = $('#user-alert');
            const $password = $('#password');
            const $imagePreviewWrapper = $('#image-preview-wrapper');
            const $imagePreview = $('#image-preview');
            const usersUrl = '{{ url('/users') }}';

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            const table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                lengthMenu: [10],
                ajax: '{{ route('users.data') }}',
                columns: [
                    { data: 'email', name: 'email' },
                    { data: 'name', name: 'name' },
                    { data: 'image', name: 'profile_image', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(difilter dari _MAX_ data)',
                    loadingRecords: 'Memuat...',
                    processing: 'Memproses...',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });

            function showAlert(type, message) {
                $alert
                    .removeClass('d-none alert-success alert-danger')
                    .addClass('alert-' + type)
                    .text(message);
            }

            function clearAlert() {
                $alert.addClass('d-none').removeClass('alert-success alert-danger').text('');
            }

            function clearErrors() {
                $('[data-error]').text('');
                $form.find('.is-invalid').removeClass('is-invalid');
            }

            function showErrors(errors) {
                clearErrors();

                $.each(errors, function (field, messages) {
                    $('[data-error="' + field + '"]').text(messages[0]);
                    $('[name="' + field + '"]').addClass('is-invalid');
                });
            }

            function resetForm() {
                $form[0].reset();
                $('#user_id').val('');
                $('#user-modal-title').text('Tambah User');
                $password.prop('required', true);
                $imagePreview.attr('src', '');
                $imagePreviewWrapper.addClass('d-none');
                clearErrors();
            }

            $('#btn-add-user').on('click', function () {
                resetForm();
                clearAlert();
                $modal.modal('show');
            });

            $('#profile_image').on('change', function () {
                const file = this.files[0];

                if (! file) {
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (event) {
                    $imagePreview.attr('src', event.target.result);
                    $imagePreviewWrapper.removeClass('d-none');
                };
                reader.readAsDataURL(file);
            });

            $form.on('submit', function (event) {
                event.preventDefault();
                clearErrors();

                const userId = $('#user_id').val();
                const formData = new FormData(this);
                let url = usersUrl;

                if (userId) {
                    url = usersUrl + '/' + userId;
                    formData.append('_method', 'PUT');
                }

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function (response) {
                        $modal.modal('hide');
                        table.ajax.reload(null, false);
                        showAlert('success', response.message);
                    },
                    error: function (xhr) {
                        const response = xhr.responseJSON || {};

                        if (response.errors) {
                            showErrors(response.errors);
                            return;
                        }

                        showAlert('danger', response.message || 'Data gagal disimpan.');
                    }
                });
            });

            $('#users-table').on('click', '.btn-edit-user', function () {
                const userId = $(this).data('id');

                resetForm();
                clearAlert();
                $('#user-modal-title').text('Edit User');
                $password.prop('required', false);

                $.get(usersUrl + '/' + userId, function (user) {
                    $('#user_id').val(user.id);
                    $('#name').val(user.name);
                    $('#email').val(user.email);

                    if (user.profile_image_url) {
                        $imagePreview.attr('src', user.profile_image_url);
                        $imagePreviewWrapper.removeClass('d-none');
                    }

                    $modal.modal('show');
                });
            });

            $('#users-table').on('click', '.btn-delete-user', function () {
                const userId = $(this).data('id');

                if (! confirm('Yakin ingin menghapus user ini?')) {
                    return;
                }

                $.ajax({
                    url: usersUrl + '/' + userId,
                    method: 'DELETE',
                    dataType: 'json',
                    success: function (response) {
                        table.ajax.reload(null, false);
                        showAlert('success', response.message);
                    },
                    error: function (xhr) {
                        const response = xhr.responseJSON || {};
                        showAlert('danger', response.message || 'User gagal dihapus.');
                    }
                });
            });
        });
    </script>
@endpush
