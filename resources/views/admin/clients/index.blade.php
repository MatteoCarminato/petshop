@extends('admin.layout.app')

@section('title', 'Clientes')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Lista de Clientes</h5>
      <a href="{{ route('clients.create') }}" class="btn btn-primary">
        <i class="ri-user-add-line me-1"></i> Novo Cliente
      </a>
    </div>

    <div class="table-responsive text-nowrap">
        @include('admin.components.alerts')
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>Nome</th>
                <th>Celular</th>
                <th>Pets</th>
                <th>Último Agendamento</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($clients as $client)
                <tr>
                <td class="fw-semibold">
                    <i class="ri-user-line text-primary me-2"></i> {{ $client->name }}
                </td>
                <td>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $client->mobile) }}?text={{ urlencode('Olá aqui é do Petshop, tudo bom ?') }}"
                        target="_blank">
                            {{ $client->mobile }} <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </td>
                    <td>
                        <ul class="list-unstyled m-0 avatar-group d-flex align-items-center">
                            @if($client->pets && $client->pets->count())
                                @foreach($client->pets as $pet)
                                    <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up"  title="{{ $pet->name }}">
                                        <img src="{{ $pet->photo ?? asset('assets/img/avatars/1.png') }}" alt="Avatar" class="rounded-circle" />
                                    </li>
                                @endforeach
                            @else
                                <span class="text-muted">Sem pets</span>
                            @endif
                        </ul>
                    </td>
                    <td>
                        @php
                        $lastAppointment = $client->calendars()->latest('start')->first();
                        @endphp
                        @if($lastAppointment)
                        <span class="badge bg-label-success">
                            {{ \Carbon\Carbon::parse($lastAppointment->start)->format('d/m/Y H:i') }}
                        </span>
                        @else
                        <span class="text-muted">Nenhum</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                        <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Deseja realmente excluir?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    Nenhum cliente encontrado.
                </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex justify-content-end">
      {{ $clients->links() }}
    </div>
  </div>
</div>
@endsection
