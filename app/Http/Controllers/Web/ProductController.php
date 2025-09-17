<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    public function index()
    {
        $items = Product::latest('id')->paginate(10);
        return view('productos.index', compact('items'));
    }

    public function create()
    {
        return view('productos.create', [
            'title' => 'Nuevo producto',
            'action' => route('productos.store'),
            'btnText' => 'Crear',
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validate([
            'sku'               => ['required','string','max:50','unique:products,sku'],
            'nombre'            => ['required','string','max:120'],
            'descripcion_corta' => ['nullable','string','max:255'],
            'descripcion_larga' => ['nullable','string'],
            'imagen_url'        => ['nullable','url','max:2048'],
            'precio_neto'       => ['required','integer','min:0'],
            'precio_venta'      => ['nullable','integer','min:0'],
            'stock_actual'      => ['required','integer','min:0'],
            'stock_minimo'      => ['required','integer','min:0'],
            'stock_bajo'        => ['required','integer','min:0'],
            'stock_alto'        => ['required','integer','min:0'],
        ]);

        if (empty($data['precio_venta'])) {
            $data['precio_venta'] = (int) round($data['precio_neto'] * 1.19);
        }

        \App\Models\Product::create($data);
        return redirect()->route('productos.index')->with('success','Producto creado');
    }

    public function show(Product $producto)
    {
        return view('productos.show', compact('producto'));
    }

    public function edit(Product $producto)
    {
        return view('productos.edit', [
            'title' => 'Editar producto',
            'action' => route('productos.update',$producto),
            'method' => 'PUT',
            'producto' => $producto,
            'btnText' => 'Actualizar',
        ]);
    }

    public function update(UpdateProductRequest $request, Product $producto)
    {
        $data = $request->validate([
            'sku'               => ['required','string','max:50',"unique:products,sku,{$producto->id}"],
            'nombre'            => ['required','string','max:120'],
            'descripcion_corta' => ['nullable','string','max:255'],
            'descripcion_larga' => ['nullable','string'],
            'imagen_url'        => ['nullable','url','max:2048'],
            'precio_neto'       => ['required','integer','min:0'],
            'precio_venta'      => ['nullable','integer','min:0'],
            'stock_actual'      => ['required','integer','min:0'],
            'stock_minimo'      => ['required','integer','min:0'],
            'stock_bajo'        => ['required','integer','min:0'],
            'stock_alto'        => ['required','integer','min:0'],
        ]);

        if (empty($data['precio_venta'])) {
            $data['precio_venta'] = (int) round($data['precio_neto'] * 1.19);
        }

        $producto->update($data);
        return redirect()->route('productos.index')->with('success','Producto actualizado');
    }

    public function destroy(Product $producto)
    {
        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Producto eliminado');
    }
}
