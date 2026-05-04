<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <h1 class="h5 mb-0 text-gray-800">@yield('page_title', 'CMS User')</h1>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ auth()->user()?->name ?? 'Mahasiswa STTNF' }}</span>
                <img class="img-profile rounded-circle" src="{{ auth()->user()?->profile_image_url ?? asset('img/undraw_profile.svg') }}" alt="Profile">
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="#" id="logout-button" data-url="{{ route('logout') }}">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Keluar
                </a>
            </div>
        </li>
    </ul>
</nav>

@push('scripts')
    <script>
        $(function () {
            $('#logout-button').on('click', function (event) {
                event.preventDefault();

                $.ajax({
                    url: $(this).data('url'),
                    method: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        window.location.href = response.redirect;
                    },
                    error: function () {
                        window.location.href = '{{ route('login') }}';
                    }
                });
            });
        });
    </script>
@endpush
