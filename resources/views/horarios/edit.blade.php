<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Horario</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-4">

    <div class="w-full max-w-lg">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2rem] overflow-hidden">
            <div class="h-2 bg-gradient-to-r from-violet-600 via-purple-500 to-fuchsia-400"></div>
            
            <div class="p-8 md:p-10">
                <div class="mb-8">
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Editar Horario</h1>
                    <p class="text-slate-500 text-sm font-medium">Ajusta los detalles del bloque horario</p>
                </div>

                <form method="POST" action="/horarios/update/{{$horario->id}}" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Materia</label>
                            <select name="materia_id" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none text-slate-700 transition-all">
                                @foreach($materias as $materia)
                                    <option value="{{$materia->id}}" @if($materia->id == $horario->materia_id) selected @endif>
                                        {{$materia->nombre}}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Profesor</label>
                            <select name="usuario_id" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none text-slate-700 transition-all">
                                @foreach($usuarios as $usuario)
                                    <option value="{{$usuario->id}}" @if($usuario->id == $horario->usuario_id) selected @endif>
                                        {{$usuario->nombre}}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Hora Inicio</label>
                            <input type="time" name="hora_inicio" value="{{$horario->hora_inicio}}" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none text-slate-700 transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Hora Fin</label>
                            <input type="time" name="hora_fin" value="{{$horario->hora_fin}}" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none text-slate-700 transition-all">
                        </div>
                    </div>

                    <div class="pt-4 flex gap-3">
                        <a href="/horarios" class="w-1/3 text-center py-4 text-slate-500 font-bold hover:text-slate-700 transition-colors">Volver</a>
                        <button type="submit" class="w-2/3 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-violet-600 transform transition-all active:scale-[0.98] shadow-lg shadow-violet-100">
                            Actualizar Horario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>