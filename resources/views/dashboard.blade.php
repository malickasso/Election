<!DOCTYPE html>
<html lang="fr" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saisie des Résultats - Application Électorale</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-full bg-gray-50">
    <!-- Added navbar with user profile -->
    <nav class="bg-white shadow-sm border-b border-gray-200 fixed top-0 left-0 right-0 z-50">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo and Menu Toggle -->
                <div class="flex items-center gap-4">
                    <button id="menuToggle" class="lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div class="flex items-center gap-2">
                        <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z" />
                        </svg>
                        <span class="text-xl font-bold text-gray-900 hidden sm:block">E-elections</span>
                    </div>
                </div>

                <!-- User Profile -->
                <div class="flex items-center gap-3 relative">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">Membre - Womey Centre</p>
                    </div>
                    <button id="userMenuButton"
                        class="flex items-center gap-2 hover:bg-gray-100 rounded-lg p-2 transition duration-200">
                        <div
                            class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                            {{ Auth::user()->name[0] }}
                        </div>
                        <svg class="w-4 h-4 text-gray-600 hidden sm:block" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <!-- Dropdown menu -->
                    <div id="userMenu"
                        class="absolute right-0 top-12 w-48 bg-white border border-gray-200 rounded-lg shadow-lg py-1 hidden z-50">
                        <a href="{{ route('profile.edit') }}"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Mon profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Se
                                déconnecter</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex pt-16">
        <!-- Added sidebar with navigation menus -->
        <aside id="sidebar"
            class="fixed left-0 top-16 bottom-0 w-64 bg-white border-r border-gray-200 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out z-40 overflow-y-auto">
            <nav class="p-4 space-y-2">
                <!-- Dashboard -->
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                    <span class="font-medium">Tableau de bord</span>
                </a>

                <!-- Results Entry (Active) -->
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 bg-blue-50 text-blue-600 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    <span class="font-medium">Saisie des résultats</span>
                </a>

                <!-- My Results -->
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    <span class="font-medium">Mes résultats</span>
                </a>

                <!-- Statistics -->
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    <span class="font-medium">Statistiques</span>
                </a>

                <hr class="my-4 border-gray-200">

                <!-- Settings -->
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="font-medium">Paramètres</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a href="{{ route('logout') }}"
                        class="flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition duration-200"
                        onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        <span class="font-medium">Déconnexion</span>
                    </a>
                </form>
            </nav>
        </aside>

        <!-- Adjusted main content area to account for sidebar -->
        <main class="flex-1 lg:ml-64 transition-all duration-300">
            <div class="min-h-screen py-6 px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mx-auto">
                    <!-- Header with assigned location -->
                    <div class="bg-blue-600 text-white rounded-lg p-6 mb-6 shadow-md">
                        <h1 class="text-2xl font-bold mb-2">Saisie des Résultats</h1>
                        <div class="text-blue-100">
                            <p class="text-sm font-medium">Circonscription</p>
                            <p class="text-lg font-semibold">Womey Centre - Bureau 1</p>
                        </div>
                    </div>

                    <!-- Main Form -->
                    <form method="POST" action="" class="space-y-6">
                        @csrf

                        <!-- Registered Voters Card -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <label for="registered_voters" class="block text-base font-semibold text-gray-900 mb-3">
                                Nombre de Personnes Inscrites
                            </label>
                            <input id="registered_voters" name="registered_voters" type="number" min="0"
                                required
                                class="w-full px-4 py-4 text-lg border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 outline-none"
                                placeholder="Ex: 1250">
                        </div>

                        <!-- Political Parties Results -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Voix Obtenues par Parti</h2>

                            <div class="space-y-4">
                                <!-- Party 1 -->
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <label for="party_1" class="block text-sm font-medium text-gray-900">
                                            Parti de l'Alliance Démocratique
                                        </label>
                                        <p class="text-xs text-gray-500 mt-1">PAD</p>
                                    </div>
                                    <input id="party_1" name="votes[1]" type="number" min="0" required
                                        class="w-28 px-3 py-3 text-lg font-semibold border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 outline-none text-center"
                                        placeholder="0">
                                </div>

                                <!-- Party 2 -->
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <label for="party_2" class="block text-sm font-medium text-gray-900">
                                            Coalition pour le Progrès
                                        </label>
                                        <p class="text-xs text-gray-500 mt-1">CPP</p>
                                    </div>
                                    <input id="party_2" name="votes[2]" type="number" min="0" required
                                        class="w-28 px-3 py-3 text-lg font-semibold border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 outline-none text-center"
                                        placeholder="0">
                                </div>

                                <!-- Party 3 -->
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <label for="party_3" class="block text-sm font-medium text-gray-900">
                                            Mouvement pour le Changement
                                        </label>
                                        <p class="text-xs text-gray-500 mt-1">MPC</p>
                                    </div>
                                    <input id="party_3" name="votes[3]" type="number" min="0" required
                                        class="w-28 px-3 py-3 text-lg font-semibold border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 outline-none text-center"
                                        placeholder="0">
                                </div>

                                <!-- Party 4 -->
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <label for="party_4" class="block text-sm font-medium text-gray-900">
                                            Union Nationale Républicaine
                                        </label>
                                        <p class="text-xs text-gray-500 mt-1">UNR</p>
                                    </div>
                                    <input id="party_4" name="votes[4]" type="number" min="0" required
                                        class="w-28 px-3 py-3 text-lg font-semibold border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 outline-none text-center"
                                        placeholder="0">
                                </div>

                                <!-- Party 5 -->
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <label for="party_5" class="block text-sm font-medium text-gray-900">
                                            Front Populaire pour la Justice
                                        </label>
                                        <p class="text-xs text-gray-500 mt-1">FPJ</p>
                                    </div>
                                    <input id="party_5" name="votes[5]" type="number" min="0" required
                                        class="w-28 px-3 py-3 text-lg font-semibold border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 outline-none text-center"
                                        placeholder="0">
                                </div>

                                <!-- Blank/Invalid Votes -->
                                <div
                                    class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg border-2 border-gray-300">
                                    <div class="flex-1">
                                        <label for="blank_votes" class="block text-sm font-medium text-gray-900">
                                            Votes Blancs / Nuls
                                        </label>
                                        <p class="text-xs text-gray-500 mt-1">Bulletins non valides</p>
                                    </div>
                                    <input id="blank_votes" name="blank_votes" type="number" min="0"
                                        required
                                        class="w-28 px-3 py-3 text-lg font-semibold border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 outline-none text-center"
                                        placeholder="0">
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full bg-blue-600 text-white py-5 px-6 rounded-lg text-lg font-bold hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 shadow-lg hover:shadow-xl">
                            Soumettre les Résultats
                        </button>

                        <!-- Cancel/Back Link -->
                        <a href=""
                            class="block text-center text-sm text-gray-600 hover:text-gray-900 transition duration-200">
                            Annuler et retourner au tableau de bord
                        </a>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <!-- Added overlay for mobile sidebar -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden lg:hidden"></div>

    <!-- Added JavaScript for sidebar toggle functionality -->
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const userMenuButton = document.getElementById('userMenuButton');
        const userMenu = document.getElementById('userMenu');

        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            sidebarOverlay.classList.toggle('hidden');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        });

        // User menu toggle
        userMenuButton.addEventListener('click', (e) => {
            e.stopPropagation();
            userMenu.classList.toggle('hidden');
        });

        // Close user menu on outside click
        document.addEventListener('click', (e) => {
            if (!userMenu.classList.contains('hidden')) {
                userMenu.classList.add('hidden');
            }
        });
    </script>
</body>

</html>



{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}
