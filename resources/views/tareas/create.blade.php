<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Tarea</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-4">

    <div class="w-full max-w-xl">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2rem] overflow-hidden">
            <div class="h-2 bg-gradient-to-r from-violet-500 via-purple-500 to-indigo-500"></div>
            
            <div class="p-8 md:p-10">
                <div class="mb-8">
                    <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Nueva Tarea</h2>
                    <p class="text-slate-500 mt-2 font-medium">Asigna actividades académicas a tus grupos</p>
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

                <form action="/tareas/store" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Título de la actividad</label>
                        <input type="text" name="titulo" required placeholder="Ej. Ensayo sobre Desarrollo Web"
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none text-slate-700 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Descripción / Instrucciones</label>
                        <textarea name="descripcion" rows="3" placeholder="Detalla los puntos a evaluar..."
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none text-slate-700 transition-all"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Grupo Asignado</label>
                            <select name="grupo_id" required class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none text-slate-700 transition-all appearance-none">
                                @foreach($grupos as $g)
                                    <option value="{{ $g->id }}">{{ $g->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Fecha de entrega</label>
                            <input type="date" name="fecha_entrega" required 
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none text-slate-700 transition-all">
                        </div>
                    </div>

                    <div class="pt-4 flex gap-3">
                        <a href="/tareas" class="w-1/3 text-center py-4 text-slate-500 font-bold hover:text-slate-700 transition-colors">Volver</a>
                        <button type="submit" class="w-2/3 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-violet-600 transform transition-all active:scale-[0.98] shadow-lg shadow-violet-100">
                            Publicar Tarea
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>