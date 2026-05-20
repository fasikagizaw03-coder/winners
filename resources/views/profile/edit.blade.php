@extends('layouts.app')

@section('title', __('Profile'))
@section('nav_title', __('Profile'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('Profile') }}</h1>
            <p class="page-subtitle">{{ __('Update your name, password, and profile photo.') }}</p>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')

    <div class="max-w-xl">
        <div class="card">
            <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('put')

                <div class="card-body space-y-6">

                    {{-- Avatar preview --}}
                    <div class="flex items-center gap-5">
                        <div class="relative shrink-0">
                            @if($user->profilePhotoUrl())
                                <img src="{{ $user->profilePhotoUrl() }}" alt="{{ $user->name }}"
                                     id="avatar-preview"
                                     class="w-20 h-20 rounded-2xl object-cover ring-4 ring-slate-100 dark:ring-slate-700 shadow-sm">
                            @else
                                <div id="avatar-preview-fallback"
                                     class="w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-400 to-teal-500 flex items-center justify-center shadow-sm ring-4 ring-slate-100 dark:ring-slate-700">
                                    <span class="text-white text-2xl font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-slate-900 dark:text-white text-base">{{ $user->name }}</p>
                            <p class="text-sm text-slate-400">{{ $user->email }}</p>
                            @if($user->company)
                                <span class="badge badge-blue mt-1.5">{{ $user->company->name }}</span>
                            @endif
                        </div>
                    </div>

                    <hr class="border-slate-100 dark:border-slate-700">

                    {{-- Name --}}
                    <div>
                        <label for="name" class="form-label">{{ __('Full name') }}</label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $user->name) }}"
                               required maxlength="255" autocomplete="name"
                               class="form-input @error('name') ring-2 ring-red-400 @enderror">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    {{-- Email (readonly) --}}
                    <div>
                        <label for="email" class="form-label">{{ __('Email address') }}</label>
                        <input type="email" id="email" value="{{ $user->email }}"
                               readonly disabled class="form-input">
                        <p class="text-xs text-slate-400 mt-1.5">
                            {{ __('Email cannot be changed here. Contact an administrator if you need a new address.') }}
                        </p>
                    </div>

                    <hr class="border-slate-100 dark:border-slate-700">

                    {{-- Avatar upload --}}
                    <div>
                        <p class="text-sm font-bold text-slate-900 dark:text-white mb-3">{{ __('Profile photo') }}</p>

                        <label for="avatar"
                               class="flex items-center gap-3 px-4 py-3 rounded-xl border-2 border-dashed border-slate-200 dark:border-slate-700
                                      hover:border-blue-400 dark:hover:border-blue-500 hover:bg-blue-50/50 dark:hover:bg-blue-900/10
                                      cursor-pointer transition-all group">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center shrink-0">
                                <i class="fas fa-upload text-blue-500 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">
                                    {{ __('Click to upload image') }}
                                </p>
                                <p class="text-xs text-slate-400">{{ __('JPG, PNG, or WebP. Max 2 MB.') }}</p>
                            </div>
                        </label>
                        <input type="file" name="avatar" id="avatar" accept="image/*"
                               class="sr-only @error('avatar') ring-2 ring-red-400 @enderror"
                               onchange="previewAvatar(this)">
                        @error('avatar')<p class="form-error">{{ $message }}</p>@enderror

                        @if($user->profilePhotoUrl())
                            <label class="flex items-center gap-2.5 mt-3 cursor-pointer">
                                <input type="checkbox" name="remove_avatar" id="remove_avatar" value="1"
                                       @checked(old('remove_avatar'))
                                       class="w-4 h-4 rounded text-red-500 focus:ring-red-500 focus:ring-offset-0 border-slate-300 dark:border-slate-600">
                                <span class="text-sm text-slate-600 dark:text-slate-400">{{ __('Remove current photo') }}</span>
                            </label>
                        @endif
                    </div>

                    <hr class="border-slate-100 dark:border-slate-700">

                    {{-- Change password --}}
                    <div>
                        <p class="text-sm font-bold text-slate-900 dark:text-white mb-1">{{ __('Change password') }}</p>
                        <p class="text-xs text-slate-400 mb-4">{{ __('Leave blank to keep your current password.') }}</p>
                        <div class="space-y-4">
                            <div>
                                <label for="password" class="form-label">{{ __('New password') }}</label>
                                <input type="password" name="password" id="password"
                                       autocomplete="new-password"
                                       class="form-input @error('password') ring-2 ring-red-400 @enderror">
                                @error('password')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="form-label">{{ __('Confirm new password') }}</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                       autocomplete="new-password" class="form-input">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer justify-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-floppy-disk"></i> {{ __('Save changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            var prev = document.getElementById('avatar-preview');
            var fb = document.getElementById('avatar-preview-fallback');
            if (prev) {
                prev.src = e.target.result;
            } else if (fb) {
                var img = document.createElement('img');
                img.id = 'avatar-preview';
                img.src = e.target.result;
                img.className = 'w-20 h-20 rounded-2xl object-cover ring-4 ring-slate-100 dark:ring-slate-700 shadow-sm';
                fb.parentNode.replaceChild(img, fb);
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
