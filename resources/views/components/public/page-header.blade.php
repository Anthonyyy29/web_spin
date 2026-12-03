@props(['title' => '', 'crumbs' => []])
<header class="page-header">
    <div class="spin-container page-header__inner">
        <x-public.sticker tag="h1" size="md" tone="sky">{{ $title }}</x-public.sticker>
        @if (count($crumbs))
            <nav aria-label="Breadcrumb">
                <ol class="page-header__crumbs">
                    @foreach ($crumbs as [$label, $url])
                        @if ($url && ! $loop->last)
                            <li><a href="{{ $url }}">{{ $label }}</a></li>
                        @else
                            <li aria-current="page">{{ $label }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif
    </div>
</header>
