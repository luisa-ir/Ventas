<?php

namespace App\Http\Controllers;
use App\Models\Cliente;
use App\Models\Coche;

use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    //
    public function cocheJoinRevisiones()
    {

    $resultado = DB::table('coches')
            ->join('revisiones', 'coches.matricula', '=', 'revisiones.coche_matricula')
            ->select('coches.matricula', 'coches.marca', 'coches.modelo', 'revisiones.codigo', 'revisiones.aceite', 'revisiones.frenos')
            ->get();

        return response()->json([
            'mensaje' => 'JOIN clásico entre Coches y Revisiones',
            'data' => $resultado
        ], 200);
    }
    public function clienteConTodo($id)
    {
        $cliente = Cliente::with('coches.revisiones')->find($id);

        if (!$cliente) {
            return response()->json(['mensaje' => 'Cliente no encontrado'], 404);
        }

        return response()->json([
            'mensaje' => 'Cliente con sus respectivos coches y el historial de revisiones',
            'data' => $cliente
        ], 200);
    }


}
