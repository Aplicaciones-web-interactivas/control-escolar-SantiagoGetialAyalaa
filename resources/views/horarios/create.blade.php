<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Horario</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-4">

    <div class="w-full max-w-lg">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2rem] overflow-hidden">
            <div class="h-2 bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-400"></div>
            
            <div class="p-8 md:p-10">
                <div class="mb-8">
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Crear Horario</h1>
                    <p class="text-slate-500 text-sm font-medium">Asigna materias y profesores a un bloque de tiempo</p>
                </div>

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl">
                        <ul class="text-sm text-red-600 font-medium space-y-1">
                            @foreach($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="/horarios/store" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Materia</label>
                            <select name="materia_id" required class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none text-slate-700 appearance-none transition-all">
                                <option value="">Seleccione una materia</option>
                                @foreach($materias as $materia)
                                    <option value="{{$materia->id}}">{{$materia->nombre}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Profesor</label>
                            <select name="usuario_id" required class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none text-slate-700 appearance-none transition-all">
                                <option value="">Seleccione un profesor</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{$usuario->id}}">{{$usuario->nombre}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Hora Inicio</label>
                            <input type="time" name="hora_inicio" required class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none text-slate-700 transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Hora Fin</label>
                            <input type="time" name="hora_fin" required class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none text-slate-700 transition-all">
                        </div>
                    </div>

                    <div class="pt-4 flex gap-3">
                        <a href="/horarios" class="w-1/3 text-center py-4 text-slate-500 font-bold hover:text-slate-700 transition-colors">Cancelar</a>
                        <button class="w-2/3 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-emerald-600 transform transition-all active:scale-[0.98] shadow-lg shadow-emerald-100">
                            Guardar Horario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>