<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FES Cuautitlán UNAM | Portal Académico Institucional</title>

    <!-- Fuentes Bunny / Instrument Sans & Inter -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|inter:400,500,600,700,800,900" rel="stylesheet" />

    <!-- Tailwind CSS / Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Instrument Sans', 'Inter', sans-serif; }

        .tech-circuit-bg {
            background-color: #0b132b;
            background-image: 
                radial-gradient(circle at 75% 45%, rgba(29, 63, 209, 0.35) 0%, transparent 55%),
                linear-gradient(rgba(29, 63, 209, 0.12) 1px, transparent 1px),
                linear-gradient(90deg, rgba(29, 63, 209, 0.12) 1px, transparent 1px);
            background-size: 100% 100%, 42px 42px, 42px 42px;
        }

        .slide-fade {
            transition: opacity 0.45s ease-in-out;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F4F7FC] text-[#0F1F5C] antialiased flex flex-col justify-between overflow-x-hidden">

    <!-- HEADER INSTITUCIONAL (Estilo Barra Superior de Navegación) -->
    <header class="sticky top-0 z-50 w-full bg-[#0b132b] border-b border-blue-900/50 text-white shadow-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8 h-20">
            
            <!-- Logo Institucional FES Cuautitlán -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
                <div class="flex items-center justify-center rounded-lg bg-[#1D3FD1] px-3 py-1.5 border border-amber-400/40 shadow">
                    <span class="text-xl sm:text-2xl font-black tracking-wider text-white">FESC</span>
                </div>
                <div class="leading-tight">
                    <span class="block text-sm sm:text-base font-extrabold tracking-wide text-white uppercase">FES Cuautitlán</span>
                    <span class="block text-[11px] font-bold tracking-widest text-amber-400 uppercase">UNAM · Campus 1 y 4</span>
                </div>
            </a>

            <!-- Enlaces Centrales Estilo Portal Universitario -->
            <nav class="hidden lg:flex items-center gap-6 text-xs font-bold tracking-wider uppercase text-slate-200">
                <a href="#oferta" class="hover:text-amber-400 transition py-2">Oferta Académica</a>
                <a href="#conoce" class="hover:text-amber-400 transition py-2">Conoce la FESC</a>
                <a href="#aspirantes" class="hover:text-amber-400 transition py-2">Aspirantes</a>
                <a href="#campus" class="hover:text-amber-400 transition py-2">Nuestros Campus</a>
                <a href="#comunidad" class="hover:text-amber-400 transition py-2">Comunidad UNAM</a>
                <a href="#tramites" class="hover:text-amber-400 transition py-2">Trámites y Becas</a>
            </nav>

            <!-- Rutas de Autenticación de Laravel -->
            @if (Route::has('login'))
                <div class="flex items-center gap-2.5 text-xs sm:text-sm font-bold">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="rounded-md bg-[#1D3FD1] px-4 py-2.5 text-white hover:bg-blue-700 transition shadow">
                            Mi Portal
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-md border border-white/25 px-3.5 py-2 text-white hover:bg-white/10 transition">
                            Iniciar sesión
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="rounded-md bg-amber-400 px-4 py-2 text-[#0b132b] hover:bg-amber-300 transition shadow">
                                Registrarse
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </header>

    <!-- HERO BANNER CARRUSEL FULL-WIDTH (Inspirado en la estructura visual de la 2da foto) -->
    <section class="relative w-full tech-circuit-bg text-white overflow-hidden">
        
        <!-- Contenedor Principal del Slide -->
        <div class="mx-auto max-w-7xl px-6 lg:px-12 pt-10 pb-14 lg:py-16 min-h-[470px] flex items-center relative">
            
            <!-- Flecha Izquierda -->
            <button onclick="prevSlide()" aria-label="Anterior"
                    class="hidden sm:flex items-center justify-center w-10 h-10 rounded-full text-white/60 hover:text-amber-400 hover:bg-white/10 transition absolute left-2 lg:left-3 z-20">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- SLIDE 1 -->
            <div id="slide-0" class="slide-item w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <!-- Columna Visual Izquierda (Tarjeta/Composición Académica) -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full max-w-sm rounded-2xl overflow-hidden border-2 border-amber-400/50 shadow-2xl bg-[#13224f]">
                        <div class="bg-gradient-to-br from-[#1D3FD1] via-[#13287e] to-[#0b132b] p-7 text-center relative">
                            <span class="inline-block rounded-full bg-amber-400 text-[#0b132b] text-[11px] font-black uppercase tracking-widest px-3 py-1 mb-4">
                                Excelencia UNAM
                            </span>
                            <!-- Emblema SVG Institucional -->
                            <div class="mx-auto w-28 h-28 rounded-full bg-[#0b132b]/80 border-2 border-amber-400 flex flex-col items-center justify-center shadow-inner mb-4">
                                <span class="text-2xl font-black text-amber-400 tracking-tight">UNAM</span>
                                <span class="text-[10px] font-bold text-white tracking-widest uppercase">Cuautitlán</span>
                            </div>
                            <h3 class="text-lg font-extrabold text-white">Primera Facultad Multidisciplinaria</h3>
                            <p class="text-xs text-blue-200 mt-1">Formando profesionales desde 1974 en el Estado de México</p>
                        </div>
                        <div class="bg-[#0b132b] px-5 py-3 flex items-center justify-between text-xs border-t border-blue-800/60">
                            <span class="text-slate-300 font-semibold">Campo 1 · Campo 4 · Centro</span>
                            <span class="text-amber-400 font-bold">17 Licenciaturas</span>
                        </div>
                    </div>
                </div>

                <!-- Columna Texto Derecho -->
                <div class="lg:col-span-7 text-center lg:text-left lg:pl-4">
                    <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-black uppercase tracking-tight leading-[1.08] text-white">
                        IMPULSA TU FUTURO EN LA <span class="text-amber-400">FES CUAUTITLÁN</span>
                    </h1>
                    <p class="mt-4 text-base sm:text-lg text-slate-200 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Consulta nuestra oferta educativa, servicios escolares, programas de titulación, laboratorios especializados y vida universitaria en la UNAM.
                    </p>

                    <!-- Badges de Áreas Académicas (Equivalente a los sellos centrales de la 2da foto) -->
                    <div class="mt-6 flex flex-wrap items-center justify-center lg:justify-start gap-4">
                        <div class="flex items-center gap-2 bg-white/10 border border-white/15 rounded-lg px-3.5 py-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                            <span class="text-xs font-bold uppercase tracking-wide">Ingeniería y Tecnología</span>
                        </div>
                        <div class="flex items-center gap-2 bg-white/10 border border-white/15 rounded-lg px-3.5 py-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-400"></span>
                            <span class="text-xs font-bold uppercase tracking-wide">Ciencias Químico-Biológicas</span>
                        </div>
                        <div class="flex items-center gap-2 bg-white/10 border border-white/15 rounded-lg px-3.5 py-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            <span class="text-xs font-bold uppercase tracking-wide">Ciencias Administrativas</span>
                        </div>
                    </div>

                    <!-- Botón Principal Blanco/Dorado -->
                    <div class="mt-8 flex flex-wrap gap-4 justify-center lg:justify-start">
                        <a href="#oferta"
                           class="inline-block bg-white text-[#0b132b] hover:bg-amber-400 font-extrabold text-xs sm:text-sm uppercase tracking-widest px-10 py-3.5 rounded shadow-lg transition">
                            Conoce más
                        </a>
                        <a href="#campus"
                           class="inline-block border border-white/40 text-white hover:bg-white/10 font-bold text-xs sm:text-sm uppercase tracking-widest px-7 py-3.5 rounded transition">
                            Explorar Campus
                        </a>
                    </div>
                </div>
            </div>

            <!-- SLIDE 2 (Oculto por defecto, navegable con flechas/indicadores) -->
            <div id="slide-1" class="slide-item hidden w-full grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full max-w-sm rounded-2xl overflow-hidden border-2 border-blue-400/50 shadow-2xl bg-[#13224f] p-7 text-center">
                        <span class="inline-block rounded-full bg-[#1D3FD1] text-white text-[11px] font-black uppercase tracking-widest px-3 py-1 mb-4">
                            Servicios Escolares
                        </span>
                        <h3 class="text-2xl font-black text-white mb-2">Sistema Integral Académico</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Acceso centralizado para alumnos, docentes y coordinaciones: consulta de grupos, seguimiento escolar, historial y trámites administrativos en línea.
                        </p>
                        <div class="mt-6 grid grid-cols-2 gap-3 text-left">
                            <div class="bg-[#0b132b] p-3 rounded-lg border border-blue-800/50">
                                <span class="block text-amber-400 font-black text-lg">+15,000</span>
                                <span class="text-[11px] text-slate-300">Estudiantes activos</span>
                            </div>
                            <div class="bg-[#0b132b] p-3 rounded-lg border border-blue-800/50">
                                <span class="block text-amber-400 font-black text-lg">Posgrado</span>
                                <span class="text-[11px] text-slate-300">Maestrías y Doctorados</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 text-center lg:text-left lg:pl-4">
                    <h2 class="text-3xl sm:text-5xl font-black uppercase tracking-tight leading-[1.08] text-white">
                        GESTIÓN ACADÉMICA Y <span class="text-amber-400">TRÁMITES EN LÍNEA</span>
                    </h2>
                    <p class="mt-4 text-base sm:text-lg text-slate-200 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Inicia sesión con tu cuenta institucional para consultar tu tira de materias, calendarios de exámenes ordinarios y extraordinarios, y pagos de servicios.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4 justify-center lg:justify-start">
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                               class="inline-block bg-amber-400 text-[#0b132b] hover:bg-amber-300 font-extrabold text-xs sm:text-sm uppercase tracking-widest px-10 py-3.5 rounded shadow-lg transition">
                                Ingresar al Sistema
                            </a>
                        @endif
                        <a href="#tramites"
                           class="inline-block bg-white text-[#0b132b] hover:bg-slate-200 font-extrabold text-xs sm:text-sm uppercase tracking-widest px-8 py-3.5 rounded shadow transition">
                            Ver Requisitos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Flecha Derecha -->
            <button onclick="nextSlide()" aria-label="Siguiente"
                    class="hidden sm:flex items-center justify-center w-10 h-10 rounded-full text-white/60 hover:text-amber-400 hover:bg-white/10 transition absolute right-2 lg:right-3 z-20">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        <!-- Indicadores del Carrusel (Barritas horizontales centradas) -->
        <div class="flex justify-center items-center gap-2.5 pb-5">
            <button onclick="goToSlide(0)" id="dot-0" class="h-1 w-8 rounded-full bg-amber-400 transition-all"></button>
            <button onclick="goToSlide(1)" id="dot-1" class="h-1 w-8 rounded-full bg-white/30 hover:bg-white/60 transition-all"></button>
        </div>

        <!-- Cinta Inferior de Aviso Institucional (Franja oscura inferior del banner) -->
        <div class="w-full bg-[#060b19]/90 border-t border-blue-900/50 py-3 px-4 text-center">
            <p class="text-xs sm:text-sm font-medium text-slate-200">
                <span class="text-amber-400 font-bold">Aviso Escolar:</span> Consulta las fechas de reinscripción, becas de manutención y convocatoria de idiomas en el Centro de Lenguas FESC.
            </p>
        </div>
    </section>

    <!-- PESTAÑAS LATERALES FLOTANTES (Derecha, estilo accesos rápidos de la 2da foto) -->
    <div class="hidden xl:flex flex-col gap-1.5 fixed right-0 top-1/3 z-40">
        <a href="#tramites" class="flex items-center gap-2 bg-white text-[#0b132b] hover:bg-amber-400 border border-slate-200 shadow-md px-3.5 py-2.5 rounded-l-lg text-xs font-bold transition">
            <span class="w-2 h-2 rounded-full bg-[#1D3FD1]"></span>
            Becas UNAM
        </a>
        <a href="#campus" class="flex items-center gap-2 bg-white text-[#0b132b] hover:bg-amber-400 border border-slate-200 shadow-md px-3.5 py-2.5 rounded-l-lg text-xs font-bold transition">
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            Ubicación
        </a>
        <a href="#oferta" class="flex items-center gap-2 bg-white text-[#0b132b] hover:bg-amber-400 border border-slate-200 shadow-md px-3.5 py-2.5 rounded-l-lg text-xs font-bold transition">
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            Carreras
        </a>
    </div>

    <!-- WIDGET FLOTANTE DE ORIENTACIÓN (Esquina inferior derecha) -->
    <div id="help-widget" class="fixed bottom-4 right-4 z-50 w-72 bg-white rounded-xl shadow-2xl border border-slate-200 overflow-hidden">
        <div class="bg-[#1D3FD1] text-white px-4 py-2.5 flex items-center justify-between">
            <span class="text-xs font-bold">¿Necesitas orientación escolar?</span>
            <button onclick="document.getElementById('help-widget').style.display='none'" class="text-white/80 hover:text-white font-bold text-sm leading-none">
                ✕
            </button>
        </div>
        <div class="p-3.5 text-center bg-slate-50">
            <p class="text-xs text-slate-600 leading-relaxed">
                Atención a alumnos y aspirantes de FES Cuautitlán en ventanilla digital.
            </p>
            <a href="{{ Route::has('login') ? route('login') : '#tramites' }}"
               class="mt-2.5 inline-flex items-center justify-center gap-1.5 w-full rounded-lg bg-[#0b132b] hover:bg-[#1D3FD1] text-white text-xs font-bold py-2 transition">
                Servicios Escolares
            </a>
        </div>
    </div>

    <!-- CONTENIDO PRINCIPAL: INFORMACIÓN GENERAL DE LA FACULTAD -->
    <main class="w-full flex-1">
        
        <!-- SECCIÓN 1: TÍTULO INSTITUCIONAL + RESUMEN (Estilo encabezado centrado) -->
        <section id="conoce" class="mx-auto max-w-7xl px-6 py-16 lg:px-10">
            <div class="text-center max-w-3xl mx-auto">
                <span class="text-xs font-extrabold uppercase tracking-widest text-[#1D3FD1]">Universidad Nacional Autónoma de México</span>
                <h2 class="mt-2 text-2xl sm:text-4xl font-black uppercase tracking-tight text-[#0b132b]">
                    Facultad de Estudios Superiores Cuautitlán
                </h2>
                <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                    Unidad multidisciplinaria de la UNAM dedicada a la docencia, la investigación científica y la difusión de la cultura en el norte del Valle de México, con infraestructura de vanguardia en laboratorios, centros de cómputo y bibliotecas.
                </p>
            </div>

            <!-- Cifras Institucionales -->
            <div class="mt-12 grid grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl p-6 text-center border border-slate-200 shadow-sm">
                    <span class="block text-3xl sm:text-4xl font-black text-[#1D3FD1]">17</span>
                    <span class="mt-1 block text-xs font-bold uppercase tracking-wider text-slate-600">Licenciaturas</span>
                </div>
                <div class="bg-white rounded-xl p-6 text-center border border-slate-200 shadow-sm">
                    <span class="block text-3xl sm:text-4xl font-black text-[#1D3FD1]">3</span>
                    <span class="mt-1 block text-xs font-bold uppercase tracking-wider text-slate-600">Unidades / Campus</span>
                </div>
                <div class="bg-white rounded-xl p-6 text-center border border-slate-200 shadow-sm">
                    <span class="block text-3xl sm:text-4xl font-black text-amber-500">1974</span>
                    <span class="mt-1 block text-xs font-bold uppercase tracking-wider text-slate-600">Año de Fundación</span>
                </div>
                <div class="bg-white rounded-xl p-6 text-center border border-slate-200 shadow-sm">
                    <span class="block text-3xl sm:text-4xl font-black text-[#0b132b]">SUAyED</span>
                    <span class="mt-1 block text-xs font-bold uppercase tracking-wider text-slate-600">Modalidad Abierta y a Distancia</span>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 2: OFERTA ACADÉMICA POR ÁREAS -->
        <section id="oferta" class="bg-white border-y border-slate-200 py-16">
            <div class="mx-auto max-w-7xl px-6 lg:px-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-widest text-[#1D3FD1]">Planes de Estudio</span>
                        <h2 class="mt-1 text-2xl sm:text-3xl font-black text-[#0b132b]">Oferta Académica</h2>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 md:mt-0">
                        Programas acreditados en modalidad escolarizada y a distancia.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Área 1 -->
                    <div class="rounded-xl bg-[#F4F7FC] p-6 border border-slate-200 hover:border-[#1D3FD1] transition">
                        <span class="inline-block rounded bg-[#1D3FD1] px-2.5 py-1 text-[11px] font-bold text-white uppercase">Área I</span>
                        <h3 class="mt-3 text-lg font-extrabold text-[#0b132b]">Físico-Matemáticas e Ingenierías</h3>
                        <ul class="mt-4 space-y-2 text-xs font-medium text-slate-700">
                            <li>• Licenciatura en Informática</li>
                            <li>• Ingeniería Mecánica Eléctrica</li>
                            <li>• Ingeniería Industrial</li>
                            <li>• Ingeniería en Telecomunicaciones, Sistemas y Electrónica</li>
                            <li>• Tecnología</li>
                        </ul>
                    </div>

                    <!-- Área 2 -->
                    <div class="rounded-xl bg-[#F4F7FC] p-6 border border-slate-200 hover:border-[#1D3FD1] transition">
                        <span class="inline-block rounded bg-blue-800 px-2.5 py-1 text-[11px] font-bold text-white uppercase">Área II</span>
                        <h3 class="mt-3 text-lg font-extrabold text-[#0b132b]">Ciencias Biológicas, Químicas y de la Salud</h3>
                        <ul class="mt-4 space-y-2 text-xs font-medium text-slate-700">
                            <li>• Medicina Veterinaria y Zootecnia</li>
                            <li>• Química Industrial</li>
                            <li>• Química</li>
                            <li>• Ingeniería Química</li>
                            <li>• Ingeniería en Alimentos</li>
                            <li>• Bioquímica Diagnóstica</li>
                            <li>• Farmacia</li>
                        </ul>
                    </div>

                    <!-- Área 3 -->
                    <div class="rounded-xl bg-[#F4F7FC] p-6 border border-slate-200 hover:border-[#1D3FD1] transition">
                        <span class="inline-block rounded bg-amber-500 px-2.5 py-1 text-[11px] font-bold text-[#0b132b] uppercase">Área III</span>
                        <h3 class="mt-3 text-lg font-extrabold text-[#0b132b]">Ciencias Sociales y Administrativas</h3>
                        <ul class="mt-4 space-y-2 text-xs font-medium text-slate-700">
                            <li>• Administración</li>
                            <li>• Contaduría</li>
                            <li>• Informática (Enfoque Administrativo)</li>
                        </ul>
                    </div>

                    <!-- Área 4 -->
                    <div class="rounded-xl bg-[#F4F7FC] p-6 border border-slate-200 hover:border-[#1D3FD1] transition">
                        <span class="inline-block rounded bg-[#0b132b] px-2.5 py-1 text-[11px] font-bold text-amber-400 uppercase">Área IV</span>
                        <h3 class="mt-3 text-lg font-extrabold text-[#0b132b]">Humanidades y Artes</h3>
                        <ul class="mt-4 space-y-2 text-xs font-medium text-slate-700">
                            <li>• Diseño y Comunicación Visual</li>
                            <li>• Diseño y Comunicación Visual (SUAyED)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 3: NUESTROS CAMPUS -->
        <section id="campus" class="mx-auto max-w-7xl px-6 py-16 lg:px-10">
            <div class="mb-10 text-center md:text-left">
                <span class="text-xs font-extrabold uppercase tracking-widest text-[#1D3FD1]">Infraestructura Universitaria</span>
                <h2 class="mt-1 text-2xl sm:text-3xl font-black text-[#0b132b]">Nuestros Campus en Cuautitlán Izcalli</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                    <div class="h-2 bg-[#1D3FD1]"></div>
                    <div class="p-6">
                        <span class="text-xs font-bold uppercase text-[#1D3FD1]">Unidad Académica</span>
                        <h3 class="text-xl font-black text-[#0b132b] mt-1">Campo Uno</h3>
                        <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                            Sede especializada en ciencias químicas, farmacéuticas, bioquímica diagnóstica, ingeniería en alimentos y diseño y comunicación visual.
                        </p>
                        <p class="mt-4 text-[11px] font-semibold text-slate-500">Av. 1º de Mayo s/n, Col. Santa María las Torres.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                    <div class="h-2 bg-amber-400"></div>
                    <div class="p-6">
                        <span class="text-xs font-bold uppercase text-amber-600">Unidad Principal</span>
                        <h3 class="text-xl font-black text-[#0b132b] mt-1">Campo Cuatro</h3>
                        <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                            Alberga las licenciaturas de Informática, Ingenierías, Administración, Contaduría, Medicina Veterinaria y Zootecnia, además del Centro de Cómputo y Biblioteca Central.
                        </p>
                        <p class="mt-4 text-[11px] font-semibold text-slate-500">Carretera Cuautitlán-Teoloyucan Km. 2.5, San Sebastián Xhala.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                    <div class="h-2 bg-[#0b132b]"></div>
                    <div class="p-6">
                        <span class="text-xs font-bold uppercase text-slate-600">Extensión Académica</span>
                        <h3 class="text-xl font-black text-[#0b132b] mt-1">Centro de Asimilación Tecnológica</h3>
                        <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                            Espacios dedicados a vinculación empresarial, educación continua, idiomas, talleres culturales y actividades deportivas para la comunidad estudiantil.
                        </p>
                        <p class="mt-4 text-[11px] font-semibold text-slate-500">Cuautitlán Izcalli, Estado de México.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 4: ASPIRANTES, COMUNIDAD Y TRÁMITES -->
        <section id="aspirantes" class="bg-[#0b132b] text-white py-14">
            <div id="comunidad" class="mx-auto max-w-7xl px-6 lg:px-10 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div>
                    <span class="inline-block rounded bg-amber-400/20 border border-amber-400/40 px-3 py-1 text-xs font-bold text-amber-300 uppercase">
                        Aspirantes y Comunidad
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-black">¿Listo para formar parte de la FES Cuautitlán?</h2>
                    <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                        Consulta las guías de ingreso por Pase Reglamentado o Concurso de Selección UNAM, así como el acceso al sistema escolar para gestionar tus materias y trámites.
                    </p>
                </div>

                <div id="tramites" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-xl bg-white/5 border border-white/10 p-5">
                        <h4 class="font-bold text-amber-400 text-sm">Servicios Escolares</h4>
                        <p class="text-xs text-slate-300 mt-1.5">Inscripciones, constancias de estudio, historial académico y titulación.</p>
                    </div>
                    <div class="rounded-xl bg-white/5 border border-white/10 p-5">
                        <h4 class="font-bold text-amber-400 text-sm">Centro de Lenguas</h4>
                        <p class="text-xs text-slate-300 mt-1.5">Cursos de comprensión de lectura y acreditación de requisito de idioma.</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER INSTITUCIONAL -->
    <footer class="bg-[#060b19] text-slate-400 py-8 border-t border-blue-950 text-xs">
        <div class="mx-auto max-w-7xl px-6 lg:px-10 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <p class="font-bold text-white">Facultad de Estudios Superiores Cuautitlán · UNAM</p>
                <p class="mt-0.5">&copy; {{ date('Y') }} Todos los derechos reservados. Portal Académico.</p>
            </div>
            <div class="flex gap-5">
                <a href="#conoce" class="hover:text-amber-400 transition">La Facultad</a>
                <a href="#oferta" class="hover:text-amber-400 transition">Licenciaturas</a>
                <a href="#campus" class="hover:text-amber-400 transition">Campus</a>
                <a href="#tramites" class="hover:text-amber-400 transition">Trámites</a>
            </div>
        </div>
    </footer>

    <!-- SCRIPT DEL CARRUSEL HERO -->
    <script>
        let currentSlide = 0;
        const totalSlides = 2;

        function goToSlide(index) {
            currentSlide = (index + totalSlides) % totalSlides;

            for (let i = 0; i < totalSlides; i++) {
                const slide = document.getElementById(`slide-${i}`);
                const dot = document.getElementById(`dot-${i}`);
                if (i === currentSlide) {
                    slide.classList.remove('hidden');
                    slide.classList.add('grid');
                    dot.classList.remove('bg-white/30');
                    dot.classList.add('bg-amber-400');
                } else {
                    slide.classList.add('hidden');
                    slide.classList.remove('grid');
                    dot.classList.add('bg-white/30');
                    dot.classList.remove('bg-amber-400');
                }
            }
        }

        function nextSlide() {
            goToSlide(currentSlide + 1);
        }

        function prevSlide() {
            goToSlide(currentSlide - 1);
        }
    </script>
</body>
</html>