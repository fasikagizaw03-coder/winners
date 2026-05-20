@if(session('status'))
    <div class="alert alert-success mb-4" role="alert">
        <i class="fas fa-circle-check shrink-0 mt-0.5"></i>
        <span>{{ session('status') }}</span>
        <button type="button" onclick="this.closest('.alert').remove()"
                class="ml-auto shrink-0 text-emerald-600 dark:text-emerald-400 hover:opacity-70 transition-opacity">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success mb-4" role="alert">
        <i class="fas fa-circle-check shrink-0 mt-0.5"></i>
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.closest('.alert').remove()"
                class="ml-auto shrink-0 text-emerald-600 dark:text-emerald-400 hover:opacity-70 transition-opacity">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger mb-4" role="alert">
        <i class="fas fa-circle-exclamation shrink-0 mt-0.5"></i>
        <span>{{ session('error') }}</span>
        <button type="button" onclick="this.closest('.alert').remove()"
                class="ml-auto shrink-0 text-red-600 dark:text-red-400 hover:opacity-70 transition-opacity">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mb-4" role="alert">
        <i class="fas fa-circle-exclamation shrink-0 mt-0.5"></i>
        <ul class="space-y-0.5 flex-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" onclick="this.closest('.alert').remove()"
                class="shrink-0 text-red-600 dark:text-red-400 hover:opacity-70 transition-opacity">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
@endif
