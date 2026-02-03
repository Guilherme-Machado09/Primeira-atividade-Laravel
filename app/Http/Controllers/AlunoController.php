<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    public function index()
    {
        $alunos = Aluno::orderByDesc('id')->get();
        return view('aluno.index', compact('alunos'));
    }

    public function create()
    {
        return view('alunos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validade([
            'nome' => ['required', 'string', 'min:3'],
            'email' => ['required' , 'email' , 'unique:aluno'],
            'data_nascimento' => ['required', 'date'],
        ]);

        Aluno::create([
            'nome' => $validated['nome'],
            'email' => $validated['email'],
            'data_nascimento' => $validated['data_nascimento'],
        ]);

        return redirect()->route('aluno.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
