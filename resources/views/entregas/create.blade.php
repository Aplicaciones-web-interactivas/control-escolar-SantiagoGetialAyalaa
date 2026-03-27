<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir Entrega</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-4 text-slate-700">

    <div class="w-full max-w-lg">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2.5rem] overflow-hidden">
            <div class="h-2 bg-gradient-to-r from-blue-600 via-indigo-500 to-purple-500"></div>
            
            <div class="p-8 md:p-10">
                <div class="mb-8 text-center">
                    <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Cargar Archivo</h2>
                    <p class="text-slate-500 mt-2 font-medium">Selecciona la tarea y sube tu documento</p>
                </div>

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl">
                        <ul class="text-sm text-red-600 font-bold space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                                    {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/entregas/store" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Tarea Correspondiente</label>
                        <select name="tarea_id" class="w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none text-slate-700 font-medium transition-all appearance-none">
                            @foreach($tareas as $t)
                                <option value="{{ $t->id }}">
                                    {{ $t->titulo }} — {{ $t->grupo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1 text-center">Archivo PDF</label>
                        <div class="relative group">
                            <input type="file" name="archivo" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="border-2 border-dashed border-slate-200 rounded-2xl p-8 text-center group-hover:border-indigo-400 group-hover:bg-indigo-50/50 transition-all">
                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-3 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                <p class="text-sm font-bold text-slate-500 group-hover:text-indigo-600">Haz clic o arrastra tu PDF aquí</p>
                                <p class="text-xs text-slate-400 mt-1">Solo se permiten archivos .pdf</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-indigo-600 transform transition-all active:scale-[0.98] shadow-xl shadow-indigo-100">
                            Subir Entrega
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>