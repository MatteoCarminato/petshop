<!-- Modal para adicionar Cliente -->
<div class="modal fade" id="addClientModal" tabindex="-1" aria-labelledby="addClientModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addClientForm">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="addClientModalLabel">Cadastrar Cliente</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                <label for="client_name" class="form-label">Nome do Cliente</label>
                <input type="text" class="form-control" id="client_name" name="name" placeholder="Nome completo" required>
            </div>
            <div class="mb-3">
                <label for="client_mobile" class="form-label">Celular</label>
                <input type="text" class="form-control" id="client_mobile" name="mobile" placeholder="(00) 00000-0000">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            <button type="submit" class="btn btn-primary">Salvar</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('addClientForm');
    form.addEventListener('submit', function(e){
        e.preventDefault();

        let name = document.getElementById('client_name').value;
        let mobile = document.getElementById('client_mobile').value;
        let token = document.querySelector('input[name="_token"]').value;

        fetch('{{ route("clients.storeAjax") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ name: name, mobile: mobile })
        })
        .then(response => response.json())
        .then(data => {
            if(data.id) {
                let select = $('#client_id');
                let newOption = new Option(data.name, data.id, true, true);
                select.append(newOption).trigger('change'); // atualiza o Select2
                $('#addClientModal').modal('hide'); // fecha a modal
                $('#client_name').val(''); // limpa input
                $('#client_mobile').val(''); // limpa input
            } else {
                alert('Erro ao cadastrar cliente.');
            }
        })
        .catch(err => console.error(err));
    });
});
</script>
