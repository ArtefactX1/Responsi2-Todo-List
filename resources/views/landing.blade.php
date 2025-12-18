<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyTodoList - Neubrutalism</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'neo-bg': '#f0f0f0',
                        'neo-main': '#a3e635', // Lime-400
                    },
                    boxShadow: {
                        'neo': '4px 4px 0px 0px rgba(0,0,0,1)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-neo-bg font-mono text-black min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="w-full border-b-4 border-black bg-white p-4 flex justify-between items-center sticky top-0 z-50">
        <div class="text-2xl font-black uppercase tracking-tighter">
            MyTodoList
        </div>
        <div class="space-x-2 sm:space-x-4 font-bold">
            <a href="#features" class="hover:bg-neo-main px-2 py-1 border-2 border-transparent hover:border-black transition-all text-sm sm:text-base">Features</a>
            <a href="{{ route('login') }}" class="bg-black text-white px-4 py-2 hover:bg-neo-main hover:text-black hover:shadow-neo transition-all border-2 border-black text-sm sm:text-base">Login</a>
        </div>
    </nav>

    <main class="flex-grow w-full">
        {{-- Hero Section --}}
        <section class="w-full bg-white border-b-4 border-black">
            <div class="container mx-auto max-w-7xl grid grid-cols-1 md:grid-cols-2 gap-8 items-center p-8 md:p-16">
                {{-- Text Content --}}
                <div class="text-center md:text-left">
                    <h1 class="text-5xl md:text-7xl font-black uppercase tracking-tighter leading-none">
                        Organize <br>Your Chaos.
                    </h1>
                    <p class="text-lg font-bold mt-4 max-w-md">
                        A brutally simple to-do list for people who need to get things done. No fluff, just tasks.
                    </p>
                    <a href="{{ route('register') }}" 
                        class="inline-block w-full sm:w-auto bg-neo-main text-black font-black text-xl py-4 px-8 mt-8 border-2 border-black hover:shadow-neo active:translate-x-[4px] active:translate-y-[4px] active:shadow-none transition-all text-center">
                        START FOR FREE
                    </a>
                </div>
                {{-- Visual Content --}}
                <div class="hidden md:flex justify-center items-center">
                    <div class="w-80 h-80 relative">
                        <div class="absolute top-0 left-0 w-48 h-48 bg-neo-main border-2 border-black"></div>
                        <div class="absolute bottom-0 right-0 w-56 h-56 bg-white border-2 border-black flex items-center justify-center p-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-24 h-24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Features Section --}}
        <section id="features" class="w-full py-16 lg:py-24">
            <div class="container mx-auto max-w-5xl px-8">
                <h2 class="text-4xl font-black uppercase text-center mb-12">Why It Works</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    {{-- Feature 1 --}}
                    <div class="bg-white border-4 border-black p-6">
                        <h3 class="text-2xl font-black uppercase border-b-4 border-black pb-2 mb-4">Fast & Simple</h3>
                        <p class="font-bold">No complicated tutorials. Just you and your tasks. Built for speed and brutal efficiency.</p>
                    </div>
                    {{-- Feature 2 --}}
                    <div class="bg-white border-4 border-black p-6">
                        <h3 class="text-2xl font-black uppercase border-b-4 border-black pb-2 mb-4">No Distractions</h3>
                        <p class="font-bold">A clean, bold interface that gets out of your way so you can focus on what matters.</p>
                    </div>
                    {{-- Feature 3 --}}
                    <div class="bg-white border-4 border-black p-6">
                        <h3 class="text-2xl font-black uppercase border-b-4 border-black pb-2 mb-4">Always Available</h3>
                        <p class="font-bold">Access your tasks anywhere, anytime. Your to-do list is always just a click away.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t-4 border-black bg-white p-4 text-center font-bold">
        &copy; 2025 MyTodoList. No Fluff.
    </footer>

</body>
</html>
