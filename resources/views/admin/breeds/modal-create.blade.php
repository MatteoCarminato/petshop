<!-- Modal -->
<div class="modal fade" id="addBreedModal" tabindex="-1" aria-labelledby="addBreedModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addBreedForm">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="addBreedModalLabel">Cadastrar Raça</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                <label for="breed_name" class="form-label">Nome da Raça</label>
                <input type="text" class="form-control" id="breed_name" name="name" placeholder="Ex: Labrador" required>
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
    const form = document.getElementById('addBreedForm');
    form.addEventListener('submit', function(e){
        e.preventDefault();

        let name = document.getElementById('breed_name').value;
        let token = document.querySelector('input[name="_token"]').value;

        fetch('{{ route("breeds.storeAjax") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ name: name })
        })
        .then(response => response.json())
        .then(data => {
            if(data.id) {
                let select = $('#breed_id');
                let newOption = new Option(data.name, data.id, true, true);
                select.append(newOption).trigger('change'); // atualiza o Select2
                $('#addBreedModal').modal('hide'); // fecha a modal
                $('#breed_name').val(''); // limpa input
            } else {
                alert('Erro ao cadastrar raça.');
            }
        })
        .catch(err => console.error(err));
    });
});
</script>
