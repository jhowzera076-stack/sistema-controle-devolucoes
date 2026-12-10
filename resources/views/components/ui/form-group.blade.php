@props([
    'name',
    'label',
    'required' => false,
])

<div>

    <label
        for="{{ $name }}"
        class="form-label">

        {{ $label }}

        @if($required)

            <span class="text-danger">*</span>

        @endif

    </label>

    {{ $slot }}

    @error($name)

        <div class="invalid-feedback">

            {{ $message }}

        </div>

    @enderror

</div>
