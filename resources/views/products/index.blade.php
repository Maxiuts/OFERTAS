<h1>Lista de productos</h1>

@foreach ($products as $product)
    <p>{{ $product->name }} - ${{ $product->price }}</p>
@endforeach