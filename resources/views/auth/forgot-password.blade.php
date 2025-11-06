<!DOCTYPE html>
<html lang="fr" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - Application Électorale</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-full">
    <div class="min-h-screen grid lg:grid-cols-2">
        <!-- Left Side - Forgot Password Form -->
        <div class="flex items-center justify-center px-6 py-12 bg-white">
            <div class="w-full max-w-md">
                <!-- Logo/Header -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Mot de passe oublié</h1>
                    <p class="mt-2 text-sm text-gray-600">Entrez votre adresse e-mail pour recevoir un lien de
                        réinitialisation</p>
                </div>

                <!-- Forgot Password Form -->
                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Adresse e-mail
                        </label>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none"
                            placeholder="votre@email.com">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 shadow-sm">
                        Envoyer le lien de réinitialisation
                    </button>

                    <!-- Back to Login Link -->
                    <p class="text-center text-sm text-gray-600">
                        <a href="{{ route('login') }}"
                            class="font-medium text-blue-600 hover:text-blue-500 transition duration-200 inline-flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Retour à la connexion
                        </a>
                    </p>
                </form>
            </div>
        </div>

        <!-- Right Side - Election Image -->
        <div class="hidden lg:block relative bg-gradient-to-br from-blue-600 to-blue-800">
            <div class="absolute inset-0 flex items-center justify-center p-12">
                <div class="text-center">
                    <img src="{{ asset('users/assets/forgot.png') }}" alt="Illustration sécurité électorale"
                        class="w-full max-w-lg mx-auto mb-8 drop-shadow-2xl">
                    <h2 class="text-4xl font-bold text-white mb-4">Sécurité Renforcée</h2>
                    <p class="text-xl text-blue-100">Votre compte est protégé à chaque étape</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>



{{-- <x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}
