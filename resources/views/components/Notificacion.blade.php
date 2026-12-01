{{-- Avisos flash: session('ok'), session('error') y errores de validación --}}
<div class="toasts" role="status" aria-live="polite">
@if(session('ok'))<div class="toast">{{ session('ok') }}</div>@endif
@if(session('error'))<div class="toast error">{{ session('error') }}</div>@endif
@if($errors->any())<div class="toast error">{{ $errors->first() }}</div>@endif
</div>
