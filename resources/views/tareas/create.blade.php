<h2>Crear tarea</h2>

@if($errors->any())
    <ul style="color:red">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="/tareas/store" method="POST">
    @csrf

    <label>Título</label>
    <input type="text" name="titulo" required>

    <br><br>

    <label>Descripción</label>
    <textarea name="descripcion"></textarea>

    <br><br>

    <label>Grupo</label>
    <select name="grupo_id" required>
        @foreach($grupos as $g)
            <option value="{{ $g->id }}">{{ $g->nombre }}</option>
        @endforeach
    </select>

    <br><br>

    <label>Fecha entrega</label>
    <input type="date" name="fecha_entrega" required>

    <br><br>

    <button type="submit">Guardar</button>
</form>