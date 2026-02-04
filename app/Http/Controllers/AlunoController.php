<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    public function index()
    {
        $alunos = Aluno::orderByDesc('id')->get();
        return view('alunos.index', compact('alunos'));
    }

    public function create()
    {
        return view('alunos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'min:3'],
            'email' => ['required' , 'email' , 'unique:alunos'],
            'data_nascimento' => ['required', 'date'],
        ]);

        Aluno::create([
            'nome' => $validated['nome'],
            'email' => $validated['email'],
            'data_nascimento' => $validated['data_nascimento'],
        ]);

        return redirect()->route('alunos.index');
    }

    public function edit(Aluno $aluno)
    {
        return view('alunos.edit', compact('aluno'));
    }

    public function update(Request $request, Aluno $aluno)
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'min:3'],
            'email' => ['required', 'email', 'unique:alunos,email,' . $aluno->id],
            'data_nascimento' => ['required', 'date'],
        ]);

        $aluno->update([
            'nome' => $validated['nome'],
            'email' => $validated['email'],
            'data_nascimento' => $validated['data_nascimento'],
        ]);

        return redirect()->route('alunos.index');
    }

    public function destroy(Aluno $aluno)
    {
        $aluno->delete();
        return redirect()->route('alunos.index');
    }
}
