@extends('admin.layout.app')

@section('title', 'Pets')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Lista de Pets</h5>
      <a href="{{ route('pets.create') }}" class="btn btn-primary">
        <i class="ri-add-line me-1"></i> Novo Pet
      </a>
    </div>

    <div class="table-responsive text-nowrap">
        @include('admin.components.alerts')
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>Nome</th>
                <th>Cliente</th>
                <th>Raça</th>
                <th>Porte</th>
                <th>Status</th>
                <th class="text-center">Ações</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($pets as $pet)
                <tr>
                    <td class="fw-semibold">
                        <i class="ri-heart-pulse-line text-success me-2"></i> {{ $pet->name }}
                    </td>
                    <td>
                        @if($pet->client)
                            {{ $pet->client->name }}
                        @else
                            <span class="text-muted">Sem cliente</span>
                        @endif
                    </td>
                    <td>
                        @if($pet->breed)
                            {{ $pet->breed->name }}
                        @else
                            <span class="text-muted">Sem raça</span>
                        @endif
                    </td>
                    <td>{{ $pet->size ?? '-' }}</td>
                    <td>
                        @if($pet->status === 'A')
                            <span class="badge bg-label-success">Ativo</span>
                        @else
                            <span class="badge bg-label-secondary">Inativo</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="{{ route('pets.edit', $pet->id) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" onsubmit="return confirm('Deseja realmente excluir?')">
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
                    <td colspan="6" class="text-center text-muted py-4">
                        Nenhum pet encontrado.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex justify-content-end">
      {{ $pets->links() }}
    </div>
  </div>
</div>
@endsection
