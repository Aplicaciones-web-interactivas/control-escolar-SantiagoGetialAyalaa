<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Entregas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-8 text-slate-700">

    <div class="max-w-4xl mx-auto">
        <div class="mb-10">
            <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Revisiones de Tarea</h2>
            <p class="text-slate-500 font-medium">Lista de trabajos enviados por los alumnos</p>
        </div>

        @if($tarea->entregas->isEmpty())
            <div class="bg-white/80 backdrop-blur-xl border-2 border-dashed border-slate-200 rounded-[2rem] p-20 text-center">
                <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <p class="text-slate-400 font-bold">Aún no se han registrado entregas.</p>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($tarea->entregas as $e)
                <div class="bg-white/80 backdrop-blur-xl border border-slate-200 p-6 rounded-[2rem] shadow-sm hover:shadow-xl hover:border-indigo-100 transition-all group">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 font-bold uppercase">
                                {{ substr($e->alumno->nombre, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Alumno</p>
                                <p class="text-lg font-extrabold text-slate-800 leading-tight">{{ $e->alumno->nombre }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-slate-50">
                        <a href="{{ asset('storage/' . $e->archivo) }}" target="_blank" 
                           class="flex items-center justify-center w-full py-3 bg-slate-50 text-slate-600 font-bold rounded-xl hover:bg-red-50 hover:text-red-600 transition-all group-hover:bg-indigo-600 group-hover:text-white">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            Ver Documento PDF
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>