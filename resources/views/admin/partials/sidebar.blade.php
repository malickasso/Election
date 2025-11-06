<!-- Sidebar -->
<aside class="fixed left-0 top-0 h-screen w-64 bg-slate-900 text-white shadow-xl z-40">
    <div class="flex items-center justify-center h-16 border-b border-slate-700 bg-slate-800">
        <h1 class="text-xl font-bold">
            <i class="fas fa-vote-yea mr-2"></i>
            Admin Panel
        </h1>
    </div>

    <nav class="mt-6 px-4">
        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center px-4 py-3 mb-2 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-white bg-blue-600' : 'text-gray-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-chart-line w-5 mr-3"></i>
            <span class="font-medium">Tableau de Bord</span>
        </a>

        <a href="{{ route('admin.users-management') }}"
            class="flex items-center px-4 py-3 mb-2 rounded-lg transition-colors {{ request()->routeIs('admin.users-management') ? 'text-white bg-blue-600' : 'text-gray-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-users w-5 mr-3"></i>
            <span class="font-medium">Gestion Utilisateurs</span>
        </a>

        <a href="{{ route('admin.results-validation') }}"
            class="flex items-center px-4 py-3 mb-2 rounded-lg transition-colors {{ request()->routeIs('admin.results-validation') ? 'text-white bg-blue-600' : 'text-gray-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-check-double w-5 mr-3"></i>
            <span class="font-medium">Validation Résultats</span>
        </a>

        <a href="{{ route('admin.geography') }}"
            class="flex items-center px-4 py-3 mb-2 rounded-lg transition-colors {{ request()->routeIs('admin.geography') ? 'text-white bg-blue-600' : 'text-gray-300 hover:bg-slate-800 hover:text-white' }}">
            <i class="fas fa-map-marked-alt w-5 mr-3"></i>
            <span class="font-medium">Géographie</span>
        </a>

        <a href="#"
            class="flex items-center px-4 py-3 mb-2 text-gray-300 hover:bg-slate-800 hover:text-white rounded-lg transition-colors">
            <i class="fas fa-calendar-check w-5 mr-3"></i>
            <span class="font-medium">Élections</span>
        </a>

        <a href="#"
            class="flex items-center px-4 py-3 mb-2 text-gray-300 hover:bg-slate-800 hover:text-white rounded-lg transition-colors">
            <i class="fas fa-flag w-5 mr-3"></i>
            <span class="font-medium">Partis Politiques</span>
        </a>

    </nav>

    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-700">
        <div class="flex items-center px-4 py-2 text-sm text-gray-400">
            <i class="fas fa-info-circle mr-2"></i>
            <span>Version 1.0.0</span>
        </div>
    </div>
</aside>
