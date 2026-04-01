<!-- resources/views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Viva Lavida</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f6f1eb] flex items-center justify-center min-h-screen">

  <div class="bg-white p-10 rounded-2xl shadow-lg w-full max-w-md">
    
    <h1 class="text-4xl font-bold text-center mb-6 text-[#8b5e3c]">Login</h1>

    <!-- Form Login Laravel -->
    <form action="{{ route('login') }}" method="POST" class="space-y-5">
      @csrf <!-- Ini penting supaya gak page expired -->

      <!-- Email -->
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" id="email" name="email" placeholder="Masukkan email"
               class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#f7c948] focus:border-transparent"
               required autofocus>
      </div>
      
      <!-- Password -->
      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password"
               class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#f7c948] focus:border-transparent"
               required>
      </div>
      
      <!-- Tombol Login -->
      <button type="submit" 
              class="w-full bg-[#f7c948] text-white font-semibold py-3 rounded-xl hover:bg-[#e5b634] transition">
        Masuk
      </button>

      <p class="text-sm text-center text-gray-500">
  Belum punya akun? 
  <a href="{{ route('register') }}" class="text-[#8b5e3c] font-medium hover:underline">
    Daftar di sini
  </a>
</p>
    </form>

  </div>

</body>
</html>