<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Materias</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-8">

    <div class="max-w-5xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Materias</h1>
                <p class="text-slate-500 font-medium text-sm">Listado oficial de asignaturas cargadas en el sistema</p>
            </div>
            <a href="/materias/create" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 active:scale-95">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Crear Materia
            </a>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-xl rounded-[2rem] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400">ID</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400">Nombre de Materia</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400">Clave</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-400 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($materias as $materia)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-5 text-slate-400 font-mono text-sm">#{{$materia->id}}</td>
                            <td class="px-8 py-5 font-semibold text-slate-700">{{$materia->nombre}}</td>
                            <td class="px-8 py-5">
                                <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-xs font-bold">{{$materia->clave}}</span>
                            </td>
                            <td class="px-8 py-5 text-right space-x-2">
                                <a href="/materias/edit/{{$materia->id}}" class="inline-block px-4 py-2 text-xs font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all shadow-sm">Editar</a>
                                <a href="/materias/delete/{{$materia->id}}" class="inline-block px-4 py-2 text-xs font-bold text-red-500 bg-red-50 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm" onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if(count($materias) == 0)
            <div class="p-20 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-50 rounded-full mb-4">
                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <p class="text-slate-400 font-medium text-sm">No hay materias registradas aún.</p>
            </div>
            @endif
        </div>
    </div>

</body>
</html>