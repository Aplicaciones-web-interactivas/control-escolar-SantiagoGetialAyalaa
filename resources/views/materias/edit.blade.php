<h1>Editar Materia</h1>

<form action="/materias/update/{{$materia->id}}" method="POST">

@csrf

<input type="text" name="nombre" value="{{$materia->nombre}}">

<input type="text" name="clave" value="{{$materia->clave}}">

<button>Actualizar</button>

</form>