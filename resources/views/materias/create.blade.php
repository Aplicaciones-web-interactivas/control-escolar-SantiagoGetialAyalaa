<h1>Crear Materia</h1>

<form action="/materias/store" method="POST">

@csrf

<input type="text" name="nombre" placeholder="Nombre">

<input type="text" name="clave" placeholder="Clave">

<button>Guardar</button>

</form>