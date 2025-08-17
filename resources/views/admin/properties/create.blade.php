@extends('admin.layout.app')

@section('title', 'Cadastrar Propriedade')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h5>Cadastrar Propriedade</h5>
    <div class="row g-6">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
                        @csrf
                        {{-- Título completo ocupa a linha inteira --}}
                        <div class="row mb-4">
                            <label class="col-md-2 col-form-label">Título</label>
                            <div class="col-md-10">
                                <input type="text" name="title" class="form-control" placeholder="Ex: Apartamento Luxo Copacabana" required />
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label class="col-md-2 col-form-label">Título Completo</label>
                            <div class="col-md-10">
                                <input type="text" name="full_title" class="form-control" placeholder="Ex: Apartamento Luxo Copacabana - 3 Suítes" />
                            </div>
                        </div>

                        {{-- Código, Cidade, Estado lado a lado --}}
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="col-form-label">Código</label>
                                <input type="text" name="code" class="form-control" placeholder="EX123" required />
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label">Cidade</label>
                                <input type="text" name="city" class="form-control" placeholder="Rio de Janeiro" required />
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label">Estado (UF)</label>
                                <input type="text" name="state" class="form-control" placeholder="RJ" maxlength="2" required />
                            </div>
                        </div>

                        {{-- Quartos, Suítes, Banheiros, Vagas lado a lado --}}
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label class="col-form-label">Dormitórios</label>
                                <input type="number" name="bedrooms" class="form-control" min="0" />
                            </div>
                            <div class="col-md-3">
                                <label class="col-form-label">Suítes</label>
                                <input type="number" name="suite" class="form-control" min="0" />
                            </div>
                            <div class="col-md-3">
                                <label class="col-form-label">Banheiros</label>
                                <input type="number" name="bathrooms" class="form-control" min="0" />
                            </div>
                            <div class="col-md-3">
                                <label class="col-form-label">Vagas</label>
                                <input type="number" name="parking_spaces" class="form-control" min="0" />
                            </div>
                        </div>

                        {{-- Preço, Condomínio, IPTU lado a lado --}}
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="col-form-label">Preço</label>
                                <input type="text" name="price" class="form-control" placeholder="R$ 500.000,00" />
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label">Condomínio</label>
                                <input type="text" name="condo_fee" class="form-control" placeholder="R$ 750,00" />
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label">IPTU</label>
                                <input type="text" name="iptu" class="form-control" placeholder="R$ 1.200,00" />
                            </div>
                        </div>

                        {{-- Área total e útil lado a lado --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="col-form-label">Área Total (m²)</label>
                                <input type="text" name="area_total" class="form-control" placeholder="Ex: 120.50" />
                            </div>
                            <div class="col-md-6">
                                <label class="col-form-label">Área Útil (m²)</label>
                                <input type="text" name="area_usable" class="form-control" placeholder="Ex: 100.00" />
                            </div>
                        </div>

                        {{-- Endereço e CEP lado a lado --}}
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <label class="col-form-label">Endereço</label>
                                <input type="text" name="address" class="form-control" placeholder="Rua Exemplo, 123" />
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label">CEP</label>
                                <input type="text" name="zip" class="form-control" placeholder="00000-000" />
                            </div>
                        </div>

                        {{-- Latitude e Longitude lado a lado --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="col-form-label">Latitude</label>
                                <input type="text" name="lat" class="form-control" placeholder="-22.9876543" />
                            </div>
                            <div class="col-md-6">
                                <label class="col-form-label">Longitude</label>
                                <input type="text" name="lng" class="form-control" placeholder="-43.1234567" />
                            </div>
                        </div>

                        {{-- Descrição ocupa linha inteira --}}
                        <div class="row mb-4">
                            <label class="col-md-2 col-form-label">Descrição</label>
                            <div class="col-md-10">
                                <textarea name="description" class="form-control" rows="4" placeholder="Descrição completa da propriedade..."></textarea>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="row mb-4">
                            <label class="col-md-2 col-form-label">Status</label>
                            <div class="col-md-10">
                                <select name="status" class="form-select">
                                    <option value="draft">Rascunho</option>
                                    <option value="active">Ativo</option>
                                    <option value="paused">Pausado</option>
                                    <option value="sold">Vendido</option>
                                    <option value="rented">Alugado</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label class="col-md-2 col-form-label">Fotos</label>
                            <input class="form-control" name="photos" type="file" id="formFileMultiple" multiple="multiple" />
                        </div>
                        <div class="row">
                            <div class="col-md-12">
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
