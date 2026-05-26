<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de Usuarios</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen font-sans">
  <div class="bg-gray-800 p-8 rounded-xl shadow-2xl w-full max-w-md border border-gray-700">
    <h2 class="text-3xl font-bold text-emerald-400 mb-6 text-center">Nuevo Registro</h2>
    
    <form method="post" action="guardausuarios.php" class="space-y-5">
      <div>
        <input type="text" name="nom" placeholder="Nombre completo" required 
          class="w-full px-4 py-3 rounded-lg bg-gray-900 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
      </div>
      <div>
        <input type="email" name="cor" placeholder="Correo electrónico" required 
          class="w-full px-4 py-3 rounded-lg bg-gray-900 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
      </div>
      <div>
        <input type="password" name="pass" placeholder="Contraseña" required 
          class="w-full px-4 py-3 rounded-lg bg-gray-900 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
      </div>
      <div>
        <input type="text" name="ubi" placeholder="Ubicación (ID o Nombre)" 
          class="w-full px-4 py-3 rounded-lg bg-gray-900 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
      </div>
      
      <button type="submit" 
        class="w-full bg-emerald-500 hover:bg-emerald-600 text-gray-900 font-bold py-3 px-4 rounded-lg transition duration-200 shadow-lg shadow-emerald-500/30">
        Registrar
      </button>
    </form>
  </div>
</body>
</html>