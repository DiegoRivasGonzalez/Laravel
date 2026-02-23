<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ColmenaController extends Controller
{
    public function index(Request $request) {
    $user = $request->user();
    
    if (!$user) {
        return response()->json(['message' => 'Usuario no encontrado'], 401);
    }

    return response()->json($user->colmenas, 200);
}

   public function store(Request $request) {
    $fields = $request->validate([
        'zona' => 'required|string',
        'latitud' => 'nullable|numeric',
        'longitud' => 'nullable|numeric',
    ]);

    $colmena = $request->user()->colmenas()->create($fields);

    return response($colmena, 201);
}

    
    public function update(Request $request, $id) {
        $colmena = $request->user()->colmenas()->findOrFail($id);
        $colmena->update($request->all());
        return $colmena;
    }

    
    public function destroy(Request $request, $id) {
        $colmena = $request->user()->colmenas()->findOrFail($id);
        $colmena->delete();
        return response(['message' => 'Colmena eliminada'], 200);
    }
}
