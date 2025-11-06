@extends('admin.layouts.app')

@section('page_title', 'Gestion des utilisateurs')

@section('page_subtitle', 'Gérez les utilisateurs de votre application')


@section('content')
    <!-- Main Content -->
    <div>
        <!-- Content -->
        <main>
            <!-- Filters and Actions -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex flex-col sm:flex-row gap-4 flex-1">
                        <!-- Search -->
                        <div class="relative flex-1">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" id="searchInput" placeholder="Rechercher par nom ou email..."
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Role Filter -->
                        <select id="roleFilter"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Tous les rôles</option>
                            <option value="admin">Administrateur</option>
                            <option value="analyste">Analyste</option>
                            <option value="membre">Membre</option>
                        </select>

                        <!-- Status Filter -->
                        <select id="statusFilter"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Tous les statuts</option>
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
                        </select>
                    </div>

                    <!-- Add User Button -->
                    <button onclick="openModal()"
                        class="flex items-center gap-2 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="font-semibold">Ajouter un utilisateur</span>
                    </button>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Utilisateur</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Email</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Rôle</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Zone d'Intervention</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Statut</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody" class="divide-y divide-gray-200">
                            <!-- Users will be dynamically inserted here -->
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="bg-gray-50 px-6 py-4 flex items-center justify-between border-t border-gray-200">
                    <div class="text-sm text-gray-600">
                        Affichage de <span class="font-semibold">1</span> à <span class="font-semibold">10</span> sur
                        <span class="font-semibold" id="totalUsers">0</span> utilisateurs
                    </div>
                    <div class="flex gap-2">
                        <button
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            disabled>
                            Précédent
                        </button>
                        <button
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                            1
                        </button>
                        <button
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                            2
                        </button>
                        <button
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                            Suivant
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal for Create/Edit User -->
    <div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 modal-backdrop">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto modal-content">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h3 id="modalTitle" class="text-xl font-bold text-gray-800">Ajouter un utilisateur</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="userForm" class="p-6 space-y-6">
                <input type="hidden" id="userId" value="">

                <!-- Name -->
                <div>
                    <label for="userName" class="block text-sm font-semibold text-gray-700 mb-2">Nom complet *</label>
                    <input type="text" id="userName" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Ex: Jean Dupont">
                </div>

                <!-- Email -->
                <div>
                    <label for="userEmail" class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                    <input type="email" id="userEmail" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="exemple@email.com">
                </div>

                <!-- Password -->
                <div>
                    <label for="userPassword" class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe
                        *</label>
                    <div class="relative">
                        <input type="password" id="userPassword" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="••••••••">
                        <button type="button" onclick="togglePassword()"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Minimum 8 caractères</p>
                </div>

                <!-- Role -->
                <div>
                    <label for="userRole" class="block text-sm font-semibold text-gray-700 mb-2">Rôle *</label>
                    <select id="userRole" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner un rôle</option>
                        <option value="admin">Administrateur</option>
                        <option value="analyste">Analyste</option>
                        <option value="membre">Membre</option>
                    </select>
                </div>

                <!-- Zone d'Intervention (Hierarchical) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="userDepartement" class="block text-sm font-semibold text-gray-700 mb-2">Département
                            *</label>
                        <select id="userDepartement" required onchange="updateCirconscriptions()"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Sélectionner un département</option>
                            <option value="dakar">Dakar</option>
                            <option value="thies">Thiès</option>
                            <option value="saint-louis">Saint-Louis</option>
                            <option value="diourbel">Diourbel</option>
                            <option value="kaolack">Kaolack</option>
                        </select>
                    </div>

                    <div>
                        <label for="userCirconscription"
                            class="block text-sm font-semibold text-gray-700 mb-2">Circonscription *</label>
                        <select id="userCirconscription" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            disabled>
                            <option value="">Sélectionner d'abord un département</option>
                        </select>
                    </div>
                </div>

                <!-- Parrain (Autocomplete) -->
                <div>
                    <label for="userParrain" class="block text-sm font-semibold text-gray-700 mb-2">Parrain
                        (optionnel)</label>
                    <div class="relative">
                        <input type="text" id="userParrain"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Rechercher un parrain..." autocomplete="off"
                            oninput="searchParrain(this.value)">
                        <input type="hidden" id="userParrainId" value="">

                        <!-- Autocomplete Dropdown -->
                        <div id="parrainDropdown"
                            class="hidden absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg autocomplete-dropdown">
                            <!-- Results will be dynamically inserted here -->
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Commencez à taper pour rechercher</p>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Statut</label>
                    <div class="flex items-center gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="userStatus" value="actif" checked
                                class="w-4 h-4 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Actif</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="userStatus" value="inactif"
                                class="w-4 h-4 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Inactif</span>
                        </label>
                    </div>
                </div>
            </form>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end gap-3 p-6 border-t border-gray-200 bg-gray-50">
                <button onclick="closeModal()" type="button"
                    class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-medium">
                    Annuler
                </button>
                <button onclick="saveUser()" type="button"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium shadow-md">
                    Enregistrer
                </button>
            </div>
        </div>
    </div>

    <script>
        // Sample data
        const users = [{
                id: 1,
                name: 'Amadou Diallo',
                email: 'amadou.diallo@example.com',
                role: 'admin',
                departement: 'Dakar',
                circonscription: 'Dakar Centre',
                status: 'actif',
                parrain: null
            },
            {
                id: 2,
                name: 'Fatou Sall',
                email: 'fatou.sall@example.com',
                role: 'analyste',
                departement: 'Thiès',
                circonscription: 'Thiès Nord',
                status: 'actif',
                parrain: 'Amadou Diallo'
            },
            {
                id: 3,
                name: 'Moussa Ndiaye',
                email: 'moussa.ndiaye@example.com',
                role: 'membre',
                departement: 'Saint-Louis',
                circonscription: 'Saint-Louis Commune',
                status: 'actif',
                parrain: 'Fatou Sall'
            },
            {
                id: 4,
                name: 'Aïssatou Ba',
                email: 'aissatou.ba@example.com',
                role: 'analyste',
                departement: 'Diourbel',
                circonscription: 'Diourbel Centre',
                status: 'inactif',
                parrain: 'Amadou Diallo'
            },
            {
                id: 5,
                name: 'Ibrahima Sarr',
                email: 'ibrahima.sarr@example.com',
                role: 'membre',
                departement: 'Kaolack',
                circonscription: 'Kaolack Nord',
                status: 'actif',
                parrain: 'Fatou Sall'
            },
            {
                id: 6,
                name: 'Mariama Diop',
                email: 'mariama.diop@example.com',
                role: 'membre',
                departement: 'Dakar',
                circonscription: 'Dakar Plateau',
                status: 'actif',
                parrain: 'Amadou Diallo'
            },
            {
                id: 7,
                name: 'Ousmane Fall',
                email: 'ousmane.fall@example.com',
                role: 'analyste',
                departement: 'Thiès',
                circonscription: 'Thiès Sud',
                status: 'actif',
                parrain: null
            },
            {
                id: 8,
                name: 'Khady Gueye',
                email: 'khady.gueye@example.com',
                role: 'membre',
                departement: 'Saint-Louis',
                circonscription: 'Saint-Louis Banlieue',
                status: 'inactif',
                parrain: 'Ousmane Fall'
            },
        ];

        const circonscriptions = {
            'dakar': ['Dakar Centre', 'Dakar Plateau', 'Dakar Médina', 'Dakar Parcelles'],
            'thies': ['Thiès Nord', 'Thiès Sud', 'Thiès Est', 'Thiès Ouest'],
            'saint-louis': ['Saint-Louis Commune', 'Saint-Louis Banlieue', 'Saint-Louis Nord'],
            'diourbel': ['Diourbel Centre', 'Diourbel Nord', 'Diourbel Sud'],
            'kaolack': ['Kaolack Nord', 'Kaolack Sud', 'Kaolack Centre']
        };

        // Initialize table
        function renderUsers(filteredUsers = users) {
            const tbody = document.getElementById('usersTableBody');
            tbody.innerHTML = '';

            filteredUsers.forEach(user => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50 transition';

                const roleColors = {
                    'admin': 'bg-purple-100 text-purple-800',
                    'analyste': 'bg-blue-100 text-blue-800',
                    'membre': 'bg-green-100 text-green-800'
                };

                const roleLabels = {
                    'admin': 'Administrateur',
                    'analyste': 'Analyste',
                    'membre': 'Membre'
                };

                const statusColors = {
                    'actif': 'bg-green-100 text-green-800',
                    'inactif': 'bg-gray-100 text-gray-800'
                };

                row.innerHTML = `
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                                ${user.name.split(' ').map(n => n[0]).join('')}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">${user.name}</p>
                                ${user.parrain ? `<p class="text-xs text-gray-500">Parrain: ${user.parrain}</p>` : ''}
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">${user.email}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ${roleColors[user.role]}">
                            ${roleLabels[user.role]}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm">
                            <p class="font-medium text-gray-800">${user.departement}</p>
                            <p class="text-gray-500">${user.circonscription}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ${statusColors[user.status]}">
                            ${user.status.charAt(0).toUpperCase() + user.status.slice(1)}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <button onclick="viewUser(${user.id})" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="Voir">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button onclick="editUser(${user.id})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Modifier">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button onclick="deleteUser(${user.id})" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Supprimer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                `;

                tbody.appendChild(row);
            });

            document.getElementById('totalUsers').textContent = filteredUsers.length;
        }

        // Filter functionality
        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const roleFilter = document.getElementById('roleFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;

            const filtered = users.filter(user => {
                const matchesSearch = user.name.toLowerCase().includes(searchTerm) || user.email.toLowerCase()
                    .includes(searchTerm);
                const matchesRole = !roleFilter || user.role === roleFilter;
                const matchesStatus = !statusFilter || user.status === statusFilter;

                return matchesSearch && matchesRole && matchesStatus;
            });

            renderUsers(filtered);
        }

        document.getElementById('searchInput').addEventListener('input', applyFilters);
        document.getElementById('roleFilter').addEventListener('change', applyFilters);
        document.getElementById('statusFilter').addEventListener('change', applyFilters);

        // Modal functions
        function openModal(userId = null) {
            const modal = document.getElementById('userModal');
            const modalTitle = document.getElementById('modalTitle');

            if (userId) {
                modalTitle.textContent = 'Modifier l\'utilisateur';
                // Load user data here
            } else {
                modalTitle.textContent = 'Ajouter un utilisateur';
                document.getElementById('userForm').reset();
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('userModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.getElementById('userForm').reset();
            document.getElementById('userCirconscription').disabled = true;
            document.getElementById('parrainDropdown').classList.add('hidden');
        }

        function editUser(userId) {
            const user = users.find(u => u.id === userId);
            if (user) {
                document.getElementById('userId').value = user.id;
                document.getElementById('userName').value = user.name;
                document.getElementById('userEmail').value = user.email;
                document.getElementById('userRole').value = user.role;
                document.getElementById('userDepartement').value = user.departement.toLowerCase();
                updateCirconscriptions();
                document.getElementById('userCirconscription').value = user.circonscription;
                document.querySelector(`input[name="userStatus"][value="${user.status}"]`).checked = true;

                openModal(userId);
            }
        }

        function deleteUser(userId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')) {
                const index = users.findIndex(u => u.id === userId);
                if (index > -1) {
                    users.splice(index, 1);
                    renderUsers();
                }
            }
        }

        function saveUser() {
            const form = document.getElementById('userForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Here you would normally send data to the server
            alert('Utilisateur enregistré avec succès !');
            closeModal();
        }

        // Update circonscriptions based on selected departement
        function updateCirconscriptions() {
            const departement = document.getElementById('userDepartement').value;
            const circonscriptionSelect = document.getElementById('userCirconscription');

            circonscriptionSelect.innerHTML = '<option value="">Sélectionner une circonscription</option>';

            if (departement && circonscriptions[departement]) {
                circonscriptionSelect.disabled = false;
                circonscriptions[departement].forEach(circ => {
                    const option = document.createElement('option');
                    option.value = circ;
                    option.textContent = circ;
                    circonscriptionSelect.appendChild(option);
                });
            } else {
                circonscriptionSelect.disabled = true;
            }
        }

        // Parrain autocomplete
        let searchTimeout;

        function searchParrain(query) {
            clearTimeout(searchTimeout);

            if (query.length < 2) {
                document.getElementById('parrainDropdown').classList.add('hidden');
                return;
            }

            searchTimeout = setTimeout(() => {
                const results = users.filter(user =>
                    user.name.toLowerCase().includes(query.toLowerCase()) ||
                    user.email.toLowerCase().includes(query.toLowerCase())
                );

                displayParrainResults(results);
            }, 300);
        }

        function displayParrainResults(results) {
            const dropdown = document.getElementById('parrainDropdown');

            if (results.length === 0) {
                dropdown.innerHTML = '<div class="p-3 text-sm text-gray-500">Aucun résultat trouvé</div>';
                dropdown.classList.remove('hidden');
                return;
            }

            dropdown.innerHTML = results.map(user => `
                <div onclick="selectParrain(${user.id}, '${user.name}')" class="p-3 hover:bg-gray-100 cursor-pointer transition">
                    <p class="font-medium text-gray-800">${user.name}</p>
                    <p class="text-xs text-gray-500">${user.email} - ${user.role}</p>
                </div>
            `).join('');

            dropdown.classList.remove('hidden');
        }

        function selectParrain(id, name) {
            document.getElementById('userParrain').value = name;
            document.getElementById('userParrainId').value = id;
            document.getElementById('parrainDropdown').classList.add('hidden');
        }

        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('userPassword');
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const parrainInput = document.getElementById('userParrain');
            const dropdown = document.getElementById('parrainDropdown');

            if (!parrainInput.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // Initialize
        renderUsers();
    </script>
@endsection
