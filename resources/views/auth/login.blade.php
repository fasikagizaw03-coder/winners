@extends('layouts.auth')

@section('title', __('Sign in'))

@section('content')
    <h2 class="text-xl font-bold text-white mb-1">{{ __('Welcome back') }}</h2>
    <p class="text-sm text-slate-400 mb-7">{{ __('Sign in to your account to continue.') }}</p>

    @if($errors->any())
        <div class="alert alert-danger mb-5">
            <i class="fas fa-circle-exclamation shrink-0 mt-0.5"></i>
            <ul class="space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('status'))
        <div class="alert alert-success mb-5">
            <i class="fas fa-circle-check shrink-0 mt-0.5"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="post" action="{{ route('login.attempt') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-1.5">
                {{ __('Email address') }}
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-slate-500 text-sm"></i>
                </div>
                <input type="email" name="email" id="email"
                       value="{{ old('email') }}"
                       required autofocus autocomplete="email"
                       class="block w-full pl-10 pr-4 py-3 rounded-xl text-sm font-medium
                              bg-white/8 border border-white/10 text-white placeholder:text-slate-500
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                              transition @error('email') ring-2 ring-red-500 border-red-500 @enderror"
                       placeholder="you@company.com">
            </div>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">
                {{ __('Password') }}
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-slate-500 text-sm"></i>
                </div>
                <input type="password" name="password" id="password"
                       required autocomplete="current-password"
                       class="block w-full pl-10 pr-12 py-3 rounded-xl text-sm font-medium
                              bg-white/8 border border-white/10 text-white placeholder:text-slate-500
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                              transition @error('password') ring-2 ring-red-500 border-red-500 @enderror"
                       placeholder="••••••••">
                <button type="button" id="toggle-pw"
                        onclick="togglePw()"
                        class="absolute inset-y-0 right-3.5 flex items-center text-slate-500 hover:text-slate-300 transition-colors">
                    <i class="fas fa-eye text-sm" id="pw-eye"></i>
                </button>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" id="remember"
                       {{ old('remember') ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-white/20 bg-white/8 text-blue-500
                              focus:ring-blue-500 focus:ring-offset-0">
                <span class="text-sm text-slate-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <button type="submit"
                class="w-full flex items-center justify-center gap-2 py-3 px-6 rounded-xl text-sm font-bold
                       bg-gradient-to-r from-blue-600 to-blue-500 text-white
                       hover:from-blue-500 hover:to-blue-600 active:scale-[0.98]
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                       shadow-lg shadow-blue-500/30 transition-all duration-200">
            <i class="fas fa-right-to-bracket"></i>
            {{ __('Sign in') }}
        </button>
    </form>
@endsection

@push('css')
<style>
    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:focus {
        -webkit-text-fill-color: #fff;
        -webkit-box-shadow: 0 0 0 1000px rgba(255,255,255,0.05) inset;
        transition: background-color 5000s ease-in-out 0s;
    }
</style>
@endpush

@push('js')
<script>
    function togglePw() {
        var inp = document.getElementById('password');
        var eye = document.getElementById('pw-eye');
        if (inp.type === 'password') {
            inp.type = 'text';
            eye.classList.remove('fa-eye');
            eye.classList.add('fa-eye-slash');
        } else {
            inp.type = 'password';
            eye.classList.remove('fa-eye-slash');
            eye.classList.add('fa-eye');
        }
    }
</script>
@endpush
