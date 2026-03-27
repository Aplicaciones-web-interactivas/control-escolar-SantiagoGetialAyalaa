<h1>Materias</h1>

<a href="/materias/create">Crear Materia</a>

<table border="1">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Clave</th>
<th>Acciones</th>
</tr>

@foreach($materias as $materia)

<tr>

<td>{{$materia->id}}</td>

<td>{{$materia->nombre}}</td>

<td>{{$materia->clave}}</td>

<td>

<a href="/materias/edit/{{$materia->id}}">Editar</a>

<a href="/materias/delete/{{$materia->id}}">Eliminar</a>

</td>

</tr>

@endforeach

</table>