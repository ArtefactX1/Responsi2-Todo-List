<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Tasks - MyTodoList</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Tailwind Config for Neo-Brutalism Shadow -->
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
<body class="bg-yellow-50 font-mono text-black">

    <!-- Navbar Sederhana -->
    <nav class="border-b-4 border-black bg-white p-4 flex justify-between items-center">
        <a href="{{ route('dashboard') }}" class="text-2xl font-black uppercase">MyTodoList</a>
        <div class="space-x-6 font-bold">
            <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
            <a href="{{ route('profile.edit') }}" class="hover:underline">Profile</a>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="p-4 md:p-8">
        <div class="max-w-4xl mx-auto">
            
            <h1 class="text-4xl font-black uppercase mb-6">Manage Tasks</h1>

            <!-- Form Tambah Task (disembunyikan by default dengan Alpine.js) -->
            <div x-data="{ open: false }" class="mb-6">
                <button @click="open = !open" class="bg-black text-white p-3 border-2 border-transparent hover:bg-green-400 hover:text-black hover:border-black hover:shadow-neo transition-all font-bold mb-4 inline-block">
                    <span x-show="!open">Add New Task</span>
                    <span x-show="open">Close Form</span>
                </button>
                <div x-show="open" x-transition class="bg-white border-4 border-black shadow-neo p-6">
                    <form method="POST" action="{{ route('tasks.store') }}">
                        @csrf
                        <label for="title" class="font-bold text-lg uppercase block mb-2">New Task Title</label>
                        <input type="text" id="title" name="title" class="w-full border-2 border-black rounded-none p-2 focus:outline-none focus:bg-yellow-200" placeholder="e.g., Finish the project" required>
                        <button type="submit" class="w-full md:w-auto bg-black text-white font-bold py-2 px-6 mt-4 border-2 border-black hover:bg-white hover:text-black transition-all">Save Task</button>
                    </form>
                </div>
            </div>

            <!-- Tabel/List Task -->
            <div class="bg-white border-4 border-black shadow-neo">
                @forelse ($tasks as $task)
                    <div class="border-b-2 border-black p-4 flex justify-between items-center last:border-b-0">
                        <div class="flex items-center">
                            <form method="POST" action="{{ route('tasks.update', $task) }}" class="mr-4">
                                @csrf
                                @method('PATCH')
                                <input type="checkbox" name="is_completed" 
                                       class="h-6 w-6 border-2 border-black rounded-none focus:ring-0" 
                                       onchange="this.form.submit()" 
                                       {{ $task->is_completed ? 'checked' : '' }}>
                            </form>
                            <span class="font-bold text-lg {{ $task->is_completed ? 'line-through text-gray-500' : '' }}">
                                {{ $task->title }}
                            </span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <!-- Tombol Delete -->
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 w-10 h-10 flex items-center justify-center border-2 border-black hover:shadow-neo transition-all" title="Delete" onclick="return confirm('Are you sure you want to delete this task?')">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-4 font-bold bg-yellow-300 text-center uppercase">
                        No tasks yet
                    </div>
                @endforelse
            </div>
        </div>
    </main>
    
    <!-- Alpine.js for simple toggle -->
    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>