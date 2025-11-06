@extends('admin.layouts.app')

@section('page_title', 'Gestion de la Géographie')

@section('page_subtitle', 'Gérez la hiérarchie géographique de votre système')

@section('content')

    <!-- Departments View -->
    <div id="departmentsView">

        <!-- Search and Filter -->
        <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0">
                <div class="flex-1 max-w-md">
                    <div class="relative">
                        <input type="text" id="searchDepartments" placeholder="Rechercher un département..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <select class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                        <option>Trier par: Nom (A-Z)</option>
                        <option>Trier par: Nom (Z-A)</option>
                        <option>Trier par: Circonscriptions</option>
                    </select>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="openDepartmentModal()"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                        <i class="fas fa-plus"></i>
                        <span>Ajouter un Département</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Departments Table -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nom du Département
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Code
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Circonscriptions
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Communes
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Bureaux de Vote
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="departmentsTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Sample Data -->
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div
                                        class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-map-marker-alt text-blue-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Atlantique</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900 font-mono">ATL-001</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-layer-group mr-2"></i>
                                    8 circonscriptions
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                24 communes
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                156 bureaux
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button onclick="viewDepartmentDetails('Atlantique', 'ATL-001')"
                                    class="text-blue-600 hover:text-blue-900 mr-3" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="editDepartment('Atlantique', 'ATL-001')"
                                    class="text-green-600 hover:text-green-900 mr-3" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteDepartment('Atlantique')" class="text-red-600 hover:text-red-900"
                                    title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div
                                        class="flex-shrink-0 h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-map-marker-alt text-green-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Littoral</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900 font-mono">LIT-002</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-layer-group mr-2"></i>
                                    13 circonscriptions
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                19 communes
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                289 bureaux
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button onclick="viewDepartmentDetails('Littoral', 'LIT-002')"
                                    class="text-blue-600 hover:text-blue-900 mr-3" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="editDepartment('Littoral', 'LIT-002')"
                                    class="text-green-600 hover:text-green-900 mr-3" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteDepartment('Littoral')" class="text-red-600 hover:text-red-900"
                                    title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div
                                        class="flex-shrink-0 h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-map-marker-alt text-purple-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Ouémé</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900 font-mono">OUE-003</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-layer-group mr-2"></i>
                                    9 circonscriptions
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                18 communes
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                198 bureaux
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button onclick="viewDepartmentDetails('Ouémé', 'OUE-003')"
                                    class="text-blue-600 hover:text-blue-900 mr-3" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="editDepartment('Ouémé', 'OUE-003')"
                                    class="text-green-600 hover:text-green-900 mr-3" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteDepartment('Ouémé')" class="text-red-600 hover:text-red-900"
                                    title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div
                                        class="flex-shrink-0 h-10 w-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-map-marker-alt text-orange-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Borgou</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900 font-mono">BOR-004</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-layer-group mr-2"></i>
                                    8 circonscriptions
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                16 communes
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                142 bureaux
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button onclick="viewDepartmentDetails('Borgou', 'BOR-004')"
                                    class="text-blue-600 hover:text-blue-900 mr-3" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="editDepartment('Borgou', 'BOR-004')"
                                    class="text-green-600 hover:text-green-900 mr-3" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteDepartment('Borgou')" class="text-red-600 hover:text-red-900"
                                    title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                <div class="flex-1 flex justify-between sm:hidden">
                    <button
                        class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Précédent
                    </button>
                    <button
                        class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Suivant
                    </button>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Affichage de <span class="font-medium">1</span> à <span class="font-medium">4</span> sur <span
                                class="font-medium">4</span> résultats
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                            <button
                                class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button
                                class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">
                                1
                            </button>
                            <button
                                class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Circonscriptions View (Hidden by default) -->
    <div id="circonscriptionsView" class="hidden">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Circonscriptions - <span id="currentDepartmentName"></span>
                </h2>
                <p class="text-gray-600 mt-1">Gérez les circonscriptions de ce département</p>
            </div>
            <button onclick="openCirconscriptionModal()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                <i class="fas fa-plus"></i>
                <span>Ajouter une Circonscription</span>
            </button>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0">
                <div class="flex-1 max-w-md">
                    <div class="relative">
                        <input type="text" id="searchCirconscriptions" placeholder="Rechercher une circonscription..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Circonscriptions Table -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nom de la Circonscription
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Code
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Communes
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Bureaux de Vote
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="circonscriptionsTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Data will be populated dynamically -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </main>
    </div>
    </div>

    <!-- Department Modal -->
    <div id="departmentModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900" id="departmentModalTitle">Ajouter un Département</h3>
                <button onclick="closeDepartmentModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="departmentForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom du Département *</label>
                    <input type="text" id="departmentName" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                        placeholder="Ex: Atlantique">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Code du Département *</label>
                    <input type="text" id="departmentCode" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                        placeholder="Ex: ATL-001">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="departmentDescription" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                        placeholder="Description optionnelle du département"></textarea>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeDepartmentModal()"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Annuler
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Circonscription Modal -->
    <div id="circonscriptionModal"
        class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900" id="circonscriptionModalTitle">Ajouter une Circonscription
                </h3>
                <button onclick="closeCirconscriptionModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="circonscriptionForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom de la Circonscription *</label>
                    <input type="text" id="circonscriptionName" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                        placeholder="Ex: Circonscription 1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Code de la Circonscription *</label>
                    <input type="text" id="circonscriptionCode" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                        placeholder="Ex: CIR-001">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Département</label>
                    <input type="text" id="circonscriptionDepartment" readonly
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50" value="">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="circonscriptionDescription" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                        placeholder="Description optionnelle de la circonscription"></textarea>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeCirconscriptionModal()"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Annuler
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentDepartment = null;

        // Department Modal Functions
        function openDepartmentModal(edit = false, name = '', code = '') {
            const modal = document.getElementById('departmentModal');
            const title = document.getElementById('departmentModalTitle');

            if (edit) {
                title.textContent = 'Modifier le Département';
                document.getElementById('departmentName').value = name;
                document.getElementById('departmentCode').value = code;
            } else {
                title.textContent = 'Ajouter un Département';
                document.getElementById('departmentForm').reset();
            }

            modal.classList.remove('hidden');
        }

        function closeDepartmentModal() {
            document.getElementById('departmentModal').classList.add('hidden');
            document.getElementById('departmentForm').reset();
        }

        function editDepartment(name, code) {
            openDepartmentModal(true, name, code);
        }

        function deleteDepartment(name) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer le département "${name}" ? Cette action est irréversible.`)) {
                alert('Département supprimé avec succès');
            }
        }

        // Circonscription Modal Functions
        function openCirconscriptionModal(edit = false, name = '', code = '') {
            const modal = document.getElementById('circonscriptionModal');
            const title = document.getElementById('circonscriptionModalTitle');
            const deptField = document.getElementById('circonscriptionDepartment');

            deptField.value = currentDepartment || '';

            if (edit) {
                title.textContent = 'Modifier la Circonscription';
                document.getElementById('circonscriptionName').value = name;
                document.getElementById('circonscriptionCode').value = code;
            } else {
                title.textContent = 'Ajouter une Circonscription';
                document.getElementById('circonscriptionForm').reset();
                deptField.value = currentDepartment || '';
            }

            modal.classList.remove('hidden');
        }

        function closeCirconscriptionModal() {
            document.getElementById('circonscriptionModal').classList.add('hidden');
            document.getElementById('circonscriptionForm').reset();
        }

        // View Navigation Functions
        function showDepartments() {
            document.getElementById('departmentsView').classList.remove('hidden');
            document.getElementById('circonscriptionsView').classList.add('hidden');
            currentDepartment = null;
            updateBreadcrumb();
        }

        function viewDepartmentDetails(departmentName, departmentCode) {
            currentDepartment = departmentName;
            document.getElementById('currentDepartmentName').textContent = departmentName;
            document.getElementById('departmentsView').classList.add('hidden');
            document.getElementById('circonscriptionsView').classList.remove('hidden');
            updateBreadcrumb(departmentName);
            loadCirconscriptions(departmentName);
        }

        function updateBreadcrumb(departmentName = null) {
            const breadcrumb = document.getElementById('breadcrumb');
            if (departmentName) {
                breadcrumb.innerHTML = `
                    <a href="#" onclick="showDepartments()" class="text-blue-600 hover:text-blue-800">Départements</a>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                    <span class="text-gray-700">${departmentName}</span>
                `;
            } else {
                breadcrumb.innerHTML = `
                    <a href="#" onclick="showDepartments()" class="text-blue-600 hover:text-blue-800">Départements</a>
                `;
            }
        }

        function loadCirconscriptions(departmentName) {
            const tbody = document.getElementById('circonscriptionsTableBody');

            // Sample data - would be loaded from API in production
            const circonscriptions = {
                'Atlantique': [{
                        name: 'Circonscription 1',
                        code: 'ATL-CIR-001',
                        communes: 3,
                        bureaux: 18
                    },
                    {
                        name: 'Circonscription 2',
                        code: 'ATL-CIR-002',
                        communes: 4,
                        bureaux: 24
                    },
                    {
                        name: 'Circonscription 3',
                        code: 'ATL-CIR-003',
                        communes: 2,
                        bureaux: 15
                    },
                ],
                'Littoral': [{
                        name: 'Circonscription 1',
                        code: 'LIT-CIR-001',
                        communes: 5,
                        bureaux: 45
                    },
                    {
                        name: 'Circonscription 2',
                        code: 'LIT-CIR-002',
                        communes: 4,
                        bureaux: 38
                    },
                ],
                'Ouémé': [{
                        name: 'Circonscription 1',
                        code: 'OUE-CIR-001',
                        communes: 3,
                        bureaux: 22
                    },
                    {
                        name: 'Circonscription 2',
                        code: 'OUE-CIR-002',
                        communes: 2,
                        bureaux: 18
                    },
                ],
                'Borgou': [{
                        name: 'Circonscription 1',
                        code: 'BOR-CIR-001',
                        communes: 4,
                        bureaux: 28
                    },
                    {
                        name: 'Circonscription 2',
                        code: 'BOR-CIR-002',
                        communes: 3,
                        bureaux: 21
                    },
                ]
            };

            const data = circonscriptions[departmentName] || [];

            tbody.innerHTML = data.map(circ => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-layer-group text-indigo-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">${circ.name}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-900 font-mono">${circ.code}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-building mr-2"></i>
                            ${circ.communes} communes
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${circ.bureaux} bureaux
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <button onclick="editCirconscription('${circ.name}', '${circ.code}')" class="text-green-600 hover:text-green-900 mr-3" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteCirconscription('${circ.name}')" class="text-red-600 hover:text-red-900" title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        function editCirconscription(name, code) {
            openCirconscriptionModal(true, name, code);
        }

        function deleteCirconscription(name) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer la circonscription "${name}" ?`)) {
                alert('Circonscription supprimée avec succès');
            }
        }

        // Form Submissions
        document.getElementById('departmentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Département enregistré avec succès');
            closeDepartmentModal();
        });

        document.getElementById('circonscriptionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Circonscription enregistrée avec succès');
            closeCirconscriptionModal();
        });

        // Search Functionality
        document.getElementById('searchDepartments').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#departmentsTableBody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        document.getElementById('searchCirconscriptions').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#circonscriptionsTableBody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Close modals when clicking outside
        window.onclick = function(event) {
            const departmentModal = document.getElementById('departmentModal');
            const circonscriptionModal = document.getElementById('circonscriptionModal');

            if (event.target === departmentModal) {
                closeDepartmentModal();
            }
            if (event.target === circonscriptionModal) {
                closeCirconscriptionModal();
            }
        }
    </script>

@endsection
