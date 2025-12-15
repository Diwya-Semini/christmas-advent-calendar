<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Christmas Advent Calendar</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Mountains+of+Christmas:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        christmas: ['"Mountains of Christmas"', 'cursive'],
                        poppins: ['Poppins', 'sans-serif'],
                    },
                    letterSpacing: {
                        mega: '0.25em',
                    },
                    colors: {
                        'xmas-red': '#C93C3C',
                        'xmas-green': '#A3C9A8',
                        'xmas-cream': '#F3E9D2',
                        'xmas-dark': '#0a0a0a',
                        'door-red': '#C93C3C',
                        'door-green': '#A3C9A8', /* Lighter Sage Green */
                        'door-beige': '#f5f0e1',
                        'door-dark': '#2E3033',
                        'timer-bg': '#1f1f1f',
                        'text-gold': '#F2a900'
                    },
                    backgroundImage: {
                        'pattern-stripes': 'repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(200,150,150,0.1) 10px, rgba(200,150,150,0.1) 20px)',
                        'pattern-dots': 'radial-gradient(rgba(255,255,255,0.3) 1px, transparent 1px)',
                        'pattern-zig': `linear-gradient(135deg, rgba(255,255,255,0.1) 25%, transparent 25%), 
                                        linear-gradient(225deg, rgba(255,255,255,0.1) 25%, transparent 25%), 
                                        linear-gradient(315deg, rgba(255,255,255,0.1) 25%, transparent 25%), 
                                        linear-gradient(45deg, rgba(255,255,255,0.1) 25%, transparent 25%)`,
                        'bg-radial-gradient': 'radial-gradient(circle at 15% 15%, #963b3b 0%, transparent 40%), radial-gradient(circle at 85% 85%, #84A98C 0%, transparent 40%)'
                    },
                    backgroundSize: {
                        'pattern-dots': '12px 12px',
                        'pattern-zig': '16px 16px',
                    },
                    backgroundPosition: {
                        'pattern-zig': '-8px 0, -8px 0, 0 0, 0 0'
                    },
                    animation: {
                        'fall': 'fall linear infinite',
                    },
                    keyframes: {
                        fall: {
                            '0%': { transform: 'translateY(-10vh) translateX(0)', opacity: '1' },
                            '100%': { transform: 'translateY(110vh) translateX(20px)', opacity: '0' },
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-xmas-dark text-gray-100 font-poppins min-h-screen overflow-x-hidden relative 
             [&::-webkit-scrollbar]:w-2 
             [&::-webkit-scrollbar-track]:bg-xmas-dark 
             [&::-webkit-scrollbar-thumb]:bg-[#333] 
             [&::-webkit-scrollbar-thumb]:rounded-full 
             hover:[&::-webkit-scrollbar-thumb]:bg-[#555]">

    <!-- Background Decoration -->
    <div class="fixed inset-0 z-0 pointer-events-none opacity-20">
        <div class="absolute top-0 left-0 w-full h-full bg-bg-radial-gradient"></div>
    </div>

    <!-- Navigation -->
    <nav class="relative z-50 flex flex-col md:flex-row justify-between items-center px-6 md:px-12 py-6 backdrop-blur-md">
        <!-- Logo -->
        <div class="text-3xl text-xmas-red tracking-mega mb-4 md:mb-0" style="font-family: 'Poppins', sans-serif;">
            Christmas
        </div>

        <!-- Links -->
        <ul class="flex flex-wrap justify-start gap-8 list-none flex-1 md:ml-20">
            <li class="relative group">
                <a href="#" class="text-xs md:text-sm font-bold uppercase tracking-widest text-white transition-colors">the game
                    <span class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-1.5 h-1.5 bg-xmas-red rounded-full block"></span>
                </a>
            </li>
            <li><a href="#" class="text-xs md:text-sm font-bold text-gray-400 uppercase tracking-mega hover:text-white transition-colors">the principle</a></li>
            <li><a href="#" class="text-xs md:text-sm font-bold text-gray-400 uppercase tracking-mega hover:text-white transition-colors">the winners</a></li>
            <li><a href="#" class="text-xs md:text-sm font-bold text-gray-400 uppercase tracking-mega hover:text-white transition-colors">contact us</a></li>
        </ul>

        <!-- Login -->
        <a href="#" class="mt-4 md:mt-0 px-6 py-2 border border-white/20 rounded text-xs font-bold uppercase tracking-wider hover:bg-white hover:text-black transition-all flex items-center gap-2">
            <i class="far fa-user"></i> Log in
        </a>
    </nav>

    <!-- Main Content -->
    <main class="relative z-40 max-w-[1600px] mx-auto px-4 md:px-12 py-8">
        
        <!-- Header Section -->
        <div class="flex flex-col xl:flex-row justify-between items-start xl:items-end mb-8 gap-8">
            <h1 class="text-5xl tracking-mega font-bold">
                Advent Calendar
            </h1>

            <!-- Countdown Timer -->
            <div class="flex items-center gap-4 p-4 rounded-xl backdrop-blur-sm">
                <div class="flex gap-2">
                     <div class="bg-timer-bg rounded w-20 h-20 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-white" id="days">00</span>
                        <span class="text-[0.6rem] text-gray-500 uppercase font-bold mt-1">Days</span>
                    </div>
                    <div class="text-2xl font-bold text-white/20 py-4">:</div>
                    <div class="bg-timer-bg rounded w-20 h-20 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-white" id="hours">00</span>
                        <span class="text-[0.6rem] text-gray-500 uppercase font-bold mt-1">Hours</span>
                    </div>
                    <div class="text-2xl font-bold text-white/20 py-4">:</div>
                    <div class="bg-timer-bg rounded w-20 h-20 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-white" id="minutes">00</span>
                        <span class="text-[0.6rem] text-gray-500 uppercase font-bold mt-1">Minutes</span>
                    </div>
                    <div class="text-2xl font-bold text-white/20 py-4">:</div>
                    <div class="bg-timer-bg rounded w-20 h-20 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-white" id="seconds">00</span>
                        <span class="text-[0.6rem] text-gray-500 uppercase font-bold mt-1">Seconds</span>
                    </div>
                </div>
                <div class="text-lg font-medium text-white ml-2">until Christmas</div>
            </div>
        </div>

        <!-- The NEW 9-COLUMN Grid -->
        <div class="grid grid-cols-2 md:grid-cols-5 lg:grid-cols-9 lg:auto-rows-[140px] gap-3">
            
            <!-- 1. Dark Grey, Snowflake -->
            <div class="day group relative bg-door-dark rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="1">
                <span class="absolute top-2 left-3 text-xl font-bold text-white/50">1</span>
                <i class="fas fa-snowflake text-6xl text-gray-500/30 group-hover:text-white/60 transition-colors"></i>
            </div>

            <!-- 2. Red, Span 2 -->
            <div class="day group relative col-span-2 bg-door-red rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="2">
                <span class="text-8xl font-poppins font-bold text-white">2</span>
            </div>

            <!-- 3. Cream, Cookie -->
            <div class="day group relative bg-door-beige rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="3">
                <span class="absolute top-2 left-3 text-xl font-bold text-gray-800">3</span>
                <i class="fas fa-cookie-bite text-6xl text-amber-700/80"></i>
            </div>

            <!-- 4. Green, Sock, Row Span 2 -->
            <div class="day group relative lg:row-span-2 bg-door-green rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center flex-col" data-day="4">
                <span class="absolute top-1/2 left-4 -translate-y-1/2 text-2xl font-bold text-gray-700">4</span>
                <i class="fas fa-socks text-6xl text-red-500/80 rotate-12 mb-8 absolute top-4 right-4"></i>
                <i class="fas fa-socks text-6xl text-red-500/80 -rotate-6 mt-12 absolute bottom-4 left-4"></i>
            </div>

            <!-- 5. Red -->
            <div class="day group relative bg-door-red rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="5">
                <span class="text-8xl font-poppins font-bold text-white">5</span>
            </div>

            <!-- 6. Beige Stripes, Span 2 -->
            <div class="day group relative col-span-2 bg-door-beige bg-pattern-stripes rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="6">
                <span class="text-8xl font-poppins font-bold text-gray-800">6</span>
            </div>

            <!-- 7. Green, Bauble -->
            <div class="day group relative bg-door-green rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="7">
                <span class="absolute top-2 left-3 text-xl font-bold text-gray-800">7</span>
                <i class="fas fa-bell text-6xl text-xmas-cream"></i>
            </div>

            <!-- 8. Green ZigZag, Row Span 2 -->
            <div class="day group relative lg:row-span-2 bg-door-green bg-pattern-zig bg-pattern-zig-size rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="8">
                <span class="text-9xl font-poppins font-bold text-gray-800/80">8</span>
            </div>

            <!-- 9. Red, Star -->
            <div class="day group relative bg-door-red rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="9">
                <span class="absolute top-2 left-3 text-xl font-bold text-white">9</span>
                <i class="fas fa-star text-6xl text-xmas-cream"></i>
            </div>

            <!-- 10. Cream, Bow, Span 2 -->
            <div class="day group relative col-span-2 bg-door-beige bg-pattern-dots rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="10">
                <span class="absolute top-2 left-3 text-xl font-bold text-gray-800">10</span>
                <i class="fas fa-ribbon text-7xl text-door-red"></i>
            </div>

            <!-- 11. Dark, Happy Holidays, Span 2 -->
            <div class="day group relative col-span-2 bg-door-dark rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center flex-col" data-day="11">
                <span class="absolute top-2 left-3 text-xl font-bold text-white">11</span>
                <div class="text-white text-2xl font-poppins text-center leading-tight">Happy<br>Holidays</div>
            </div>

            <!-- 12. Cream, Span 2 -->
            <div class="day group relative col-span-2 bg-door-beige rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="12">
                <span class="text-8xl font-poppins font-bold text-gray-800">12</span>
            </div>

            <!-- 13. Beige Stripes -->
            <div class="day group relative bg-door-beige bg-pattern-stripes rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="13">
                 <span class="text-8xl font-poppins font-bold text-gray-800">13</span>
            </div>

            <!-- 14. Green Zig -->
            <div class="day group relative bg-door-green bg-pattern-zig bg-pattern-zig-size rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="14">
                 <span class="text-8xl font-poppins font-bold text-gray-800">14</span>
            </div>

            <!-- 15. Red "Xmas" -->
            <div class="day group relative bg-door-red rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="15">
                <span class="absolute top-2 right-3 text-xl font-bold text-white">15</span>
                <span class="font-christmas text-5xl text-white">Xmas</span>
            </div>

            <!-- 16. Dark, Tree, Row Span 2 -->
            <div class="day group relative lg:row-span-2 bg-door-dark rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="16">
                <span class="text-8xl font-poppins font-bold text-white absolute top-4 left-4 rotate-12">16</span>
                <i class="fas fa-tree text-[9rem] text-white/10 absolute bottom-0 right-[-20px]"></i>
            </div>

            <!-- 17. Red, Holly -->
            <div class="day group relative bg-door-red rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="17">
                <span class="text-6xl font-bold text-white/30 absolute">17</span>
                <i class="fas fa-holly-berry text-6xl text-door-green z-10"></i>
            </div>
            
            <!-- 18. Green, White Tree, Row Span 2 -->
            <div class="day group relative lg:row-span-2 bg-door-green rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="18">
                <div class="absolute inset-0 flex items-center justify-center text-[10rem] text-door-beige"><i class="fas fa-tree"></i></div>
                <span class="text-6xl font-bold text-gray-800 z-10">18</span>
            </div>

            <!-- 19. Cream, Bear -->
            <div class="day group relative bg-door-beige rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="19">
                <span class="absolute top-2 left-3 text-xl font-bold text-gray-800">19</span>
                <i class="fas fa-paw text-6xl text-gray-400"></i>
            </div>
             
             <!-- 20. Green, Mitten, Row Span 2 (starts after 19) -->
            <div class="day group relative lg:row-span-2 bg-door-green rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="20">
                <span class="text-7xl font-bold text-white/50 absolute top-10">20</span>
                <i class="fas fa-mitten text-7xl text-door-red absolute bottom-8"></i>
            </div>
            
            <!-- 21. Red Zig, Span 2 -->
            <div class="day group relative col-span-2 bg-door-red bg-pattern-zig bg-pattern-zig-size rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="21">
                <span class="text-8xl font-bold text-white/90">21</span>
            </div>

            <!-- 22. Dark Dots -->
            <div class="day group relative bg-door-dark bg-pattern-dots rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="22">
                <span class="text-8xl font-bold text-white">22</span>
            </div>

            <!-- 23. Cream, Bauble (Under 15) -->
            <div class="day group relative bg-door-beige rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="23">
                <span class="absolute top-2 left-3 text-xl font-bold text-gray-800">23</span>
                <i class="fas fa-snowman text-6xl text-blue-300"></i>
            </div>

            <!-- 24. Cream, Gift (Under 17) -->
            <div class="day group relative bg-door-beige rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center" data-day="24">
                <span class="absolute top-2 right-3 text-2xl font-bold text-door-red">24</span>
                <i class="fas fa-gift text-6xl text-door-red"></i>
            </div>

            <!-- 25. Black, Merry Xmas (Last Col) -->
            <div class="day group relative bg-black border border-gray-800 rounded-lg cursor-pointer overflow-hidden hover:scale-[1.02] transition-transform shadow-md flex items-center justify-center flex-col p-2" data-day="25">
               <span class="absolute top-2 right-3 text-lg font-bold text-white">25</span>
               <h3 class="text-xl font-christmas text-white">Merry</h3>
               <h3 class="text-sm font-poppins text-gray-400 uppercase tracking-widest">Christmas</h3>
            </div>

        </div>

    </main>

    <!-- Modal (Hidden by default) -->
    <div id="modal" class="fixed inset-0 z-[60] hidden justify-center items-center bg-black/80 backdrop-blur-sm opacity-0 transition-opacity duration-300">
        <div class="bg-[#1a1a1a] border border-white/10 rounded-2xl p-8 max-w-md w-[90%] text-center relative transform scale-90 transition-transform duration-300" id="modal-content">
            <button id="close-modal" class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
            
            <div class="mb-6 text-6xl text-xmas-red animate-bounce">
                <i class="fas fa-gift"></i>
            </div>
            
            <div id="modal-text">
                <!-- Content injected by JS -->
            </div>

            <button class="mt-8 px-8 py-3 bg-xmas-red text-white text-sm font-bold uppercase tracking-wider rounded-full hover:bg-red-600 transition-colors shadow-[0_0_20px_rgba(209,72,72,0.4)]">
                Claim Gift
            </button>
        </div>
    </div>

    <!-- Scripts -->
    <script src="script.js"></script>
</body>
</html>
