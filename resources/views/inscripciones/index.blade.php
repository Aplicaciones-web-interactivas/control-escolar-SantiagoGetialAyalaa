<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inscripciones</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Inscripciones</h1>
                <p class="text-slate-500 font-medium text-sm">Control de alumnos inscritos por materia y grupo</p>
            </div>
            <a href="/inscripciones/create" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg active:scale-95">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                Nueva inscripción
            </a>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-xl rounded-[2.5rem] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400">Alumno</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400">Grupo</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400">Materia</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($inscripciones as $i)
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="px-8 py-5 font-bold text-slate-700 italic">{{$i->usuario->nombre}}</td>
                            <td class="px-8 py-5">
                                <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg text-xs font-bold tracking-widest">{{$i->grupo->nombre}}</span>
                            </td>
                            <td class="px-8 py-5 font-semibold text-indigo-600">{{$i->grupo->horario->materia->nombre}}</td>
                            <td class="px-8 py-5 text-right space-x-2 whitespace-nowrap">
                                <a href="/inscripciones/edit/{{$i->id}}" class="px-4 py-2 text-xs font-bold text-slate-500 bg-white border border-slate-200 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm">Editar</a>
                                <a href="/inscripciones/delete/{{$i->id}}" class="px-4 py-2 text-xs font-bold text-red-500 bg-red-50 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm" onclick="return confirm('¿Eliminar inscripción?')">Eliminar</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if(count($inscripciones) == 0)
                <div class="p-16 text-center text-slate-400 text-sm font-medium">
                    No existen inscripciones registradas actualmente.
                </div>
            @endif
        </div>
    </div>
</body>
</html>