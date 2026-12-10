@props([
'name',
'type'=>'text'
])

<input

    id="{{ $name }}"

    name="{{ $name }}"

    type="{{ $type }}"

    value="{{ old($name,$attributes->get('value')) }}"

    {{ $attributes->merge([
'class'=>'form-control'
]) }}>
