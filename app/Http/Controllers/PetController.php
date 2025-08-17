<?php

namespace App\Http\Controllers;

use App\Models\Breed;
use App\Models\Client;
use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pets = Pet::orderBy("id","desc")->paginate(10);
        return view("admin.pets.index", compact("pets"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::all();
        $breeds = Breed::all();

        return view ("admin.pets.create", compact ('clients', 'breeds'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'weight'     => 'nullable|string|max:50',
            'size'       => 'nullable|string|max:50',
            'gender'     => 'nullable|in:M,F',
            'status'     => 'required|in:A,I',
            'client_id'  => 'required|exists:clients,id',
            'breed_id'   => 'nullable|exists:breeds,id',
            'notes'      => 'nullable|string',
        ]);

        Pet::create($validated);

        return redirect()
            ->route('pets.index')
            ->with('success', 'Pet cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pet $pet)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pet $pet)
    {
        $clients = Client::all();
        $breeds = Breed::all();
        return view('admin.pets.edit', compact('pet', 'clients', 'breeds'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pet $pet)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'weight' => 'nullable|numeric',
            'size' => 'nullable|string|max:50',
            'gender' => 'nullable|in:M,F',
            'status' => 'required|in:A,I',
            'client_id' => 'nullable|exists:clients,id',
            'breed_id' => 'nullable|exists:breeds,id',
            'notes' => 'nullable|string',
        ]);

        $pet->update($request->all());

        return redirect()->route('pets.index')->with('success', 'Pet atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pet $pet)
    {
        //
    }
}
