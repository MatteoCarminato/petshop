<?php

namespace App\Http\Controllers;

use App\Models\Breed;
use Illuminate\Http\Request;

class BreedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required|string|max:100',
        ], [
            'name.required' => 'O nome da raça é obrigatório.',
            'name.string' => 'O nome da raça deve ser uma string.',
            'name.max' => 'O nome da raça pode ter no máximo 100 caracteres.',
        ]);

        $breed = Breed::create([
            'name' => $request->name,
        ]);

        if ($request->ajax()) {
            return response()->json($breed);
        }

        return redirect()->back()->with('success', 'Raça cadastrada com sucesso!');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storeAjax(Request $request)
    {
        $request->validate([
        'name' => 'required|string|max:100',
        ], [
            'name.required' => 'O nome da raça é obrigatório.',
            'name.string' => 'O nome da raça deve ser uma string.',
            'name.max' => 'O nome da raça pode ter no máximo 100 caracteres.',
        ]);

        $breed = Breed::create([
            'name' => $request->name,
        ]);

        return response()->json($breed);
    }

    /**
     * Display the specified resource.
     */
    public function show(Breed $breed)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Breed $breed)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Breed $breed)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Breed $breed)
    {
        //
    }
}
