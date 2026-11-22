@props(['href' => null, 'tone' => 'maroon', 'type' => 'button'])
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['pill', 'pill--'.$tone]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type === 'a' ? 'button' : $type }}" {{ $attributes->class(['pill', 'pill--'.$tone]) }}>{{ $slot }}</button>
@endif
