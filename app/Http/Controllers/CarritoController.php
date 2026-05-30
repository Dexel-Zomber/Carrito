<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    // Muestra la tienda con los productos y el carrito actual
    public function index()
    {
        $productos = Producto::all();
        $carrito = session()->get('carrito', []);

        // Calcular el total acumulado
        $total = array_sum(array_map(function($item) {
            return $item['precio'] * $item['cantidad'];
            
        }, $carrito));

        return view('tienda', compact('productos', 'carrito', 'total'));
    }

    // Agrega un producto al carrito en la sesión
    public function agregar(Request $request)
    {
        $producto = Producto::find($request->id);

        if (!$producto) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        $carrito = session()->get('carrito', []);

        // Si ya existe en el carrito, aumentamos la cantidad
        if (isset($carrito[$producto->id])) {
            $carrito[$producto->id]['cantidad']++;
        } else {
            // Si es nuevo, lo añadimos
            $carrito[$producto->id] = [
                "nombre" => $producto->nombre,
                "cantidad" => 1,
                "precio" => $producto->precio
            ];
        }

        session()->put('carrito', $carrito);

        return response()->json([
            'success' => true,
            'carrito' => $carrito,
            'mensaje' => 'Producto agregado con éxito'
        ]);
    }

    // Vacía por completo el carrito de la sesión
    public function vaciar()
    {
        session()->forget('carrito');
        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado');
    }
}