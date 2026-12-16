<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Coordenador;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    // ======================
    // DASHBOARD
    // ======================
    public function index()
    {
        $cursos = Curso::all();
        $coordenadores = Coordenador::with('cursos')->get();

        return view('admin.dashboard', compact('cursos', 'coordenadores'));
    }

    // ======================
    // CURSOS
    // ======================
    public function storeCurso(Request $request)
    {
        $request->validate(['nome' => 'required|string|max:150']);

        Curso::create([
            'nome' => $request->nome
        ]);

        return back()->with('success', 'Curso criado');
    }

    public function deleteCurso($id)
    {
        Curso::findOrFail($id)->delete();

        return back()->with('success', 'Curso removido');
    }

    public function updateCurso(Request $request, $id)
    {
        $curso = Curso::findOrFail($id);
        $request->validate(['nome' => 'required|string|max:150']);

        $curso->update([
            'nome' => $request->nome
        ]);

        return back()->with('success', 'Curso atualizado');
    }

    // ======================
    // COORDENADORES
    // ======================
    public function storeCoordenador(Request $request)
    {
        // aceita CPF com ou sem pontuação
        $request->merge(['cpf' => preg_replace('/\D/', '', (string) $request->cpf)]);

        $request->validate([
            'nome'     => 'required|string|max:255',
            'cpf'      => 'required|digits:11|unique:coordenadores,cpf',
            'password' => 'required|string|min:6',
            'cursos'   => 'nullable|array',
            'cursos.*' => 'exists:cursos,id',
        ], [
            'cpf.unique' => 'Já existe um coordenador com este CPF.',
            'cpf.digits' => 'O CPF deve ter 11 números.',
        ]);

        $coord = Coordenador::create([
            'nome' => $request->nome,
            'cpf' => $request->cpf,
            'password' => bcrypt($request->password),
            'ativo' => true,
        ]);

        $coord->cursos()->sync($request->cursos ?? []);

        return back()->with('success', 'Coordenador criado');
    }


 public function updateCoordenador(Request $request, $id)
{
    $coord = Coordenador::findOrFail($id);

    $request->merge(['cpf' => preg_replace('/\D/', '', (string) $request->cpf)]);
    $request->validate([
        'nome'     => 'required|string|max:255',
        'cpf'      => 'required|digits:11|unique:coordenadores,cpf,' . $coord->id,
        'cursos'   => 'nullable|array',
        'cursos.*' => 'exists:cursos,id',
    ], [
        'cpf.unique' => 'Já existe um coordenador com este CPF.',
        'cpf.digits' => 'O CPF deve ter 11 números.',
    ]);

    $coord->update([
        'nome' => $request->nome,
        'cpf' => $request->cpf,
    ]);

    //  ATUALIZA CURSOS
    $coord->cursos()->sync($request->cursos ?? []);

    return back()->with('success', 'Coordenador atualizado com sucesso');
}

    public function toggleCoordenador($id)
    {
        $coord = Coordenador::findOrFail($id);

        if ($coord->id === Auth::guard('coordenador')->id()) {
            return back()->with('error', 'Você não pode desativar o seu próprio usuário.');
        }

        $coord->ativo = !$coord->ativo;
        $coord->save();

        return back()->with('success', 'Status atualizado');
    }
}
