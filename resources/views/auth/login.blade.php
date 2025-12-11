<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            /* BACKGROUND GRADIENT (jika tidak ada gambar) */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-2xl p-8 w-full max-w-md">
        <!-- ===== LOGO/HEADER ===== -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-tshirt text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">LOGIN</h1>
            <p class="text-gray-600 mt-2">Sistem Manajemen Laundry</p>
        </div>

        <!-- ===== FORM LOGIN ===== -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <!-- USERNAME FIELD -->
            <div class="mb-6">
                <label for="username" class="block text-gray-700 text-sm font-medium mb-2">
                    <i class="fas fa-user mr-2"></i>USER NAME
                </label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    value="{{ old('username') }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                    placeholder="Masukkan username"
                    required
                    autofocus
                >
                @error('username')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- PASSWORD FIELD -->
            <div class="mb-6">
                <label for="password" class="block text-gray-700 text-sm font-medium mb-2">
                    <i class="fas fa-lock mr-2"></i>PASSWORD
                </label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                    placeholder="Masukkan password"
                    required
                >
                @error('password')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- LOGIN BUTTON -->
            <button 
                type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                <i class="fas fa-sign-in-alt mr-2"></i>LOGIN
            </button>
        </form>

        <!-- ===== FOOTER ===== -->
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                &copy; 2024 STMIK AKAKOM Yogyakarta
            </p>
        </div>
    </div>

    <script>
        // ===== FORM SUBMIT LOADING =====
        const form = document.querySelector('form');
        form.addEventListener('submit', function() {
            const button = this.querySelector('button[type="submit"]');
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
            button.disabled = true;
        });
    </script>
</body>
</html>