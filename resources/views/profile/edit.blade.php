<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .shadow-neo {
            box-shadow: 5px 5px 0px 0px rgba(0,0,0,1);
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Navbar -->
    <nav class="bg-white border-b-4 border-black">
        <div class="max-w-4xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-black uppercase">Responsi</a>
                </div>
                <!-- Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="font-bold uppercase hover:text-yellow-500 transition-colors">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="font-bold uppercase hover:text-red-500 transition-colors">Log Out</button>
                    </form>
                </div>
                <!-- Hamburger Menu (for mobile) -->
                <div class="md:hidden">
                    <button class="text-black focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto p-6 space-y-8">

        <!-- Update Profile Information Card -->
        <div class="bg-white border-4 border-black shadow-neo p-6">
            <h2 class="text-2xl font-black uppercase mb-4 border-b-4 border-black inline-block">
                Profile Information
            </h2>
            <p class="mb-6 text-gray-600">Update your account's profile information and email address.</p>

            <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('patch')

                <div>
                    <label for="name" class="font-bold uppercase text-sm mb-1 block">Name</label>
                    <input id="name" name="name" type="text" class="w-full border-2 border-black rounded-none p-3 focus:bg-yellow-100 transition-colors" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                    @if ($errors->has('name'))
                        <p class="text-red-500 text-xs mt-1">{{ $errors->first('name') }}</p>
                    @endif
                </div>

                <div>
                    <label for="email" class="font-bold uppercase text-sm mb-1 block">Email</label>
                    <input id="email" name="email" type="email" class="w-full border-2 border-black rounded-none p-3 focus:bg-yellow-100 transition-colors" value="{{ old('email', $user->email) }}" required autocomplete="username">
                    @if ($errors->has('email'))
                        <p class="text-red-500 text-xs mt-1">{{ $errors->first('email') }}</p>
                    @endif

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div class="mt-2">
                            <p class="text-sm text-gray-800">
                                Your email address is unverified.
                                <a href="{{ route('verification.send') }}" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Click here to re-send the verification email.
                                </a>
                            </p>

                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 font-medium text-sm text-green-600">
                                    A new verification link has been sent to your email address.
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="bg-black text-white font-bold py-2 px-6 border-2 border-black hover:bg-white hover:text-black hover:shadow-neo transition-all">Save</button>
                    @if (session('status') === 'profile-updated')
                        <p class="text-sm text-gray-600">Saved.</p>
                    @endif
                </div>
            </form>
        </div>

        <!-- Update Password Card -->
        <div class="bg-white border-4 border-black shadow-neo p-6">
            <h2 class="text-2xl font-black uppercase mb-4 border-b-4 border-black inline-block">
                Update Password
            </h2>
            <p class="mb-6 text-gray-600">Ensure your account is using a long, random password to stay secure.</p>

            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                @csrf
                @method('put')

                <div>
                    <label for="current_password" class="font-bold uppercase text-sm mb-1 block">Current Password</label>
                    <input id="current_password" name="current_password" type="password" class="w-full border-2 border-black rounded-none p-3 focus:bg-yellow-100 transition-colors" autocomplete="current-password">
                     @if ($errors->updatePassword->has('current_password'))
                        <p class="text-red-500 text-xs mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="password" class="font-bold uppercase text-sm mb-1 block">New Password</label>
                    <input id="password" name="password" type="password" class="w-full border-2 border-black rounded-none p-3 focus:bg-yellow-100 transition-colors" autocomplete="new-password">
                    @if ($errors->updatePassword->has('password'))
                        <p class="text-red-500 text-xs mt-1">{{ $errors->updatePassword->first('password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="password_confirmation" class="font-bold uppercase text-sm mb-1 block">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="w-full border-2 border-black rounded-none p-3 focus:bg-yellow-100 transition-colors" autocomplete="new-password">
                    @if ($errors->updatePassword->has('password_confirmation'))
                        <p class="text-red-500 text-xs mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="bg-black text-white font-bold py-2 px-6 border-2 border-black hover:bg-white hover:text-black hover:shadow-neo transition-all">Save</button>
                    @if (session('status') === 'password-updated')
                        <p class="text-sm text-gray-600">Saved.</p>
                    @endif
                </div>
            </form>
        </div>

        <!-- Delete Account Card -->
        <div class="bg-white border-4 border-black shadow-neo p-6">
            <h2 class="text-2xl font-black uppercase mb-4 border-b-4 border-black inline-block">
                Delete Account
            </h2>
            <p class="mb-6 text-gray-600">Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</p>

            <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                @csrf
                @method('delete')
                <button type="submit" class="bg-red-500 text-white font-bold py-2 px-6 border-2 border-black hover:bg-red-600 hover:shadow-neo transition-all">
                    Delete Account
                </button>
            </form>
        </div>

    </div>

</body>
</html>