<h1>Crear horario</h1>

@if($errors->any())
    <ul style="color:red">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/horarios/store">
@csrf

<label>Materia</label>
<select name="materia_id" required>
    <option value="">Seleccione</option>
    @foreach($materias as $materia)
        <option value="{{$materia->id}}">
            {{$materia->nombre}}
        </option>
    @endforeach
</select>

<br><br>

<label>Profesor</label>
<select name="usuario_id" required>
    <option value="">Seleccione</option>
    @foreach($usuarios as $usuario)
        <option value="{{$usuario->id}}">
            {{$usuario->nombre}}
        </option>
    @endforeach
</select>

<br><br>

<label>Hora inicio</label>
<input type="time" name="hora_inicio" required>

<br><br>

<label>Hora fin</label>
<input type="time" name="hora_fin" required>

<br><br>

<button>Guardar</button>

</form>