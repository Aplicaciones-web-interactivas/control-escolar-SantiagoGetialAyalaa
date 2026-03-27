<h1>Crear grupo</h1>

@if($errors->any())
    <ul style="color:red">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

@if($horarios->isEmpty())
    <p style="color:red">No hay horarios registrados</p>
@endif

<form method="POST" action="/grupos/store">
@csrf

<label>Nombre del grupo</label>
<input type="text" name="nombre" required>

<br><br>

<label>Horario</label>
<select name="horario_id" required>

    <option value="">Seleccione un horario</option>

    @foreach($horarios as $horario)
        <option value="{{$horario->id}}">
            {{$horario->materia->nombre}} 
            - {{$horario->usuario->nombre}} 
            ({{$horario->hora_inicio}} - {{$horario->hora_fin}})
        </option>
    @endforeach

</select>

<br><br>

<button>Guardar</button>

</form>