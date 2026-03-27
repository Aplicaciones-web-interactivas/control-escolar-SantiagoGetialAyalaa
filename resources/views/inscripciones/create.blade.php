<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Inscripción</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-4">

    <div class="w-full max-w-lg">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2rem] overflow-hidden">
            <div class="h-2 bg-gradient-to-r from-cyan-500 via-blue-500 to-indigo-600"></div>
            
            <div class="p-8 md:p-10">
                <div class="mb-8">
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight text-center">Inscribir Alumno</h1>
                    <p class="text-slate-500 text-sm font-medium text-center mt-2">Asigna un estudiante a un grupo académico</p>
                </div>

                <form method="POST" action="/inscripciones/store" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Seleccionar Alumno</label>
                        <select name="usuario_id" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none text-slate-700 transition-all appearance-none">
                            @foreach($alumnos as $a)
                                <option value="{{$a->id}}">{{$a->nombre}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Seleccionar Grupo</label>
                        <select name="grupo_id" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none text-slate-700 transition-all appearance-none">
                            @foreach($grupos as $g)
                                <option value="{{$g->id}}">
                                    {{$g->nombre}} — {{$g->horario->materia->nombre}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-4 flex gap-3">
                        <a href="/inscripciones" class="w-1/3 text-center py-4 text-slate-500 font-bold hover:text-slate-700 transition-colors">Cancelar</a>
                        <button class="w-2/3 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-blue-600 transform transition-all active:scale-[0.98] shadow-lg">
                            Registrar Inscripción
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>