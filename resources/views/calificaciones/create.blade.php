<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Calificación</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-4">

    <div class="w-full max-w-lg">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2rem] overflow-hidden">
            <div class="h-2 bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-400"></div>
            
            <div class="p-8 md:p-10">
                <div class="mb-8 text-center">
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Asignar Nota</h1>
                    <p class="text-slate-500 mt-2 font-medium">Registra el rendimiento académico del alumno</p>
                </div>

                <form method="POST" action="/calificaciones/store" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Inscripción (Alumno - Grupo)</label>
                        <select name="inscripcion_id" required class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none text-slate-700 transition-all appearance-none">
                            <option value="">Seleccione al alumno</option>
                            @foreach($inscripciones as $i)
                                <option value="{{$i->id}}">{{$i->usuario->nombre}} — {{$i->grupo->nombre}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-1">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Nota</label>
                            <input type="number" name="calificacion" step="0.1" placeholder="0.0" required 
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none text-slate-700 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Observaciones</label>
                            <input type="text" name="observaciones" placeholder="Ej. Excelente desempeño" 
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none text-slate-700 transition-all">
                        </div>
                    </div>

                    <div class="pt-4 flex gap-3">
                        <a href="/calificaciones" class="w-1/3 text-center py-4 text-slate-500 font-bold hover:text-slate-700 transition-colors">Cancelar</a>
                        <button class="w-2/3 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-emerald-600 transform transition-all active:scale-[0.98] shadow-lg shadow-emerald-100">
                            Guardar Calificación
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>