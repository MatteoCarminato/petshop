<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClientsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::orderBy("id","desc")->paginate(10);

        return view("admin.clients.index", compact("clients"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.clients.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Client::create([
            'name' => $data['name'],
            'rg' => $data['rg'] ?? null,
            'cpf' => $data['cpf'] ?? null,
            'phone' => $data['phone'] ?? null,
            'mobile' => $data['mobile'] ?? null,
            'email' => $data['email'] ?? null,
            'gender' => $data['gender'] ?? null,
            'birth_date' => $data['birth_date'] ?? null,
        ]);

        return redirect()->route('clients.create')->with('success', 'Cliente cadastrado com sucesso!');
    }

    /**
     * Store a newly created Client via Ajax.
     */
    public function storeAjax(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'mobile' => 'nullable|string|max:20',
        ], [
            'name.required' => 'O nome do cliente é obrigatório.',
            'name.string' => 'O nome do cliente deve ser uma string.',
            'name.max' => 'O nome do cliente pode ter no máximo 100 caracteres.',
            'mobile.string' => 'O celular deve ser uma string.',
            'mobile.max' => 'O celular pode ter no máximo 20 caracteres.',
        ]);

        $client = Client::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
        ]);

        return response()->json($client);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $cliente)
    {
        return view('admin.clients.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $cliente)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'mobile'      => 'nullable|string|max:20',
            'rg'          => 'nullable|string|max:20',
            'cpf'         => 'nullable|string|max:20',
            'phone'       => 'nullable|string|max:20',
            'email'       => 'nullable|email|max:255',
            'gender'      => 'nullable|in:M,F',
            'birth_date'  => 'nullable|date',
        ]);

        $cliente->update($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $cliente)
    {
        try {
            $cliente->delete();

            return redirect()->route('clients.index')
                            ->with('success', 'Cliente excluído com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('clients.index')
                            ->with('error', 'Erro ao excluir o cliente: ' . $e->getMessage());
        }
    }
}
