<h1>Calificaciones</h1>

<a href="/calificaciones/create">Nueva calificación</a>

<table border="1">

<tr>
<th>Alumno</th>
<th>Grupo</th>
<th>Nota</th>
<th>Acciones</th>
</tr>

@foreach($calificaciones as $c)

<tr>

<td>{{$c->inscripcion->usuario->nombre}}</td>

<td>{{$c->inscripcion->grupo->nombre}}</td>

<td>{{$c->calificacion}}</td>

<td>

<a href="/calificaciones/edit/{{$c->id}}">Editar</a>
<a href="/calificaciones/delete/{{$c->id}}">Eliminar</a>

</td>

</tr>

@endforeach

</table>