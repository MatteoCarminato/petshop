@extends('admin.layout.app')

@section('title', 'Cadastrar Pet')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h5 class="mb-4">Cadastrar Pet</h5>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('pets.store') }}">
                        @csrf
                        <div class="row">

                            {{-- Name --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-6">
                                <input type="text" name="name" class="form-control" id="name" placeholder="Nome do Pet" required>
                                <label for="name">Nome</label>
                            </div>

                            {{-- Weight --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-2">
                                <input type="number" name="weight" class="form-control" id="weight" placeholder="Peso">
                                <label for="weight">Peso</label>
                            </div>

                            {{-- Size --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-4">
                                <select name="size" class="form-select" id="size">
                                    <option value="">Selecione o Porte</option>
                                    <option value="Pequeno">Pequeno</option>
                                    <option value="Médio">Médio</option>
                                    <option value="Grande">Grande</option>
                                    <option value="Gigante">Gigante</option>
                                </select>
                                <label for="size">Porte</label>
                            </div>

                            {{-- Gender --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-6">
                                <select name="gender" class="form-select" id="gender">
                                    <option value="">Selecione</option>
                                    <option value="M">Masculino</option>
                                    <option value="F">Feminino</option>
                                </select>
                                <label for="gender">Sexo</label>
                            </div>

                            {{-- Status --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-6">
                                <select name="status" class="form-select" id="status">
                                    <option value="A" selected>Ativo</option>
                                    <option value="I">Inativo</option>
                                </select>
                                <label for="status">Status</label>
                            </div>

                            {{-- Client --}}
                            <div class="row mb-4">
                                {{-- Cliente --}}
                                <div class="col-md-6 d-flex align-items-end">
                                    <div class="flex-grow-1 me-2">
                                        <div class="form-floating form-floating-outline">
                                            <select name="client_id" class="select2 form-select" id="client_id" data-allow-clear="true">
                                                <option value="">Selecione um Cliente</option>
                                                @foreach($clients as $client)
                                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="client_id">Cliente</label>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#addClientModal">
                                        +
                                    </button>
                                </div>

                                {{-- Raça --}}
                                <div class="col-md-6 d-flex align-items-end">
                                    <div class="flex-grow-1 me-2">
                                        <div class="form-floating form-floating-outline">
                                            <select name="breed_id" class="select2 form-select" id="breed_id" data-allow-clear="true">
                                                <option value="">Selecione a Raça</option>
                                                @foreach($breeds as $breed)
                                                    <option value="{{ $breed->id }}">{{ $breed->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="breed_id">Raça</label>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#addBreedModal">
                                        +
                                    </button>
                                </div>
                            </div>

                            {{-- Notes --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-12">
                                <textarea name="notes" class="form-control" id="notes" placeholder="Observações" rows="3"></textarea>
                                <label for="notes">Observações</label>
                            </div>

                            {{-- Botões --}}
                            <div class="mb-4 d-flex justify-content-between">
                                <a href="{{ route('pets.index') }}" class="btn btn-secondary">Voltar</a>
                                <button type="submit" class="btn btn-primary">Cadastrar</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('admin.breeds.modal-create')
@include('admin.clients.modal-create')
@endsection
