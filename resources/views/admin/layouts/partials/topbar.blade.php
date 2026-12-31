<nav class="navbar navbar-light navbar-glass navbar-top navbar-expand">

    <button class="btn navbar-toggler-humburger-icon navbar-toggler me-1 me-sm-3" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse"
            aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span
                class="toggle-line"></span></span></button>
    <a class="navbar-brand me-1 me-sm-3" href="../index.html">
        <div class="d-flex align-items-center"><img class="me-2"
                                                    src="{{asset('admin/assets/img/icons/spot-illustrations/falcon.png')}}"
                                                    alt="" width="40"><span
                class="font-sans-serif text-primary">falcon</span>
        </div>
    </a>
    <ul class="navbar-nav align-items-center d-none d-lg-block">
        












































































































    </ul>
    <ul class="navbar-nav navbar-nav-icons ms-auto flex-row align-items-center">

        
        <li class="nav-item">
            <input type="checkbox" id="themeToggleCheckbox" class="d-none" data-theme-control="theme">
            <label for="themeToggleCheckbox" class="nav-link px-2 mb-0 theme-toggle-btn" title="Toggle dark mode" style="cursor:pointer;">
                <span data-theme-dropdown-toggle-icon="light" class="d-none">
                    <i class="fas fa-moon fs-9 text-700"></i>
                </span>
                <span data-theme-dropdown-toggle-icon="dark" class="d-none">
                    <i class="fas fa-sun fs-9 text-700"></i>
                </span>
            </label>
        </li>

        <li class="nav-item dropdown"><a class="nav-link pe-0 ps-2" id="navbarDropdownUser" role="button"
                                         data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="avatar avatar-xl">
                    @php
                        $user = auth()->user();
                        $profileImage = $user->getFirstMediaUrl('profile');
                    @endphp
                    @if ($profileImage)
                        <img class="rounded-circle" src="{{ $profileImage }}" alt="{{ $user->name }}">
                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                             style="width:32px;height:32px;background:#2c7be5;font-size:14px;line-height:1;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
            </a>
            <div class="dropdown-menu dropdown-caret dropdown-caret dropdown-menu-end py-0"
                aria-labelledby="navbarDropdownUser">
                @can('view_profilesetting')
                    <div class="bg-white dark__bg-1000 rounded-2 py-2">
                        <a class="dropdown-item" href="{{route('admin.settings.profile')}}">Profile</a>
                    </div>
                @endcan

                <div class="bg-white dark__bg-1000 rounded-2 py-2">
                    <a class="dropdown-item" href="{{route('admin.logout')}}">Logout</a>
                </div>
            </div>
        </li>
    </ul>
</nav>
