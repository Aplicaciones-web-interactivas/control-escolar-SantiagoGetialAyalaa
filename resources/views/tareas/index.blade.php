<h2>Tareas disponibles</h2>

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($tareas as $t)
    <form action="/entregas/store" method="POST" enctype="multipart/form-data">
        @csrf

        <p>{{ $t->titulo }} - {{ $t->grupo->nombre }}</p>

        <input type="hidden" name="tarea_id" value="{{ $t->id }}">

        <input type="file" name="archivo" required>

        <button>Subir PDF</button>
    </form>
@endforeach