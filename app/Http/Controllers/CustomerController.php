<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function register(Request $request)
    {
        //  Validación estricta: Max 30 caracteres, sin números ni símbolos
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:30',
                'regex:/^[\pL\s\-]+$/u'
            ],
            'email' => 'required|string|email|max:255|unique:customers,email',
            'password' => 'required|string|min:6|max:100',
        ], [
            'name.regex' => 'El nombre del cliente no puede contener números ni caracteres especiales.',
            'name.max' => 'El nombre del cliente no puede superar los 30 caracteres.',
            'email.unique' => 'Este correo electrónico ya está registrado.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Crear el cliente en la base de datos sincronizado con el KDS
        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'points' => 0, // Sincronizado a "points" para evitar conflictos
            'current_streak' => 0,
            'level' => 'Aficionado' // Inicia en el nivel base de gamificación (Sección 4.2)
        ]);

        return response()->json([
            'message' => '¡Estudiante registrado con éxito en el sistema!',
            'customer' => $customer
        ], 201);
    }

    /**
     *  6. LEER TODOS LOS CLIENTES (GET /api/customers)
     */
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->get();
        return response()->json($customers, 200);
    }

    /**
     *  7. LEER UN SOLO CLIENTE (GET /api/customers/{id})
     */
    public function show($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json([
                'message' => 'Estudiante no encontrado en el sistema.'
            ], 404);
        }

        return response()->json($customer, 200);
    }

    /**
     *  8. EDITAR CLIENTE (PUT /api/customers/{id})
     * Permite cambios parciales o totales de perfil y ajustes de gamificación de forma segura.
     */
    public function update(Request $request, $id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json([
                'message' => 'Estudiante no encontrado.'
            ], 404);
        }

        //  Validación manual por Validator::make para asegurar respuestas en JSON
        $validator = Validator::make($request->all(), [
            'name' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^[\pL\s\-]+$/u'
            ],
            'email' => 'nullable|email|unique:customers,email,' . $id,
            'level' => 'nullable|in:Aficionado,Conocedor,Maestro',
            'points' => 'nullable|integer|min:0',
            'current_streak' => 'nullable|integer|min:0'
        ], [
            'name.regex' => 'El nombre del cliente no puede contener números ni caracteres especiales.',
            'name.max' => 'El nombre del cliente no puede superar los 30 caracteres.',
            'email.unique' => 'Este correo electrónico ya le pertenece a otro usuario.',
            'level.in' => 'Nivel inválido. Valores permitidos: Aficionado, Conocedor, Maestro.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Actualiza de manera segura solo los campos enviados en el body de Postman
        $customer->update($request->only(['name', 'email', 'level', 'points', 'current_streak']));

        return response()->json([
            'message' => 'Perfil de estudiante actualizado con éxito.',
            'customer' => $customer
        ], 200);
    }

    /**
     *  9. ELIMINAR CLIENTE (DELETE /api/customers/{id})
     */
    public function destroy($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json([
                'message' => 'El estudiante que intentas eliminar no existe.'
            ], 404);
        }

        $customer->delete();

        return response()->json([
            'message' => 'Cuenta de estudiante eliminada correctamente del sistema.'
        ], 200);
    }
}