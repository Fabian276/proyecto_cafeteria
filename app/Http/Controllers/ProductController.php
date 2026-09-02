<?php

namespace App\Http\Controllers;

use App\Models\Product; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;

class ProductController extends Controller
{
  
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_id' => 'required|uuid', 
            'name' => [
                'required',
                'string',
                'max:30', 
                'regex:/^[\pL\pN\s\-\,\.]+$/u' 
            ],
            'price' => 'required|numeric|min:0|max:10000', 
            'category_id' => 'required|integer|exists:categories,id', // Se valida el ID numérico
        ], [
            'name.max' => 'El nombre del platillo no puede superar los 30 caracteres.',
            'name.regex' => 'El nombre del platillo solo puede contener letras, números, espacios o guiones.',
            'price.max' => 'El precio del platillo no puede exceder los $10,000 pesos.',
            'category_id.exists' => 'La categoría seleccionada no existe.'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        //  Traducimos el ID numérico al nombre de texto para PostgreSQL
        $categoryName = Category::findOrFail($request->category_id)->name;

        $product = Product::create([
            'business_id' => $request->business_id,
            'name' => $request->name,
            'price' => $request->price,
            'category' => $categoryName, // 🔒 Se guarda el texto en la columna real "category"
            'is_available' => true 
        ]);

        return response()->json([
            'message' => '¡Platillo agregado al menú con éxito!',
            'product' => $product
        ], 201);
    }

    
    public function index()
    {
        $products = Product::orderBy('category')->get();
        return response()->json($products, 200);
    }

    
   public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Platillo no encontrado.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => [
                'nullable',
                'string',
                'max:30', 
                'regex:/^[\pL\pN\s\-\,\.]+$/u' 
            ],
            'price' => 'nullable|numeric|min:0|max:10000', 
            'is_available' => 'nullable|boolean',
            'category_id' => 'nullable|integer|exists:categories,id', // Se valida el ID numérico
        ], [
            'name.max' => 'El nombre del platillo no puede superar los 30 caracteres.',
            'name.regex' => 'El nombre del platillo solo puede contener letras, números, espacios o guiones.',
            'price.max' => 'El precio del platillo no puede exceder los $10,000 pesos.',
            'category_id.exists' => 'La categoría seleccionada no es válida o no existe en el sistema.'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Preparamos los datos básicos a actualizar
        $dataToUpdate = $request->only(['price', 'is_available', 'name']);

        // 🟢 Si el usuario mandó un nuevo 'category_id', lo traducimos antes de guardar
        if ($request->has('category_id')) {
            $categoryName = Category::findOrFail($request->category_id)->name;
            $dataToUpdate['category'] = $categoryName; // 🔒 Mapeamos al campo real de la tabla
        }

        $product->update($dataToUpdate);

        return response()->json([
            'message' => 'Platillo actualizado correctamente.',
            'product' => $product
        ], 200);
    }
    /**
     *  13. BORRAR DEL MENÚ (DELETE /api/products/{id})
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'El platillo no existe.'], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Platillo eliminado del menú correctamente.'
        ], 200);
    }
}