<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && ($this->session()->get('rol') === 'administrador'
                || (method_exists($user, 'isAdmin') && $user->isAdmin()));
    }

    public function rules(): array
    {
        $partial = $this->isMethod('PATCH');
        $required = $partial ? 'sometimes' : 'required';
        $product = $this->route('product');
        $id = is_object($product) && method_exists($product, 'getKey')
            ? $product->getKey()
            : ($product ?? $this->route('id'));

        $uniqueName = Rule::unique('productos', 'nombre');
        $uniqueBarcode = Rule::unique('productos', 'codigo_barras');
        if ($id !== null) {
            $uniqueName->ignore($id);
            $uniqueBarcode->ignore($id);
        }

        return [
            'nombre' => [$required, 'string', 'max:120', $uniqueName],
            'descripcion' => ['sometimes', 'nullable', 'string', 'max:255'],
            'imagen' => ['sometimes', 'nullable', 'string', 'max:255'],
            'codigo_barras' => ['sometimes', 'nullable', 'string', 'max:50', $uniqueBarcode],
            'categoria_id' => [$required, 'integer', 'exists:categorias,id'],
            'origen' => ['sometimes', Rule::in(['ELABORADO', 'REVENTA'])],
            'proveedor_id' => ['sometimes', 'nullable', 'integer', 'exists:proveedores,id'],
            'unidad_id' => [$required, 'integer', 'exists:unidades_medida,id'],
            'precio_venta' => [$required, 'numeric', 'decimal:0,2', 'min:0'],
            'stock_actual' => ['sometimes', 'numeric', 'decimal:0,3', 'min:0'],
            'stock_minimo' => ['sometimes', 'numeric', 'decimal:0,3', 'min:0'],
            'disponible' => ['sometimes', 'boolean'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->is('api/*')) {
            throw new HttpResponseException(response()->json([
                'message' => 'Los datos enviados no son válidos.',
                'errors' => $validator->errors(),
            ], 422));
        }

        parent::failedValidation($validator);
    }
}
