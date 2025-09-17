<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Product::latest('id')->paginate(10); 
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreProductRequest $request)
{
    $data = $request->all();
    if (empty($data['precio_venta']) && isset($data['precio_neto'])) {
        $data['precio_venta'] = (int) round($data['precio_neto'] * 1.19);
    }
    $p = \App\Models\Product::create($data);
    return response()->json($p, 201);
}

    /**
     * Display the specified resource.
     */
    public function show(Product $producto)
    {
        return $producto; 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $producto)
    {
        $data = $request->validated();
        if (empty($data['precio_venta'])) {
            $data['precio_venta'] = (int) round($data['precio_neto'] * 1.19);
        }
        $producto->update($data);
        return response()->json($producto, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $producto)
    {
        $producto->delete();
        return response()->noContent();
    }
}
