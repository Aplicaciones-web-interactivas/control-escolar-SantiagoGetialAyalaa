<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tareas Disponibles</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-8">

    <div class="max-w-4xl mx-auto">
        <div class="mb-10 text-center">
            <h2 class="text-4xl font-black text-slate-800 tracking-tighter">Mis Pendientes</h2>
            <p class="text-slate-500 font-medium">Carga tus entregas antes de la fecha límite</p>
        </div>

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 text-red-600 rounded-2xl border border-red-100 font-bold flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 text-emerald-600 rounded-2xl border border-emerald-100 font-bold flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-6">
            @foreach($tareas as $t)
                <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-[2.5rem] p-8 shadow-xl transition-all hover:scale-[1.01]">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="flex-1">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold uppercase tracking-widest">{{ $t->grupo->nombre }}</span>
                            <h3 class="text-2xl font-extrabold text-slate-800 mt-2">{{ $t->titulo }}</h3>
                            <p class="text-slate-500 mt-1 text-sm">{{ $t->descripcion }}</p>
                        </div>

                        <form action="/entregas/store" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row items-center gap-4">
                            @csrf
                            <input type="hidden" name="tarea_id" value="{{ $t->id }}">
                            
                            <label class="relative flex flex-col items-center justify-center p-4 w-full md:w-auto bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl cursor-pointer hover:bg-slate-100 transition-all group">
                                <span class="text-xs font-bold text-slate-400 group-hover:text-indigo-600">SELECCIONAR PDF</span>
                                <input type="file" name="archivo" required class="absolute inset-0 opacity-0 cursor-pointer">
                            </label>

                            <button class="w-full md:w-auto bg-slate-900 text-white px-8 py-4 rounded-2xl font-bold hover:bg-indigo-600 transition-all shadow-lg shadow-indigo-100">
                                Subir Entrega
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>