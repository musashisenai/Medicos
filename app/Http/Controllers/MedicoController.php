<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    public function store(Request $request)
    {
        $medico = Medico::create([
            'nome_completo' => $request->nome_completo,
            'especialidade' => $request->especialidade,
            'crm' => $request->crm,
            'data_nascimento' => $request->data_nascimento,
            'cpf' => $request->cpf,
            'email' => $request->email,
            'telefone' => $request->telefone,
            'horarios_disponiveis' => $request->horarios_disponiveis
        ]);

        return response()->json($medico);
    }

    public function index()
    {
        $medico = Medico::all();
        return response()->json($medico);
    }

    public function show($id)
    {
        $medico = Medico::find($id);

        if (!$medico) {
            return response()->json(['message' => 'Médico não encontrado']);
        }

        return response()->json($medico);
    }

    public function update(Request $request, $id)
    {
        $medico = Medico::find($id);

        if (!$medico) {
            return response()->json(['message' => 'Médico não encontrado']);
        }

        if (isset($medico)) {
            $medico = $request->nome_completo;
        }
        if (isset($medico)) {
            $medico = $request->especialidade;
        }
        if (isset($medico)) {
            $medico = $request->crm;
        }
        if (isset($medico)) {
            $medico = $request->data_nascimento;
        }
        if (isset($medico)) {
            $medico = $request->cpf;
        }
        if (isset($medico)) {
            $medico = $request->email;
        }
        if (isset($medico)) {
            $medico = $request->telefone;
        }
        if (isset($medico)) {
            $medico = $request->horarios_disponiveis;
        }

        $medico->update();

        return response()->json([$medico]);
    }

    public function delete($id)
    {
        $medico = Medico::find($id);

        if (!$medico) {
            return response()->json(['message' => 'Médico não encontrado']);
        }

        $medico->delete();

        return response()->json(['message' => 'Médico deletado com successo']);
    }
}
