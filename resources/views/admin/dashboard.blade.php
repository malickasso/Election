@extends('admin.layouts.app')

@section('page_title', 'Tableau de Bord')
@section('page_subtitle', 'Bienvenue sur votre panneau d\'administration')

@section('content')
    <main>
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Card 1: Total Members -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-2xl text-blue-600"></i>
                    </div>
                    <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">
                        +12%
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium mb-1">Nombre Total de Membres</h3>
                <p class="text-3xl font-bold text-gray-800">24,567</p>
                <p class="text-xs text-gray-400 mt-2">
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                    +2,345 ce mois
                </p>
            </div>

            <!-- Card 2: Active Elections -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-check text-2xl text-green-600"></i>
                    </div>
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded-full">
                        En cours
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium mb-1">Élections Actives</h3>
                <p class="text-3xl font-bold text-gray-800">8</p>
                <p class="text-xs text-gray-400 mt-2">
                    <i class="fas fa-clock text-blue-500 mr-1"></i>
                    3 se terminent bientôt
                </p>
            </div>

            <!-- Card 3: Pending Validation -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-hourglass-half text-2xl text-orange-600"></i>
                    </div>
                    <span class="text-xs font-semibold text-orange-600 bg-orange-50 px-2 py-1 rounded-full">
                        Urgent
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium mb-1">Résultats en Attente</h3>
                <p class="text-3xl font-bold text-gray-800">142</p>
                <p class="text-xs text-gray-400 mt-2">
                    <i class="fas fa-exclamation-circle text-orange-500 mr-1"></i>
                    Nécessite validation
                </p>
            </div>

            <!-- Card 4: Polling Stations -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-2xl text-purple-600"></i>
                    </div>
                    <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-1 rounded-full">
                        Actif
                    </span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium mb-1">Bureaux de Vote</h3>
                <p class="text-3xl font-bold text-gray-800">1,234</p>
                <p class="text-xs text-gray-400 mt-2">
                    <i class="fas fa-check-circle text-purple-500 mr-1"></i>
                    Tous opérationnels
                </p>
            </div>
        </div>

        <!-- Additional Content Area -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Activités Récentes</h3>
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                        Voir tout
                        <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start gap-4 pb-4 border-b border-gray-100">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user-plus text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">Nouveau membre inscrit</p>
                            <p class="text-xs text-gray-500 mt-1">Jean Dupont a rejoint la plateforme</p>
                            <p class="text-xs text-gray-400 mt-1">Il y a 5 minutes</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 pb-4 border-b border-gray-100">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">Résultats validés</p>
                            <p class="text-xs text-gray-500 mt-1">Bureau de vote #234 - Résultats approuvés</p>
                            <p class="text-xs text-gray-400 mt-1">Il y a 1 heure</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar text-orange-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">Nouvelle élection créée</p>
                            <p class="text-xs text-gray-500 mt-1">Élection municipale 2024 - Région Nord</p>
                            <p class="text-xs text-gray-400 mt-1">Il y a 3 heures</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Actions Rapides</h3>

                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('admin.users-management') }}"
                        class="flex flex-col items-center justify-center p-6 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors border border-blue-200">
                        <i class="fas fa-user-plus text-3xl text-blue-600 mb-3"></i>
                        <span class="text-sm font-medium text-blue-900">Ajouter Utilisateur</span>
                    </a>

                    <a href="#"
                        class="flex flex-col items-center justify-center p-6 bg-green-50 hover:bg-green-100 rounded-lg transition-colors border border-green-200">
                        <i class="fas fa-calendar-plus text-3xl text-green-600 mb-3"></i>
                        <span class="text-sm font-medium text-green-900">Créer Élection</span>
                    </a>

                    <a href="{{ route('admin.results-validation') }}"
                        class="flex flex-col items-center justify-center p-6 bg-orange-50 hover:bg-orange-100 rounded-lg transition-colors border border-orange-200">
                        <i class="fas fa-check-double text-3xl text-orange-600 mb-3"></i>
                        <span class="text-sm font-medium text-orange-900">Valider Résultats</span>
                    </a>

                    <a href="#"
                        class="flex flex-col items-center justify-center p-6 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors border border-purple-200">
                        <i class="fas fa-file-export text-3xl text-purple-600 mb-3"></i>
                        <span class="text-sm font-medium text-purple-900">Exporter Données</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
@endsection
