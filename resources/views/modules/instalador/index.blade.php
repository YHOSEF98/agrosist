
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador | Agrosist</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <main class="max-w-3xl mx-auto px-4 py-10">

        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
            <div class="flex items-center gap-3">
                <div class="bg-violet-100 text-violet-700 p-3 rounded-xl">
                    <span class="text-2xl">⚙</span>
                </div>

                <div>
                    <h1 class="text-xl font-bold">Agrosist | Instalador</h1>
                    <p class="text-sm text-gray-500">
                        Panel de configuración inicial del sistema
                    </p>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-5 p-4 rounded-lg bg-green-100 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 p-4 rounded-lg bg-red-100 text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <div class="space-y-4">

            {{-- CONEXIÓN --}}
            <section class="bg-white rounded-xl border shadow-sm p-5">
                <h2 class="font-semibold text-lg">1. Conexión a la base de datos</h2>

                <p class="text-sm text-gray-500 mt-1 mb-4">
                    Comprueba la conexión de Laravel con MariaDB.
                </p>

                <form method="POST" action="{{ route('instalador.conexion') }}">
                    @csrf

                    <button type="submit"
                        class="w-full rounded-lg bg-violet-600 text-white py-2.5 hover:bg-violet-700">
                        Comprobar conexión
                    </button>
                </form>
            </section>

            {{-- MIGRACIONES --}}
            <section class="bg-white rounded-xl border shadow-sm p-5">
                <h2 class="font-semibold text-lg">2. Migraciones</h2>

                <p class="text-sm text-gray-500 mt-1 mb-4">
                    Crea las tablas y aplica las migraciones pendientes.
                </p>

                <form method="POST" action="{{ route('instalador.migraciones') }}">
                    @csrf

                    <button type="submit"
                        class="w-full rounded-lg bg-violet-600 text-white py-2.5 hover:bg-violet-700">
                        Ejecutar migraciones
                    </button>
                </form>
            </section>

            {{-- SEEDERS --}}
            <section class="bg-white rounded-xl border shadow-sm p-5">
                <h2 class="font-semibold text-lg">3. Seeders</h2>

                <p class="text-sm text-gray-500 mt-1 mb-4">
                    Carga roles, permisos y configuraciones iniciales.
                </p>

                <form method="POST" action="{{ route('instalador.seeders') }}">
                    @csrf

                    <button type="submit"
                        class="w-full rounded-lg bg-violet-600 text-white py-2.5 hover:bg-violet-700">
                        Ejecutar seeders
                    </button>
                </form>
            </section>

            {{-- STORAGE LINK --}}
            <section class="bg-white rounded-xl border shadow-sm p-5">
                <h2 class="font-semibold text-lg">4. Storage Link</h2>

                <p class="text-sm text-gray-500 mt-1 mb-4">
                    Crea el enlace público para los archivos almacenados.
                </p>

                <form method="POST" action="#">
                    @csrf

                    <button type="submit"
                        class="w-full rounded-lg bg-violet-600 text-white py-2.5 hover:bg-violet-700">
                        Crear Storage Link
                    </button>
                </form>
            </section>

        </div>

        <p class="text-center text-xs text-gray-400 mt-8">
            Agrosist · Instalación inicial
        </p>

    </main>
</body>
</html>
