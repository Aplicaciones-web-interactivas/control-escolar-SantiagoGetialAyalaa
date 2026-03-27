<h2>Entregas de la tarea</h2>

@if($tarea->entregas->isEmpty())
    <p>No hay entregas todavía.</p>
@endif

@foreach($tarea->entregas as $e)
    <div style="border:1px solid #ccc; padding:10px; margin:10px;">
        
        <p><strong>Alumno:</strong> {{ $e->alumno->nombre }}</p>

        <a href="{{ asset('storage/' . $e->archivo) }}" target="_blank">
            Ver PDF
        </a>

    </div>
@endforeach