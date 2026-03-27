<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Grupos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-8">

    <div class="max-w-7xl mx-auto">
        
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center text-emerald-700 font-bold animate-fade-in-down">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Grupos Académicos</h1>
                <p class="text-slate-500 font-medium text-sm">Organización de secciones y horarios por materia</p>
            </div>
            <a href="/grupos/create" class="inline-flex items-center justify-center px-6 py-4 bg-slate-900 text-white rounded-2xl font-bold hover:bg-indigo-600 transition-all shadow-xl active:scale-95">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Registrar Nuevo Grupo
            </a>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2.5rem] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-6 text-xs font-bold uppercase tracking-wider text-slate-400">Grupo</th>
                            <th class="px-8 py-6 text-xs font-bold uppercase tracking-wider text-slate-400">Materia / Profesor</th>
                            <th class="px-8 py-6 text-xs font-bold uppercase tracking-wider text-slate-400">Horario</th>
                            <th class="px-8 py-6 text-xs font-bold uppercase tracking-wider text-slate-400 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($grupos as $grupo)
                        <tr class="hover:bg-indigo-50/30 transition-all group">
                            <td class="px-8 py-6">
                                <span class="text-lg font-bold text-slate-800">{{$grupo->nombre}}</span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="font-bold text-indigo-600">{{$grupo->horario->materia->nombre}}</div>
                                <div class="text-sm text-slate-500">Prof. {{$grupo->horario->usuario->nombre}}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="inline-flex items-center px-4 py-1.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold uppercase tracking-tight">
                                    {{$grupo->horario->hora_inicio}} — {{$grupo->horario->hora_fin}}
                                </div>
                            </td>
                            <td class="px-8 py-6 text-right whitespace-nowrap">
                                <div class="flex justify-end gap-2">
                                    <a href="/grupos/edit/{{$grupo->id}}" class="p-2.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all" title="Editar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <a href="/grupos/delete/{{$grupo->id}}" class="p-2.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all" onclick="return confirm('¿Eliminar este grupo definitivamente?')" title="Eliminar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(count($grupos) == 0)
                <div class="py-20 text-center">
                    <p class="text-slate-400 font-medium">No hay grupos configurados todavía.</p>
                </div>
            @endif
        </div>
    </div>

</body>
</html>