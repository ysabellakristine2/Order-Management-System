<?php
require_once "classes/ClassLoader.php"; 
require_once "classes/Authentication.php"; ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pinoy Street Food Ordering System</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="font-[Poppins] bg-gradient-to-br from-pink-50 to-pink-400 text-gray-800">

    <!-- Home Section -->
    <div class="flex justify-center items-center bg-gradient-to-b from-pink-200 to-pink-400 py-12">
      <div class="max-w-2xl p-8 rounded-2xl bg-white/40 backdrop-blur-md shadow-lg border border-white/30 text-center">
        <h2 class="text-3xl font-bold text-red-800 mb-2">Welcome to Da Pinoy Food Stall!</h2>
        <p class="text-gray-700 text-lg leading-relaxed">
          Log in first experience how to use this system! :>
        </p>
        <a href="login.php"
          class="inline-block bg-pink-600 hover:bg-pink-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition duration-200 ease-in-out">
          ===LOGIN===
        </a>
</div>

  </body>
</html>
