<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            boxShadow: {
              'neo': '5px 5px 0px 0px rgba(0,0,0,1)'
            }
          }
        }
      }
    </script>
</head>
<body class="bg-gray-100 font-mono text-black">

    <!-- Navbar -->
    <nav class="bg-white border-b-4 border-black">
        <div class="max-w-4xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-black uppercase">Responsi</a>
                </div>
                <!-- Navigation -->
                <div class="flex items-center space-x-8">
                    <a href="{{ route('tasks.index') }}" class="font-bold uppercase hover:text-yellow-500 transition-colors">Tasks</a>
                    <a href="{{ route('profile.edit') }}" class="font-bold uppercase hover:text-yellow-500 transition-colors">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="font-bold uppercase hover:text-red-500 transition-colors">Log Out</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-10 px-6">
        <h1 class="text-4xl font-black text-center uppercase">
            WELCOME BACK, {{ auth()->user()->name }}!
        </h1>

        <!-- Tasks Container -->
        <div class="bg-white border-4 border-black p-6 shadow-neo max-w-2xl mx-auto mt-10">
            <h2 class="text-3xl font-black uppercase border-b-4 border-black pb-2 mb-6">
                Your Tasks
            </h2>

            <div class="space-y-4">
                @forelse ($tasks as $task)
                    <div class="flex items-center justify-between border-b-2 border-black py-4 last:border-b-0">
                        <div class="flex items-center space-x-4">
                            <form action="{{ route('tasks.update', $task) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_completed" value="0">
                                <input 
                                    type="checkbox" 
                                    name="is_completed" 
                                    value="1"
                                    onchange="this.form.submit()" 
                                    {{ $task->is_completed ? 'checked' : '' }} 
                                    class="w-6 h-6 border-2 border-black rounded-none cursor-pointer focus:ring-0 focus:ring-offset-0">
                            </form>
                            <span class="font-bold text-lg {{ $task->is_completed ? 'line-through text-gray-400' : '' }}">
                                {{ $task->title }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="font-bold text-center text-gray-500 py-4">NO TASKS YET.</p>
                @endforelse
            </div>
        </div>
    </main>

</body>
</html>
