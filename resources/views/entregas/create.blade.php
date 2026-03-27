<h2>Subir Entrega</h2>

@if($errors->any())
    <ul style="color:red">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="/entregas/store" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Tarea:</label>
    <select name="tarea_id">
        @foreach($tareas as $t)
            <option value="{{ $t->id }}">
                {{ $t->titulo }} - {{ $t->grupo->nombre }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Archivo PDF:</label>
    <input type="file" name="archivo" required>

    <br><br>

    <button type="submit">Subir</button>
</form>