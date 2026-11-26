<h1>{{ $sneaker->name }}</h1>

<p>Colorway: {{ $sneaker->colorway }}</p>
<p>Jaar: {{ $sneaker->release_year }}</p>
<p>{{ $sneaker->description }}</p>

<p><a href="{{ route('brands.show', $sneaker->brand_id) }}">Bekijk het merk</a></p>

<a href="{{ route('sneakers.index') }}">Terug naar alle sneakers</a>
