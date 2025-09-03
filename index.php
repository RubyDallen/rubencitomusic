<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RUBEN MUSIC</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white font-sans">

  <!-- Hero -->
  <section class="relative h-screen flex items-center justify-center bg-black">
    <div class="text-center px-6">
      <!-- Logo -->
      <img src="portda_2x.jpg" alt="Ruben Music Logo" class="mx-auto max-w-md">

      <!-- Frase -->
      <p class="mt-6 text-lg md:text-xl text-gray-300 italic">
        "Mis labios se alegrarán cuando cante a ti, y mi alma, la cual redimiste." <br> <span class="text-red-500">Salmos 71:23</span>
      </p>

      <!-- Botones -->
      <div class="mt-8 flex flex-col md:flex-row gap-4 justify-center">
        <a href="#musica" class="px-6 py-3 bg-red-600 rounded-full font-semibold hover:bg-red-700 transition">Escuchar Música</a>
        <a href="#sobre" class="px-6 py-3 border border-white rounded-full font-semibold hover:bg-white hover:text-black transition">Sobre mí</a>
      </div>
    </div>
  </section>

  <!-- Música -->
  <section id="musica" class="py-20 bg-gray-900">
    <div class="max-w-5xl mx-auto px-6">
      <h2 class="text-3xl font-bold text-center mb-12">🎶 Mi Música</h2>
      <div class="grid md:grid-cols-3 gap-8">
        <!-- Ejemplo de tarjeta de música -->
        <div class="bg-black rounded-xl p-6 shadow-lg hover:scale-105 transition">
          <h3 class="text-xl font-bold mb-3">Me enamoras</h3>
          <audio controls class="w-full">
            <source src="me_enamoras.mp3" type="audio/mpeg">
            Tu navegador no soporta el reproductor de audio.
          </audio>
        </div>

        <div class="bg-black rounded-xl p-6 shadow-lg hover:scale-105 transition">
          <h3 class="text-xl font-bold mb-3">Vamos a alabar al Rey</h3>
          <audio controls class="w-full">
            <source src="vamos_alabar_al_rey.mp3" type="audio/mpeg">
          </audio>
        </div>

        <div class="bg-black rounded-xl p-6 shadow-lg hover:scale-105 transition">
          <h3 class="text-xl font-bold mb-3">No me Abandones Jesus</h3>
          <audio controls class="w-full">
            <source src="no_me_abandones.mp3" type="audio/mpeg">
          </audio>
        </div>
      </div>
    </div>
  </section>

  <!-- Sobre -->
  <section id="sobre" class="py-20 bg-black text-gray-300">
    <div class="max-w-4xl mx-auto text-center px-6">
      <h2 class="text-3xl font-bold text-white mb-6">Sobre mí</h2>
      <p class="text-lg leading-relaxed">
        Bienvenido a RUBEN MUSIC, un proyecto inspirado en la fe y el amor por la música.
        Aquí comparto canciones que buscan honrar a Dios y transmitir mensajes de esperanza.
      </p>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 py-6 text-center text-gray-400">
    <p>© 2025 RUBEN MUSIC · Salmos 71:23</p>
  </footer>

</body>
</html>
