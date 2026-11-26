<h1>Alle sneakers</h1>

<ul>
    @foreach ($sneakers as $sneaker)
        <li>
            <a href="{{ route('sneakers.show', $sneaker->id) }}">{{ $sneaker->name }}</a>
            ({{ $sneaker->colorway }}, {{ $sneaker->release_year }})
        </li>
    @endforeach
</ul>
