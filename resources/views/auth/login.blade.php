<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - MyTodoList</title>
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
<body class="bg-gray-100 font-mono flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 border-4 border-black shadow-neo w-full max-w-md">
        
        <h1 class="text-3xl font-black uppercase text-center border-b-4 border-black pb-4 mb-6">
            Login
        </h1>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="font-bold text-lg uppercase block mb-1">Email</label>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                       class="w-full border-2 border-black p-3 rounded-none focus:outline-none focus:bg-yellow-200 transition-colors">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="font-bold text-lg uppercase block mb-1">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="w-full border-2 border-black p-3 rounded-none focus:outline-none focus:bg-yellow-200 transition-colors">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="w-5 h-5 border-2 border-black" name="remember">
                    <span class="ms-2 font-bold">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm font-bold hover:text-yellow-500" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>
            
            <!-- Login Button -->
            <button type="submit" class="w-full bg-black text-white font-bold py-3 mt-4 border-2 border-black hover:bg-white hover:text-black hover:shadow-neo transition-all">
                {{ __('Log in') }}
            </button>
            
        </form>
    </div>

</body>
</html>