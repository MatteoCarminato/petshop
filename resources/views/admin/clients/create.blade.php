@extends('admin.layout.app')

@section('title', 'Cadastrar Cliente')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h5 class="mb-4">Cadastrar Cliente</h5>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @include('admin.components.alerts')
                    <form method="POST" action="{{ route('clients.store') }}">
                        @csrf
                        <div class="row">
                            {{-- Name --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-8">
                                <input type="text" name="name" class="form-control" id="name" placeholder="Nome completo" required>
                                <label for="name">Nome</label>
                            </div>

                             {{-- Mobile --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-4">
                                <input type="text" name="mobile" class="form-control" id="mobile" placeholder="Celular">
                                <label for="mobile">Celular</label>
                            </div>


                            {{-- RG --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-6">
                                <input type="text" name="rg" class="form-control" id="rg" placeholder="RG">
                                <label for="rg">RG</label>
                            </div>

                            {{-- CPF --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-6">
                                <input type="text" name="cpf" class="form-control" id="cpf" placeholder="CPF">
                                <label for="cpf">CPF</label>
                            </div>

                            {{-- Phone --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-3">
                                <input type="text" name="phone" class="form-control" id="phone" placeholder="Telefone">
                                <label for="phone">Telefone</label>
                            </div>

                            {{-- Email --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-3">
                                <input type="email" name="email" class="form-control" id="email" placeholder="Email">
                                <label for="email">Email</label>
                            </div>


                            {{-- Gender --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-3">
                                <select name="gender" class="form-select" id="gender">
                                    <option value="">Selecione</option>
                                    <option value="M">Masculino</option>
                                    <option value="F">Feminino</option>
                                </select>
                                <label for="gender">Sexo</label>
                            </div>

                            {{-- Birth Date --}}
                            <div class="form-floating form-floating-outline mb-4 col-md-3">
                                <input type="date" name="birth_date" class="form-control" id="birth_date" placeholder="Data de Nascimento">
                                <label for="birth_date">Data de Nascimento</label>
                            </div>

                            {{-- Botões --}}
                            <div class="mb-4 d-flex justify-content-between">
                                <a href="{{ route('clients.index') }}" class="btn btn-secondary">Voltar</a>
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
