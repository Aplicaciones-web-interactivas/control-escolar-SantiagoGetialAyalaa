<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Grupo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-4">

    <div class="w-full max-w-lg">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2rem] overflow-hidden">
            <div class="h-2 bg-gradient-to-r from-cyan-500 to-blue-600"></div>
            
            <div class="p-8 md:p-10">
                <div class="mb-8 text-center">
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Editar Grupo</h1>
                    <p class="text-slate-500 mt-2 font-medium text-sm">Actualiza los datos de la sección</p>
                </div>

                <form method="POST" action="/grupos/update/{{$grupo->id}}" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Nombre del Grupo</label>
                        <input type="text" name="nombre" value="{{$grupo->nombre}}" 
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none text-slate-700 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Cambiar Horario</label>
                        <select name="horario_id" 
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none text-slate-700 transition-all">
                            @foreach($horarios as $horario)
                                <option value="{{$horario->id}}" @if($horario->id == $grupo->horario_id) selected @endif>
                                    {{$horario->materia->nombre}} — Prof. {{$horario->usuario->nombre}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-4 flex gap-3">
                        <a href="/grupos" class="w-1/3 text-center py-4 text-slate-500 font-bold hover:text-slate-700 transition-colors">Cancelar</a>
                        <button type="submit" class="w-2/3 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-blue-600 transform transition-all active:scale-[0.98] shadow-lg shadow-blue-100">
                            Actualizar Grupo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>