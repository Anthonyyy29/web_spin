@props(['tag' => 'h2', 'size' => 'md', 'tone' => 'yellow'])
@php($tag = in_array($tag, ['h1', 'h2', 'h3', 'span'], true) ? $tag : 'h2')
<{{ $tag }} {{ $attributes->class(['sticker', 'sticker--'.$size, 'sticker--'.$tone]) }}>
    <span class="sticker__back" aria-hidden="true">{{ $slot }}</span>
    <span class="sticker__front">{{ $slot }}</span>
</{{ $tag }}>
