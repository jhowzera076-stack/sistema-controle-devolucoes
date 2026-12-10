@props([
'name',
'placeholder'=>'Pesquisar...'
])

<div class="position-relative">

    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>

    <input

        type="text"

        name="{{ $name }}"

        value="{{ request($name) }}"

        placeholder="{{ $placeholder }}"

        {{ $attributes->merge([
'class'=>'form-control ps-5'
]) }}>

</div>
