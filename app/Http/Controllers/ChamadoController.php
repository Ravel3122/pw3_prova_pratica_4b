<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use Illuminate\Http\Request;

class ChamadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chamados = Chamado::orderBy('id', 'desc')->get();
        return view('chamados.index', compact('chamados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('chamados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dadosValidados = $request->validate([
            'titulo' => 'required|min:5|max:255',
            'laboratorio' => 'required|min:3|max:100',
            'prioridade' => 'required',
            'status' => 'required',
        ]);
        Chamado::create($dadosValidados);
        return redirect()->route('chamados.index')->with('sucesso', 'Chamado registrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Chamado $chamado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chamado $chamado)
    {
        return view('chamados.edit', compact('chamado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chamado $chamado)
    {
        $dadosValidados = $request->validate([
            'titulo' => 'required|min:5|max:255',
            'laboratorio' => 'required|min:3|max:100',
            'prioridade' => 'required',
            'status' => 'required',
        ]);
        $chamado->update($dadosValidados);
        return redirect()->route('chamados.index')->with('successo', 'Chamado atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chamado $chamado)
    {
        $chamado->delete();

        return redirect()->route('chamados.index')->with('successo', 'Chamado excluído com sucesso!');
    }
}
