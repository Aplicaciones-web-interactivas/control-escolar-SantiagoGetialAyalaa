<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>

<body class="min-h-screen flex items-center justify-center bg-[#f8fafc] bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] p-6">

    <div class="w-full max-w-2xl">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 shadow-2xl rounded-[2.5rem] overflow-hidden">
            
            <div class="h-2 bg-gradient-to-r from-indigo-600 via-blue-500 to-cyan-400"></div>

            <div class="p-8 md:p-12">
                <div class="mb-10 text-left">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-indigo-50 rounded-xl mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Crear cuenta</h1>
                    <p class="text-slate-500 mt-1 font-medium">Registra un nuevo usuario en la plataforma académica</p>
                </div>

                <form action="/register" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @csrf

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Nombre Completo</label>
                        <input type="text" name="nombre" placeholder="Ej: Juan Pérez" required
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all outline-none text-slate-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Clave Institucional</label>
                        <input type="text" name="clave_institucional" placeholder="A012345" required
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all outline-none text-slate-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Rol</label>
                        <div class="relative">
                            <select name="rol" required
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all outline-none text-slate-700 appearance-none cursor-pointer">
                                <option value="admin">Administrador</option>
                                <option value="maestro">Docente</option>
                                <option value="alumno">Estudiante</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 ml-1">Contraseña</label>
                        <input type="password" name="contrasena" placeholder="••••••••" required
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all outline-none text-slate-700">
                    </div>

                    <div class="md:col-span-2 pt-4">
                        <button class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-indigo-600 transform transition-all active:scale-[0.98] shadow-lg shadow-indigo-200">
                            Completar Registro
                        </button>
                    </div>
                </form>

                <div class="mt-10 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-500">¿Ya tienes una cuenta? 
                        <a href="/login" class="font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Inicia sesión aquí</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>