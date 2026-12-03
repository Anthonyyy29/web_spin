@props(['href' => null, 'tone' => 'maroon', 'type' => 'button', 'size' => 'm'])
@php($classes = ['pill', 'pill--'.$tone, 'pill--'.$size])
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type === 'a' ? 'button' : $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
