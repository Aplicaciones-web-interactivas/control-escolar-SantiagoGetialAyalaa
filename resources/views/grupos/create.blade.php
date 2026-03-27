<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Grupo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-4">

    <div class="w-full max-w-lg">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2rem] overflow-hidden">
            <div class="h-2 bg-gradient-to-r from-indigo-600 via-blue-500 to-cyan-400"></div>
            
            <div class="p-8 md:p-10">
                <div class="mb-8 text-center">
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Nuevo Grupo</h1>
                    <p class="text-slate-500 mt-2 font-medium">Configura una nueva sección académica</p>
                </div>

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl">
                        <ul class="text-sm text-red-600 font-semibold space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                    {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($horarios->isEmpty())
                    <div class="mb-6 p-4 bg-amber-50 border border-amber-100 rounded-2xl flex items-center text-amber-700 text-sm font-bold">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        No hay horarios registrados en el sistema
                    </div>
                @endif

                <form method="POST" action="/grupos/store" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Nombre del Grupo</label>
                        <input type="text" name="nombre" placeholder="Ej. Grupo 01 - Matutino" required 
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none text-slate-700 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Horario Asignado</label>
                        <div class="relative">
                            <select name="horario_id" required 
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none text-slate-700 appearance-none transition-all">
                                <option value="">Seleccione un horario</option>
                                @foreach($horarios as $horario)
                                    <option value="{{$horario->id}}">
                                        {{$horario->materia->nombre}} | {{$horario->usuario->nombre}} ({{$horario->hora_inicio}} - {{$horario->hora_fin}})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 flex gap-3">
                        <a href="/grupos" class="w-1/3 text-center py-4 text-slate-500 font-bold hover:text-slate-700 transition-colors">Regresar</a>
                        <button class="w-2/3 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-indigo-600 transform transition-all active:scale-[0.98] shadow-lg shadow-indigo-200">
                            Confirmar Grupo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>