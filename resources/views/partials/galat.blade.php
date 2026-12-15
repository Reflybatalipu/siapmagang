@if ($errors->any())
    <div class="pesan-salah mt-5" role="alert">
        <i class="fa-solid fa-circle-exclamation mt-0.5" aria-hidden="true"></i>
        <p>{{ $errors->first() }}</p>
    </div>
@endif
