<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Wayra Café</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #3E2723 0%, #5D4037 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        h2 { font-family: 'Montserrat', sans-serif; }
    </style>
</head>
<body>

    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md mx-4">
        <div class="text-center mb-6">
            
            <!-- AQUÍ ESTÁ EL LOGO GRANDE -->
            <img src="{{ asset('img/logo-wayra.jpeg') }}" alt="Logo Wayra Café" class="mx-auto mb-3" style="width: 160px; height: 160px; object-fit: contain;">
            
            <h2 class="text-3xl font-bold text-[#3E2723]">Wayra Café</h2>
            <p class="text-gray-500 text-sm mt-1">Ingresa tus credenciales para acceder</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 text-sm">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D84315] focus:border-transparent transition text-gray-900">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D84315] focus:border-transparent transition text-gray-900">
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center text-gray-600">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#D84315] shadow-sm focus:ring-[#D84315]">
                    <span class="ml-2 text-sm">Recordarme</span>
                </label>
            </div>

            <button type="submit" 
                class="w-full bg-[#D84315] hover:bg-[#BF360C] text-white font-bold py-2.5 px-4 rounded-lg transition duration-200 shadow-md">
                Ingresar al Sistema
            </button>
        </form>
    </div>

</body>
</html>