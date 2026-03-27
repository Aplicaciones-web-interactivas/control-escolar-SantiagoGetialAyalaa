<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Horarios</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Gestión de Horarios</h1>
                <p class="text-slate-500 font-medium text-sm">Cronograma detallado de clases y docentes</p>
            </div>
            <a href="/horarios/create" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 active:scale-95">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Crear Horario
            </a>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-xl rounded-[2rem] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400">Materia</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400">Profesor</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400">Horario (Inicio - Fin)</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($horarios as $horario)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-5 font-bold text-slate-700">{{$horario->materia->nombre}}</td>
                            <td class="px-8 py-5">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 mr-3 text-xs font-bold uppercase">
                                        {{ substr($horario->usuario->nombre, 0, 2) }}
                                    </div>
                                    <span class="text-slate-600 font-medium">{{$horario->usuario->nombre}}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold tracking-tight">
                                    <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{$horario->hora_inicio}} — {{$horario->hora_fin}}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right space-x-2 whitespace-nowrap">
                                <a href="/horarios/edit/{{$horario->id}}" class="inline-block px-4 py-2 text-xs font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all shadow-sm">Editar</a>
                                <a href="/horarios/delete/{{$horario->id}}" class="inline-block px-4 py-2 text-xs font-bold text-red-500 bg-red-50 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm" onclick="return confirm('¿Eliminar este horario?')">Eliminar</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(count($horarios) == 0)
            <div class="p-20 text-center">
                <p class="text-slate-400 font-medium text-sm italic">No hay horarios programados para este ciclo.</p>
            </div>
            @endif
        </div>
    </div>

</body>
</html>