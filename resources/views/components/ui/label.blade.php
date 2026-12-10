@props([
'for'=>null,
'required'=>false
])

<label
    for="{{ $for }}"
    class="form-label">

    {{ $slot }}

    @if($required)

        <x-ui.required/>

    @endif

</label>
