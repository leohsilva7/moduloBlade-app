@props([
    'title'
])
<article>
    {{--<header {{ $title->attributes->merge(['class' => ''])->class() }}>
        <h1>{{ $title }}</h1>
    </header>--}}
    <header>
        <h1>{{ $title }}</h1>
    </header>
    <main>
        {{ $slot }}
    </main>
</article>
