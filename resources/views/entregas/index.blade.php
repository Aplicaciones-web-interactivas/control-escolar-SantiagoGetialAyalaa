<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Pendientes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-8">

    <div class="max-w-5xl mx-auto">
        <div class="mb-12 text-center">
            <h2 class="text-4xl font-black text-slate-800 tracking-tighter">Mis Tareas</h2>
            <p class="text-slate-500 font-medium">Gestiona tus actividades pendientes y sube tus trabajos</p>
        </div>

        @if(session('error'))
            <div class="mb-8 p-4 bg-red-50 text-red-600 rounded-2xl border border-red-100 font-bold text-center">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-50 text-emerald-600 rounded-2xl border border-emerald-100 font-bold text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($tareas as $t)
                <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-[2.5rem] p-8 shadow-xl flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-black uppercase tracking-widest italic">
                                {{ $t->grupo->nombre }}
                            </span>
                            <div class="flex items-center text-slate-400 text-xs font-bold">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $t->fecha_entrega }}
                            </div>
                        </div>
                        <h3 class="text-2xl font-extrabold text-slate-800 leading-tight mb-6 tracking-tight">{{ $t->titulo }}</h3>
                    </div>

                    <form action="/entregas/store" method="POST" enctype="multipart/form-data" class="space-y-4 pt-6 border-t border-slate-50">
                        @csrf
                        <input type="hidden" name="tarea_id" value="{{ $t->id }}">
                        
                        <label class="block">
                            <span class="sr-only">Elegir archivo</span>
                            <input type="file" name="archivo" required class="block w-full text-sm text-slate-500
                                file:mr-4 file:py-2.5 file:px-4
                                file:rounded-xl file:border-0
                                file:text-xs file:font-black file:uppercase
                                file:bg-indigo-50 file:text-indigo-600
                                hover:file:bg-indigo-100 transition-all cursor-pointer">
                        </label>

                        <button type="submit" class="w-full bg-slate-900 text-white py-3.5 rounded-2xl font-bold hover:bg-emerald-600 transition-all shadow-lg active:scale-95 tracking-wide text-sm">
                            Subir PDF
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        @if(count($tareas) == 0)
            <div class="py-20 text-center bg-white/50 rounded-[3rem] border-2 border-dashed border-slate-200">
                <p class="text-slate-400 font-bold italic text-lg">No tienes tareas pendientes por ahora.</p>
            </div>
        @endif
    </div>

</body>
</html>