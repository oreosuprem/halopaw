<div class="input-group">
    <input
        type="password"
        name="{{ $name }}"
        class="form-control"
        @if(!empty($placeholder)) placeholder="{{ $placeholder }}" @endif
        @if(!empty($autocomplete)) autocomplete="{{ $autocomplete }}" @endif
        @if(!empty($minlength)) minlength="{{ $minlength }}" @endif
        required
    >
    <button
        type="button"
        class="btn btn-outline-secondary"
        data-toggle-password
        aria-label="Tampilkan atau sembunyikan kata sandi"
    >
        <i class="bi bi-eye"></i>
    </button>
</div>
