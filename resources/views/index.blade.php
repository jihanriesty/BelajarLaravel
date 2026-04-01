<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Viva La Vida</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Poppins', sans-serif; }
    .title-font { font-family: 'Playfair Display', serif; }
  </style>
</head>

<body class="bg-[#f6f1eb] text-[#3e2f2f]">

  <!-- HERO -->
  <section class="relative h-screen flex items-center justify-center overflow-hidden">

    <!-- Background -->
    <img src="{{ asset('storage/image/semangka.jpg') }}"
         class="absolute w-full h-full object-cover opacity-30">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-[#f6f1eb]/70"></div>

    <!-- Content -->
    <div class="relative text-center px-6 max-w-2xl">
      <h1 class="title-font text-5xl md:text-6xl font-semibold mb-6 tracking-wide">
        Viva La Vida
      </h1>

      <p class="text-sm md:text-base mb-8 text-[#6b5c5c]">
       Koleksi pakaian & celana yang dibuat untuk kamu yang berani tampil, bebas berekspresi, dan menikmati setiap momen.
      </p>

      <a href="{{ route('login') }}"
         class="px-8 py-3 bg-[#3e2f2f] text-white text-sm tracking-wide rounded-lg hover:bg-[#5a4444] transition">
        Masuk Sekarang
      </a>
    </div>
  </section>

  <!-- COLLECTION -->
  <section class="py-20 px-6 max-w-6xl mx-auto">

    <div class="text-center mb-14">
      <h2 class="title-font text-3xl mb-3">Our Collection</h2>
      <p class="text-[#7a6a6a] text-sm">Simple. Artistic. Elegant.</p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">

      <!-- 1 -->
      <div class="group">
        <div class="overflow-hidden">
          <img src="{{ asset('storage/image/sunflower girl.JFIF') }}"
               class="w-full h-80 object-cover group-hover:scale-105 transition duration-500">
        </div>
        <h3 class="mt-4 text-sm tracking-wide">Sunflower Outfit</h3>
      </div>

      <!-- 2 -->
      <div class="group">
        <div class="overflow-hidden">
          <img src="{{ asset('storage/image/music.jfif') }}"
               class="w-full h-80 object-cover group-hover:scale-105 transition duration-500">
        </div>
        <h3 class="mt-4 text-sm tracking-wide">Music Inspired Wear</h3>
      </div>

      <!-- 3 -->
      <div class="group">
        <div class="overflow-hidden">
          <img src="{{ asset('storage/image/twinkling.jfif') }}"
               class="w-full h-80 object-cover group-hover:scale-105 transition duration-500">
        </div>
        <h3 class="mt-4 text-sm tracking-wide">Summer Watermelon Style</h3>
      </div>

    </div>
  </section>

  <!-- ABOUT -->
  <section class="py-20 bg-white px-6">
    <div class="max-w-4xl mx-auto text-center">
      <h2 class="title-font text-3xl mb-6">About Viva La Vida</h2>
      <p class="text-sm text-[#6b5c5c] leading-relaxed">
        Viva La Vida adalah tentang warna, rasa, dan irama yang menyatu dalam pakaian.
Sebuah bentuk ekspresi untuk terus berkembang, menemukan diri, dan tetap bersinar dengan cara sendiri.
      </p>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-20 text-center px-6">
    <h2 class="title-font text-3xl mb-6">Mulai Gaya Kamu</h2>
    <a href="{{ route('login') }}"
       class="px-10 py-3 border border-[#3e2f2f] text-[#3e2f2f] text-sm tracking-wide rounded-lg hover:bg-[#3e2f2f] hover:text-white transition">
      Login
    </a>
  </section>

  <!-- FOOTER -->
  <footer class="py-8 text-center text-xs text-[#8a7a7a]">
    © 2026 Viva La Vida — All Rights Reserved
  </footer>

</body>
</html>