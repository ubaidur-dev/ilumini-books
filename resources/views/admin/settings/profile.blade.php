@extends('admin.layouts.app')
@section('content')
    @include('admin.layouts.partials.topbar')

    <div class="card mb-3">
        <div class="card-body">
            <div class="row flex-between-center">
                <div class="col-md">
                    <h5 class="mb-2 mb-md-0">Profile Settings</h5>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.settings.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header bg-light">
                <ul class="nav nav-tabs card-header-tabs" id="profileTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                            type="button" role="tab" aria-controls="profile" aria-selected="true">
                            <i class="fas fa-user me-1"></i> Profile
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="profileTabsContent">
                    <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab"
                        tabindex="0">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">User Name</label>
                            <input type="text" class="form-control" name="user_name" placeholder="Enter User Name"
                                value="{{ auth()->user()->name }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">User Email</label>
                            <input type="email" class="form-control" name="user_email" placeholder="Enter Email"
                                value="{{ auth()->user()->email }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" id="password" class="form-control" name="password"
                                placeholder="Enter Password" value="">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation"
                                name="password_confirmation" placeholder="Confirm Password" value="">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Profile Image</label>
                            <input type="file" class="form-control" name="profile_image" accept="image/*">
                            @php
                                $user = auth()->user();
                                $profileImage = $user->getFirstMediaUrl('profile');
                            @endphp
                            @if ($profileImage)
                                <div class="d-flex align-items-center gap-3 mt-2">
                                    <img src="{{ $profileImage }}" class="img-thumbnail rounded-circle" style="width:80px;height:80px;object-fit:cover;">
                                    <button type="button" class="btn btn-sm btn-danger" id="removeAvatarBtn">
                                        <i class="fas fa-trash me-1"></i>Remove Photo
                                    </button>
                                </div>
                            @else
                                <div class="d-flex align-items-center gap-3 mt-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                         style="width:80px;height:80px;background:#2c7be5;font-size:32px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-muted fs-11">No profile picture uploaded</span>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
            <div class="card-footer bg-light">
                <div class="row justify-content-between align-items-center">
                    <div class="col-md">
                        <h5 class="mb-2 mb-md-0">Update Profile</h5>
                    </div>
                    <div class="col-auto">
                        <button type="reset" class="btn btn-secondary me-2">Reset</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <form id="deleteAvatarForm" action="{{ route('admin.settings.profile.avatar.delete') }}" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>

    <style>
        .card.border {
            border-color: #e3e6f0 !important;
        }

        [data-bs-theme=light] .card-header.bg-light {
            background-color: #f8f9fc !important;
        }

        .text-danger {
            color: #e63757 !important;
        }

        .disabled-toggle {
            opacity: 0.6;
            cursor: not-allowed !important;
        }

        .disabled-toggle-label {
            color: #6c757d !important;
        }
    </style>
@endsection

@push('custom-script')
    <script>
        const password = document.getElementById('password');
        const confirm = document.getElementById('password_confirmation');

        function validatePassword() {
            if (password.value !== confirm.value) {
                confirm.setCustomValidity("Passwords do not match");
            } else {
                confirm.setCustomValidity('');
            }
        }

        password.addEventListener('keyup', validatePassword);
        confirm.addEventListener('keyup', validatePassword);

        var removeBtn = document.getElementById('removeAvatarBtn');
        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                if (window.confirm('Remove profile picture?')) {
                    document.getElementById('deleteAvatarForm').submit();
                }
            });
        }
    </script>
@endpush
