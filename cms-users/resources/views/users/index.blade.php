@extends('layouts.dashboard')

@section('title', 'List User')
@section('page_title', 'List User')

@push('styles')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h2 class="h3 mb-0 text-gray-800">Data User Terdaftar</h2>
        <button type="button" id="btn-add-user" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#user-modal">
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
@endpush
