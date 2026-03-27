<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Materia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px]">

    <div class="w-full max-w-md p-4">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2rem] overflow-hidden">
            <div class="h-2 bg-gradient-to-r from-indigo-600 via-blue-500 to-cyan-400"></div>
            
            <div class="p-8 md:p-10">
                <div class="mb-8">
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Nueva Materia</h1>
                    <p class="text-slate-500 text-sm font-medium">Registra una nueva asignatura en el sistema</p>
                </div>

                <form action="/materias/store" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Nombre de la Materia</label>
                        <input type="text" name="nombre" placeholder="Ej. Cálculo Integral" 
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all outline-none text-slate-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Clave</label>
                        <input type="text" name="clave" placeholder="Ej. MAT-102" 
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all outline-none text-slate-700">
                    </div>

                    <div class="pt-2 flex gap-3">
                        <a href="/materias" class="w-1/3 text-center py-4 text-slate-500 font-bold hover:text-slate-700 transition-colors">Cancelar</a>
                        <button class="w-2/3 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-indigo-600 transform transition-all active:scale-[0.98] shadow-lg shadow-indigo-200">
                            Guardar Materia
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>