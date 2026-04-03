<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Русский Донбасс | Официальный мерч</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800;900&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased overflow-x-hidden min-h-screen relative flex flex-col bg-[#0A0A0A]">
        <!-- Background glows / textures -->
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <!-- Left Red Glow -->
            <div class="absolute top-[20%] left-[-20%] w-[1000px] h-[1000px] bg-[#B61616] opacity-[0.08] blur-[200px] rounded-full"></div>
            <!-- Right Darker Glow -->
            <div class="absolute top-[10%] right-[-10%] w-[800px] h-[800px] bg-[#891111] opacity-[0.05] blur-[150px] rounded-full"></div>
            
            <!-- Embroidery Patterns -->
            <img src="/images/кеик5еик5и-10%201.png" class="absolute top-[5%] right-[15%] opacity-[0.06] w-[450px]" alt="" onerror="this.style.display='none'">
            <img src="/images/кеик5еик5и-10%202.png" class="absolute top-[40%] right-[35%] opacity-[0.06] w-[300px]" alt="" onerror="this.style.display='none'">
            <img src="/images/кеик5еик5и-10%203.png" class="absolute bottom-[20%] right-[45%] opacity-[0.06] w-[400px]" alt="" onerror="this.style.display='none'">
            <img src="/images/кеик5еик5и-10%204.png" class="absolute bottom-[10%] right-[5%] opacity-[0.06] w-[350px]" alt="" onerror="this.style.display='none'">
        </div>

        <!-- Header -->
        <header class="relative z-50 w-full px-12 xl:px-16 py-8 flex justify-between items-center">
            <!-- Left: Logo -->
            <div class="w-[250px]">
                <img src="/images/РД%20лого%20без%20текста_Монтажная%20область%201_Монтажная%20область%201%20копия%202%201.png" alt="Logo" class="h-[60px] w-auto drop-shadow-md" onerror="this.style.display='none'">
            </div>

            <!-- Center: Navigation -->
            <nav class="hidden md:flex gap-14 mx-auto items-center">
                <a href="#" class="nav-link text-[#C0C0C0] hover:text-white text-[14px]">О компании</a>
                <a href="#" class="nav-link text-[#C0C0C0] hover:text-white text-[14px]">Мерч</a>
                <a href="#" class="nav-link text-[#C0C0C0] hover:text-white text-[14px]">Вопрос-ответ</a>
            </nav>

            <!-- Right: Button -->
            <div class="w-[250px] flex justify-end">
                <button class="bg-transparent border border-white/20 hover:bg-white/5 text-[#E0E0E0] text-[13px] py-2 px-6 rounded-md transition-all duration-300">Узнать подробности</button>
            </div>
        </header>

        <!-- Main Content -->
        <main class="relative flex-grow flex items-center justify-center z-10 w-full">
            <div class="w-full max-w-[1700px] px-12 xl:px-32 flex flex-col md:flex-row items-center justify-between h-full">
                
                <!-- Left Text Config -->
                <div class="w-full md:w-[50%] flex flex-col justify-center z-20 pb-20">
                    <h1 class="text-[4.5rem] lg:text-[5.5rem] xl:text-[6.5rem] font-black leading-[1.0] tracking-tight mb-8">
                        <span class="text-white drop-shadow-sm">Русский</span> <span class="text-[#BC1A1F] drop-shadow-sm">Донбасс</span>
                    </h1>
                    
                    <div class="text-[1.1rem] xl:text-[1.25rem] text-[#D0D0D0] font-normal mb-10 leading-snug font-sans max-w-lg">
                        <p class="mb-1">Не для всех. Для своих.</p>
                        <p>Когда внутри есть за что стоять</p>
                    </div>

                    <div class="flex gap-4">
                        <button class="bg-[#B71D21] hover:bg-[#9E181C] text-white py-3.5 px-10 rounded-[6px] text-[15px] font-medium transition-all shadow-[0_4px_14px_0_rgba(183,29,33,0.3)]">Заказать</button>
                        <button class="bg-transparent border border-white/30 hover:bg-white/10 text-white py-3.5 px-8 rounded-[6px] text-[15px] font-normal transition-all">Узнать подробности</button>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="absolute right-0 bottom-0 w-[80%] md:w-[60%] lg:w-[50%] flex justify-end items-end h-full pointer-events-none z-10">
                    <img src="/images/452h426h56h%201.png" alt="Model" class="w-auto h-auto max-h-[85vh] xl:max-h-[92vh] object-contain object-bottom lg:pr-16 xl:pr-24 drop-shadow-[0_10px_20px_rgba(0,0,0,0.5)]">
                </div>
            </div>
        </main>

        <!-- Bottom Banner Section -->
        <footer class="relative w-full z-50 h-[70px] xl:h-[80px] overflow-hidden bg-[#0F0F0F] flex-shrink-0 border-t border-white/5 shadow-[0_-5px_15px_rgba(0,0,0,0.3)]">
            <div class="flex h-full w-max animate-marquee items-center opacity-80">
                 <img src="/images/Frame%2028.png" class="h-full w-auto max-w-none" alt="">
                 <img src="/images/Frame%2028.png" class="h-full w-auto max-w-none" alt="">
                 <img src="/images/Frame%2028.png" class="h-full w-auto max-w-none" alt="">
                 <img src="/images/Frame%2028.png" class="h-full w-auto max-w-none" alt="">
            </div>
        </footer>

        <style>
            @keyframes marquee {
                0% { transform: translateX(0); }
                100% { transform: translateX(-50%); }
            }
            .animate-marquee {
                animation: marquee 25s linear infinite;
            }
            .nav-link {
                transition: color 0.3s;
            }
        </style>
    </body>
</html>
