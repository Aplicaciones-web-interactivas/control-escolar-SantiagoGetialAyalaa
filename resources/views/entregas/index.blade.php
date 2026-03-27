<h2>Tareas disponibles</h2>

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($tareas as $t)

    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        
        <p><strong>{{ $t->titulo }}</strong></p>
        <p>Grupo: {{ $t->grupo->nombre }}</p>
        <p>Fecha: {{ $t->fecha_entrega }}</p>

        <form action="/entregas/store" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="tarea_id" value="{{ $t->id }}">

            <input type="file" name="archivo" required>

            <button type="submit">Subir PDF</button>
        </form>

    </div>

@endforeach