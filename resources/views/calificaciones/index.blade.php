<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calificaciones</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-8">

    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Registro de Calificaciones</h1>
                <p class="text-slate-500 font-medium text-sm">Panel de control de notas y rendimiento</p>
            </div>
            <a href="/calificaciones/create" class="inline-flex items-center justify-center px-6 py-3 bg-emerald-600 text-white rounded-2xl font-bold hover:bg-emerald-700 transition-all shadow-lg active:scale-95">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Asignar Nueva Nota
            </a>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2.5rem] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-6 text-xs font-bold uppercase tracking-wider text-slate-400">Alumno</th>
                            <th class="px-8 py-6 text-xs font-bold uppercase tracking-wider text-slate-400">Grupo / Materia</th>
                            <th class="px-8 py-6 text-xs font-bold uppercase tracking-wider text-slate-400">Calificación</th>
                            <th class="px-8 py-6 text-xs font-bold uppercase tracking-wider text-slate-400 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($calificaciones as $c)
                        <tr class="hover:bg-emerald-50/30 transition-all group">
                            <td class="px-8 py-6">
                                <div class="font-bold text-slate-800">{{$c->inscripcion->usuario->nombre}}</div>
                                <div class="text-xs text-slate-400 font-mono italic">ID: #{{$c->id}}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{$c->inscripcion->grupo->nombre}}</div>
                                <div class="text-xs text-indigo-500 font-semibold">{{$c->inscripcion->grupo->horario->materia->nombre}}</div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="inline-flex items-center px-4 py-2 bg-emerald-100 text-emerald-700 rounded-xl text-lg font-black tracking-tighter">
                                    {{ number_format($c->calificacion, 1) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right whitespace-nowrap">
                                <div class="flex justify-end gap-3">
                                    <a href="/calificaciones/edit/{{$c->id}}" class="p-2 text-slate-400 hover:text-indigo-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </a>
                                    <a href="/calificaciones/delete/{{$c->id}}" class="p-2 text-slate-400 hover:text-red-500 transition-colors" onclick="return confirm('¿Eliminar esta calificación?')">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(count($calificaciones) == 0)
                <div class="py-20 text-center">
                    <p class="text-slate-400 font-medium">Aún no hay calificaciones cargadas en el sistema.</p>
                </div>
            @endif
        </div>
    </div>

</body>
</html>