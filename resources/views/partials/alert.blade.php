@if (session('success') || session('error'))
    <div class="toast-stack" role="status" aria-live="polite">
        @if (session('success'))
            <div class="sk-toast">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="toast-close" aria-label="Tutup">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div class="sk-toast err">
                <i class="bi bi-x-octagon-fill"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="toast-close" aria-label="Tutup">&times;</button>
            </div>
        @endif
    </div>
@endif
@if ($errors->any() && ! $__env->hasSection('guest-page'))
    <div class="sk-errors" role="alert">
        <i class="bi bi-exclamation-octagon-fill"></i>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
