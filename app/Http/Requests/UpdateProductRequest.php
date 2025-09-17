<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool 
    { 
        return true; 
    }
    
    public function rules(): array {
        $id = $this->route('producto')?->id ?? $this->route('product')?->id ?? null;
        return [
            'sku'               => "required|string|max:50|unique:products,sku,{$id}",
            'nombre'            => 'required|string|max:120',
            'descripcion_corta' => 'required|string|max:255',
            'descripcion_larga' => 'required|string',
            'imagen_url'        => 'required|url',
            'precio_neto'       => 'required|integer|min:0',
            'precio_venta'      => 'nullable|integer|min:0',
            'stock_actual'      => 'required|integer|min:0',
            'stock_minimo'      => 'required|integer|min:0',
            'stock_bajo'        => 'required|integer|min:0',
            'stock_alto'        => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.required' => 'El SKU del producto es obligatorio.',
            'sku.unique'   => 'El SKU ya está registrado. Elija otro.',
            
            'nombre.required' => 'El nombre del producto es obligatorio.',
            
            'descripcion_corta.required' => 'La descripción corta es obligatoria.',
            'descripcion_larga.required' => 'La descripción larga es obligatoria.',
            
            'imagen_url.required' => 'La URL de la imagen es obligatoria.',
            'imagen_url.url'      => 'La URL de la imagen no tiene un formato válido.',

            'precio_neto.required' => 'El precio neto es obligatorio.',
            'precio_neto.integer'  => 'El precio neto debe ser un número.',
            'precio_neto.min'      => 'El precio neto no puede ser negativo.',

            'precio_venta.integer' => 'El precio de venta debe ser un número.',
            'precio_venta.min'     => 'El precio de venta no puede ser negativo.',

            'stock_actual.required' => 'El stock actual es obligatorio.',
            'stock_actual.integer'  => 'El stock actual debe ser un número.',

            'stock_minimo.required' => 'El stock mínimo es obligatorio.',
            'stock_minimo.integer'  => 'El stock mínimo debe ser un número.',

            'stock_bajo.required' => 'El stock bajo es obligatorio.',
            'stock_bajo.integer'  => 'El stock bajo debe ser un número.',

            'stock_alto.required' => 'El stock alto es obligatorio.',
            'stock_alto.integer'  => 'El stock alto debe ser un número.',
        ];
    }
}
