<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras en Laravel</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f7f6; }
        header { background-color: #2c3e50; color: white; text-align: center; padding: 1rem; }
        .contenedor { display: flex; max-width: 1200px; margin: 2rem auto; gap: 2rem; padding: 0 1rem; }
        .productos { flex: 2; }
        .grid-productos { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; }
        .producto { background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        .precio { color: #e74c3c; font-weight: bold; font-size: 1.2rem; }
        button, .btn-link { background-color: #27ae60; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        button:hover { background-color: #219150; }
        .carrito { flex: 1; background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); height: fit-content; }
        #lista-carrito { list-style: none; padding: 0; }
        #lista-carrito li { display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #eee; }
        .total-contenedor { margin-top: 1.5rem; border-top: 2px solid #2c3e50; padding-top: 1rem; }
        .btn-vaciar { background-color: #c0392b; width: 100%; text-align: center; box-sizing: border-box; }
        .btn-vaciar:hover { background-color: #a93226; }
    </style>
</head>
<body>

    <header>
        <h1>Mi Tienda Online en Laravel</h1>
    </header>

    <main class="contenedor">
        <section class="productos">
            <h2>Productos Disponibles</h2>
            <div class="grid-productos">
                @forelse($productos as $producto)
                    <div class="producto">
                        <h3>{{ $producto->nombre }}</h3>
                        <p class="precio">${{ $producto->precio }}</p>
                        <button class="btn-agregar" data-id="{{ $producto->id }}">Agregar al Carrito</button>
                    </div>
                @empty
                    <p>No hay productos registrados en la base de datos. ¡Prueba agregando algunos!</p>
                @endforelse
            </div>
        </section>

        <section class="carrito">
            <h2>Tu Carrito</h2>
            <ul id="lista-carrito">
                @foreach($carrito as $item)
                    <li>
                        {{ $item['nombre'] }} x{{ $item['cantidad'] }}
                        <span>${{ $item['precio'] * $item['cantidad'] }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="total-contenedor">
                <h3>Total: $<span id="total">{{ number_format($total, 2) }}</span></h3>
                <a href="{{ route('carrito.vaciar') }}" class="btn-link btn-vaciar">Vaciar Carrito</a>
            </div>
        </section>
    </main>

    <script>
        document.querySelectorAll('.btn-agregar').forEach(boton => {
    boton.addEventListener('click', function() {
        const productoId = this.getAttribute('data-id');

        fetch("{{ route('carrito.agregar') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id: productoId })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                window.location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
    </script>
</body>
</html>