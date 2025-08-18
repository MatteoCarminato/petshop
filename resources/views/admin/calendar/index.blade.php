@extends('admin.layout.app')

@section('title', 'Painel')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
  <div class="card app-calendar-wrapper">
    <div class="col app-calendar-content">
        <div class="card shadow-none border-0">
          <div class="card-body pb-0">
            <!-- FullCalendar -->
            <div id="calendar"></div>
          </div>
        </div>
        <div class="app-overlay"></div>
      </div>
  </div>
</div>

<div class="modal fade" id="modal-create" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Agendar Evento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label for="create-resource" class="form-label">Funcionário</label>
            <select id="create-resource" class="form-select">
                @foreach($resources as $resource)
                <option value="{{ $resource->id }}">{{ $resource->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
          <label for="create-start" class="form-label">Início</label>
          <input type="datetime-local" id="create-start" class="form-control" />
        </div>
        <div class="mb-3">
          <label for="create-end" class="form-label">Término</label>
          <input type="datetime-local" id="create-end" class="form-control" />
        </div>
        <button type="button" class="btn btn-primary" id="btn-salvar">Agendar</button>
      </div>
    </div>
  </div>
</div>

{{-- <script>

    var SITEURL = "{{ url('/') }}";

    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');

        var resources = [
            @foreach($resources as $user)
                { id: '{{ $user->id }}', title: '{{ addslashes($user->name) }}' },
            @endforeach
        ];

        var calendar = new FullCalendar.Calendar(calendarEl, {
            schedulerLicenseKey: 'CC-Attribution-NonCommercial-NoDerivatives',
            nowIndicator: true,
            editable: true,
            selectable: true,
            navLinks: true,
            timeZone: 'America/Sao_Paulo',
            locale: 'pt-br',
            initialView: 'resourceTimeGridDay',
            eventColor: 'gray',
            resources: resources,
            headerToolbar: {
                left: 'prev,next',
                center: 'title',
                right: 'resourceTimeGridDay,resourceTimeGridWeek,dayGridMonth'
            },
            events: "{{ route('calendars.event') }}",
            dateClick: function (info) {
                const start = moment(info.dateStr).format('YYYY-MM-DDTHH:mm');
                const end = moment(info.dateStr).add(30, 'minutes').format('YYYY-MM-DDTHH:mm');

                document.getElementById('create-start').value = start;
                document.getElementById('create-end').value = end;

                const resourceIdInput = document.getElementById('create-resource');
                if (info.resource && resourceIdInput) {
                    resourceIdInput.value = info.resource.id;
                } else if (resourceIdInput) {
                    resourceIdInput.value = '';
                }

                const modal = new bootstrap.Modal(document.getElementById('modal-create'));
                modal.show();
            }

            eventClick: function (info) {
                let id_event = info.event._def['publicId'];
                let _token = document.getElementsByName("_token")[0].value;
                document.getElementById('id').value = id_event;

                $.ajax({
                    method: "get",
                    url: SITEURL + '/calendars/' + id_event + '/edit',
                    data: {
                        _token: _token
                    },
                    success: function (response) {
                        document.getElementById('update-title').value = response.data.title;
                        document.getElementById('update-description').value = response.data.description;
                        document.getElementById('update-start').value = response.data.start;
                        document.getElementById('update-end').value = response.data.end;
                        document.getElementById('update-color').value = response.data.color;
                        document.getElementById('update-resource').value = response.data.resourceId;
                        document.getElementById('update-status').value = response.data.status;

                        var myModal = new bootstrap.Modal(document.getElementById('modal-update'))
                        myModal.show()
                    }
                });
            },
            eventDrop: function (info) {
                if (!confirm("Você solicitou a alteração: " + info.event.title +
                    "\nO evento será alterado para a data: " + moment(info.event.startStr).format(
                        'DD-MM-YYYY HH:mm:ss')))
                {
                    info.revert();
                } else {
                    console.log(info)
                    let id_event = info.event._def['publicId'];
                    let _token = document.getElementsByName("_token")[0].value;
                    let start = moment(info.event.startStr).format('YYYY-MM-DD\THH:mm');
                    let end = moment(info.event.endStr).format('YYYY-MM-DD\THH:mm');
                    let resource = info.event._def.resourceIds[0];
                    $.ajax({
                        url: "#",
                        method: "post",
                        data: {
                            id: id_event,
                            resourceId:resource,
                            start: start,
                            end: end,
                            _token: _token
                        },
                        success: function (result) {
                            alert('deu bom');
                        }
                    });
                }
            },
            eventResize: function (info) {
                let id_event = info.event._def['publicId'];
                let _token = document.getElementsByName("_token")[0].value;
                let end = moment(info.event.endStr).format('YYYY-MM-DD\THH:mm');

                $.ajax({
                    url: "#",
                    method: "post",
                    data: {
                        id: id_event,
                        end: end,
                        _token: _token
                    },
                    success: function (result) {
                        alert("atualização ok");
                    }
                });
            },
        });
        calendar.render();
    });
</script> --}}

<script>
var SITEURL = "{{ url('/') }}";
var calendar;

document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');

    var resources = [
        @foreach($resources as $user)
            { id: '{{ $user->id }}', title: '{{ addslashes($user->name) }}' },
        @endforeach
    ];

    // Inicializa o calendário
    calendar = new FullCalendar.Calendar(calendarEl, {
        schedulerLicenseKey: 'CC-Attribution-NonCommercial-NoDerivatives',
        nowIndicator: true,
        editable: true,
        selectable: true,
        navLinks: true,
        locale: 'pt-br',
        initialView: 'resourceTimeGridDay',
        eventColor: 'gray',
        resources: resources,
        headerToolbar: {
            left: 'prev,next',
            center: 'title',
            right: 'resourceTimeGridDay,resourceTimeGridWeek,dayGridMonth'
        },
            buttonText: {
            today: 'Hoje',
            month: 'Mês',
            week: 'Semana',
            day: 'Dia'
        },
        events: function(fetchInfo, successCallback, failureCallback) {
            const start = fetchInfo.start.toISOString();
            const end = fetchInfo.end.toISOString();

            fetch(`{{ route('calendars.event') }}?start=${start}&end=${end}`)
                .then(res => res.json())
                .then(data => successCallback(data))
                .catch(err => failureCallback(err));
        },
        dateClick: function(info) {
            var startInput = document.getElementById('create-start');
            var endInput = document.getElementById('create-end');

            if(startInput && endInput) {
                startInput.value = moment(info.date).format('YYYY-MM-DDTHH:mm');
                endInput.value = moment(info.date).add(30, 'minutes').format('YYYY-MM-DDTHH:mm');

                // Abre a modal
                var myModal = new bootstrap.Modal(document.getElementById('modal-create'));
                myModal.show();
            }
        }
    });

    calendar.render();

    const btnSalvar = document.getElementById('btn-salvar');
    btnSalvar.addEventListener('click', function() {
        const start = document.getElementById('create-start').value;
        const end = document.getElementById('create-end').value;
        const resourceId = document.getElementById('create-resource').value;

        if(!start || !end) {
            alert('Preencha início e término');
            return;
        }

        fetch("{{ route('calendars.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                title: 'Evento teste', // valor default
                start: start,
                end: end,
                resourceId: resourceId,
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.id) {
                // Adiciona no FullCalendar
                calendar.addEvent({
                    id: data.id,
                    title: data.title,
                    start: data.start,
                    end: data.end,
                    resourceId: resourceId
                });

                // Fecha modal e limpa inputs
                var myModal = bootstrap.Modal.getInstance(document.getElementById('modal-create'));
                myModal.hide();
                document.getElementById('create-start').value = '';
                document.getElementById('create-end').value = '';
            } else {
                alert('Erro ao salvar evento.');
            }
        })
        .catch(err => console.error(err));
    });
});
</script>



@endsection
