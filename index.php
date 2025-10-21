<?php
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <title>Sistema de Calificaciones | ConfiguroWeb</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <link rel="icon" href="./assets/images/favicon.ico" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#4f46e5',
            secondary: '#0ea5e9',
          },
          animation: {
            fadeInUp: 'fadeInUp 0.8s ease forwards',
          },
          keyframes: {
            fadeInUp: {
              '0%': { opacity: '0', transform: 'translateY(20px)' },
              '100%': { opacity: '1', transform: 'translateY(0)' },
            },
          },
        },
      },
    };
  </script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body class="bg-gray-50 text-gray-700 font-[Inter]">

  <!-- Top Bar -->
  <div class="bg-gray-900 text-white text-sm py-2">
    <div class="container mx-auto px-4 flex justify-between items-center">
      <div>
        <i class="fas fa-phone-alt mr-2"></i>73138524
        <span class="mx-2">|</span>
        <i class="fas fa-envelope mr-2"></i>hola@configuroweb.com
      </div>
      <div class="space-x-3">
        <a href="#" class="hover:text-secondary"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="hover:text-secondary"><i class="fab fa-twitter"></i></a>
        <a href="#" class="hover:text-secondary"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" class="hover:text-secondary"><i class="fab fa-instagram"></i></a>
        <a href="#" class="hover:text-secondary"><i class="fab fa-youtube"></i></a>
      </div>
    </div>
  </div>

  <!-- Navbar -->
  <header class="bg-white shadow-md">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
      <a href="https://www.youtube.com/@jdav777" class="flex items-center space-x-2 text-primary font-bold text-xl">
        <i class="fas fa-book-reader"></i>
        <span>desarrollo web</span>
      </a>
    </div>
  </header>

  <!-- Título simple -->
  <h1 class="text-4xl font-bold text-primary text-center my-8">
    Sistema de calificaciones académicos
  </h1>

  <!-- Interfaz principal: Valores + Cards funcionales -->
  <section class="flex flex-col justify-center items-center min-h-[85vh] py-4">
    <!-- Valores Educativos (reducidos otro 20%) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center mb-10 w-full max-w-5xl">
      <div class="flex flex-col items-center bg-white rounded-xl shadow-lg p-4 animate-fadeInUp" style="animation-delay: 0.1s;">
        <i class="fas fa-brain text-3xl text-primary mb-2"></i>
        <h3 class="text-sm font-semibold">Pensamiento Crítico</h3>
      </div>
      <div class="flex flex-col items-center bg-white rounded-xl shadow-lg p-4 animate-fadeInUp" style="animation-delay: 0.3s;">
        <i class="fas fa-lightbulb text-3xl text-secondary mb-2"></i>
        <h3 class="text-sm font-semibold">Creatividad</h3>
      </div>
      <div class="flex flex-col items-center bg-white rounded-xl shadow-lg p-4 animate-fadeInUp" style="animation-delay: 0.5s;">
        <i class="fas fa-users text-3xl text-yellow-500 mb-2"></i>
        <h3 class="text-sm font-semibold">Trabajo en Equipo</h3>
      </div>
      <div class="flex flex-col items-center bg-white rounded-xl shadow-lg p-4 animate-fadeInUp" style="animation-delay: 0.7s;">
        <i class="fas fa-award text-3xl text-green-500 mb-2"></i>
        <h3 class="text-sm font-semibold">Excelencia</h3>
      </div>
    </div>
    <!-- Cards funcionales -->
    <div class="flex flex-col md:flex-row justify-center items-center gap-8 w-full max-w-4xl animate-fadeInUp">
      <!-- Card Estudiantes -->
      <a href="find-result.php"
        class="flex-1 max-w-sm bg-white rounded-xl shadow-lg p-8 flex flex-col items-center hover:scale-105 hover:shadow-2xl transition-all duration-300 group border-t-4 border-primary">
        <div class="bg-primary bg-opacity-10 rounded-full p-5 mb-4">
          <i class="fas fa-user-graduate text-4xl text-primary group-hover:text-indigo-700 transition-colors"></i>
        </div>
        <h3 class="text-2xl font-bold text-primary mb-2 group-hover:text-indigo-700 transition-colors">
          Estudiantes
        </h3>
        <p class="text-gray-600 mb-4 text-center">
          Consulta tus calificaciones y resultados académicos de manera sencilla y rápida.
        </p>
        <span class="mt-auto bg-primary text-white px-6 py-2 rounded-full font-semibold shadow hover:bg-indigo-700 transition-colors">Ingresar</span>
      </a>
      <!-- Card Admin -->
      <a href="admin-login.php"
        class="flex-1 max-w-sm bg-white rounded-xl shadow-lg p-8 flex flex-col items-center hover:scale-105 hover:shadow-2xl transition-all duration-300 group border-t-4 border-secondary">
        <div class="bg-secondary bg-opacity-10 rounded-full p-5 mb-4">
          <i class="fas fa-user-shield text-4xl text-secondary group-hover:text-sky-700 transition-colors"></i>
        </div>
        <h3 class="text-2xl font-bold text-secondary mb-2 group-hover:text-sky-700 transition-colors">
          Admin
        </h3>
        <p class="text-gray-600 mb-4 text-center">
          Acceso exclusivo para administradores. Gestiona usuarios, cursos y resultados.
        </p>
        <span class="mt-auto bg-secondary text-white px-6 py-2 rounded-full font-semibold shadow hover:bg-sky-700 transition-colors">Ingresar</span>
      </a>
    </div>
  </section>

  <!-- Sección de estadísticas llamativas -->
  <section class="bg-white py-12">
    <div class="container mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
      <div class="bg-primary text-white rounded-lg p-6 shadow-lg animate-fadeInUp" style="animation-delay: 0.1s;">
        <i class="fas fa-book-open text-4xl mb-2"></i>
        <h3 class="text-3xl font-bold">150</h3>
        <p>Cursos Disponibles</p>
      </div>
      <div class="bg-secondary text-white rounded-lg p-6 shadow-lg animate-fadeInUp" style="animation-delay: 0.3s;">
        <i class="fas fa-laptop-code text-4xl mb-2"></i>
        <h3 class="text-3xl font-bold">1200</h3>
        <p>Estudiantes Activos</p>
      </div>
      <div class="bg-yellow-500 text-white rounded-lg p-6 shadow-lg animate-fadeInUp" style="animation-delay: 0.5s;">
        <i class="fas fa-chalkboard-teacher text-4xl mb-2"></i>
        <h3 class="text-3xl font-bold">75</h3>
        <p>Instructores</p>
      </div>
      <div class="bg-green-500 text-white rounded-lg p-6 shadow-lg animate-fadeInUp" style="animation-delay: 0.7s;">
        <i class="fas fa-smile-beam text-4xl mb-2"></i>
        <h3 class="text-3xl font-bold">5000+</h3>
        <p>Estudiantes Satisfechos</p>
      </div>
    </div>
  </section>

  <!-- Frases motivadoras -->
  <section class="py-12 bg-gradient-to-r from-primary to-secondary text-white text-center px-4">
    <h2 class="text-3xl md:text-4xl font-bold mb-4 animate-fadeInUp">
      "La educación es el arma más poderosa para cambiar el mundo"
    </h2>
    <p class="text-lg max-w-3xl mx-auto animate-fadeInUp" style="animation-delay: 0.3s;">
      Aprende, crece y transforma tu futuro con nosotros.
    </p>
  </section>

  <!-- Testimonios -->
  <section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4 max-w-4xl text-center">
      <h2 class="text-3xl font-bold mb-12 text-primary animate-fadeInUp">Lo que dicen nuestros estudiantes</h2>
      <div class="space-y-10">
        <blockquote class="bg-white rounded-lg p-8 shadow-lg animate-fadeInUp" style="animation-delay: 0.1s;">
          <p class="italic text-gray-700">"Gracias a esta plataforma pude mejorar mis notas y avanzar en mi carrera sin salir de casa."</p>
          <footer class="mt-4 font-semibold text-primary">María López</footer>
        </blockquote>
        <blockquote class="bg-white rounded-lg p-8 shadow-lg animate-fadeInUp" style="animation-delay: 0.3s;">
          <p class="italic text-gray-700">"Los instructores son muy profesionales y el contenido es claro y actualizado."</p>
          <footer class="mt-4 font-semibold text-primary">Carlos Martínez</footer>
        </blockquote>
        <blockquote class="bg-white rounded-lg p-8 shadow-lg animate-fadeInUp" style="animation-delay: 0.5s;">
          <p class="italic text-gray-700">"Me encanta la flexibilidad para estudiar a mi ritmo y la atención personalizada."</p>
          <footer class="mt-4 font-semibold text-primary">Ana Gómez</footer>
        </blockquote>
      </div>
    </div>
  </section>

  <!-- Enlaces rápidos simulados -->
  <section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 max-w-5xl text-center">
      <h2 class="text-3xl font-bold mb-12 text-primary animate-fadeInUp">Recursos Rápidos</h2>
      <div class="flex flex-wrap justify-center gap-6">
        <button class="bg-primary text-white px-6 py-3 rounded-full shadow hover:bg-indigo-700 transition-colors animate-fadeInUp" style="animation-delay: 0.1s;">
          Guía de Estudio
        </button>
        <button class="bg-secondary text-white px-6 py-3 rounded-full shadow hover:bg-sky-700 transition-colors animate-fadeInUp" style="animation-delay: 0.3s;">
          Calendario Académico
        </button>
        <button class="bg-yellow-500 text-white px-6 py-3 rounded-full shadow hover:bg-yellow-600 transition-colors animate-fadeInUp" style="animation-delay: 0.5s;">
          Preguntas Frecuentes
        </button>
        <button class="bg-green-500 text-white px-6 py-3 rounded-full shadow hover:bg-green-600 transition-colors animate-fadeInUp" style="animation-delay: 0.7s;">
          Contacto
        </button>
      </div>
    </div>
  </section>

  <!-- About -->
  <section class="py-16">
    <div class="container mx-auto px-4 grid md:grid-cols-2 gap-8 items-center">
      <img src="./assets/images/about.jpg" alt="Nosotros" class="rounded shadow-lg" />
      <div>
        <h2 class="text-3xl font-bold mb-4 text-primary">Primera opción para la educación en línea</h2>
        <p class="mb-4">
          Ofrecemos educación de calidad desde la comodidad de tu hogar. Aprende a tu ritmo, con instructores capacitados y certificaciones reconocidas.
        </p>
        <div class="grid grid-cols-2 gap-4 text-center">
          <div class="bg-green-500 text-white p-4 rounded">
            <h3 class="text-2xl font-bold">123</h3>
            <p class="text-sm">Cursos Disponibles</p>
          </div>
          <div class="bg-primary text-white p-4 rounded">
            <h3 class="text-2xl font-bold">1234</h3>
            <p class="text-sm">Cursos en Línea</p>
          </div>
          <div class="bg-secondary text-white p-4 rounded">
            <h3 class="text-2xl font-bold">123</h3>
            <p class="text-sm">Instructores</p>
          </div>
          <div class="bg-yellow-500 text-white p-4 rounded">
            <h3 class="text-2xl font-bold">1234</h3>
            <p class="text-sm">Estudiantes Satisfechos</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-6">
    <div class="container mx-auto px-4 text-center">
      <p>&copy; "2025 BTH - Todos los derechos reservados de gabriela  rocio tola herbas" </p>
    </div>
  </footer>
</body>
</html>
