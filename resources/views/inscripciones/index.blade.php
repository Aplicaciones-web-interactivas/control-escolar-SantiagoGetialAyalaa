<h1>Inscripciones</h1>

<a href="/inscripciones/create">Nueva inscripción</a>

<table border="1">

<tr>
<th>Alumno</th>
<th>Grupo</th>
<th>Materia</th>
<th>Acciones</th>
</tr>

@foreach($inscripciones as $i)

<tr>

<td>{{$i->usuario->nombre}}</td>

<td>{{$i->grupo->nombre}}</td>

<td>{{$i->grupo->horario->materia->nombre}}</td>

<td>

<a href="/inscripciones/edit/{{$i->id}}">Editar</a>
<a href="/inscripciones/delete/{{$i->id}}">Eliminar</a>

</td>

</tr>

@endforeach

</table>