@extends('admin.layout.app')

@section('title', 'Cadastrar Funcionário')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h5 class="mb-4">Cadastrar Funcionário</h5>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf
                        <div class="row">

                            {{-- Nome --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-6">
                                <input type="text" name="name" class="form-control" id="name" placeholder="Nome completo" required>
                                <label for="name">Nome</label>
                            </div>

                            {{-- Email --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-6">
                                <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                                <label for="email">Email</label>
                            </div>

                            {{-- Senha --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-6">
                                <input type="password" name="password" class="form-control" id="password" placeholder="Senha" required>
                                <label for="password">Senha</label>
                            </div>

                            {{-- Botões --}}
                            <div class="mb-4 d-flex justify-content-between col-12">
                                <a href="{{ route('users.index') }}" class="btn btn-secondary">Voltar</a>
                                <button type="submit" class="btn btn-primary">Cadastrar</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
