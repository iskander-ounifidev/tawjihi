<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CSRF Token for Laravel security -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Gestion des Utilisateurs</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* A little bit of custom CSS to ensure the Bootstrap modal backdrop works well with the layout */
        .modal-backdrop {
            z-index: 40; /* Make sure it's below the modal (z-50) */
        }
    </style>
</head>
<body class="h-full font-sans">

<div class="flex h-full">
    <!-- Static sidebar for desktop -->
    <div class="hidden md:flex md:w-64 md:flex-col md:inset-y-0">
@include('layouts.partials.aside')



    </div>

    <!-- Main content area -->
    <div class="flex flex-col flex-1">
        <main class="flex-1">
            <div class="py-8 px-4 sm:px-6 md:px-8">
                <!-- Page Header -->
                <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                    <h1 class="text-3xl font-bold text-slate-800">Gestion des Utilisateurs</h1>
                    <!-- Button to open the creation modal -->
                    <button class="flex items-center justify-center text-white font-bold py-3 px-6 rounded-lg shadow-lg transform hover:scale-105 transition-all duration-300 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700" data-bs-toggle="modal" data-bs-target="#userModal" id="addUserBtn">
                        <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                        Ajouter un utilisateur
                    </button>
                </div>

                <!-- Table to display users -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="text-xs text-slate-700 uppercase bg-slate-100">
                                <tr>
                                    <th scope="col" class="px-6 py-4">ID</th>
                                    <th scope="col" class="px-6 py-4">Nom</th>
                                    <th scope="col" class="px-6 py-4">Email</th>
                                    <th scope="col" class="px-6 py-4">Rôle</th>
                                    <th scope="col" class="px-6 py-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="user-table-body" class="divide-y divide-slate-200">
                                <!-- Users will be loaded here by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>


<!-- Modal to create and edit a user -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true" style="--bs-modal-zindex: 1055;">
    <div class="modal-dialog modal-dialog-centered max-w-lg mx-auto">
        <!-- The modal content is styled with Tailwind CSS -->
        <div class="modal-content relative bg-white rounded-xl shadow-2xl">
            <div class="modal-header flex items-start justify-between p-5 border-b border-slate-200 rounded-t-xl">
                <h3 class="text-xl font-semibold text-slate-800" id="modalTitle">
                    Ajouter un utilisateur
                </h3>
                <button type="button" class="p-1 -mt-1 -mr-1 text-slate-400 bg-transparent hover:bg-slate-200 rounded-lg text-sm ml-auto inline-flex items-center" data-bs-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            </div>
            <!-- Modal body -->
            <div class="modal-body p-6">
                <form id="userForm" class="space-y-5">
                    <input type="hidden" id="userId">
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-slate-700">Nom</label>
                        <input type="text" id="name" class="w-full p-3 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required>
                    </div>
                    <div>
                        <label for="email" class="block mb-2 text-sm font-medium text-slate-700">Email</label>
                        <input type="email" id="email" class="w-full p-3 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" required>
                    </div>
                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-slate-700">Mot de passe</label>
                        <input type="password" id="password" class="w-full p-3 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <p class="mt-2 text-xs text-slate-500">Laissez vide pour ne pas changer le mot de passe.</p>
                    </div>
                    <div>
                        <label for="role" class="block mb-2 text-sm font-medium text-slate-700">Rôle</label>
                        <select id="role" class="w-full p-3 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="visitor">Visiteur</option>
                            <option value="editor">Éditeur</option>
                            <option value="admin">Administrateur</option>
                        </select>
                    </div>
                </form>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer flex items-center justify-end p-5 space-x-3 border-t border-slate-200 rounded-b-xl">
                <button type="button" class="text-slate-600 bg-white hover:bg-slate-100 rounded-lg border border-slate-200 text-sm font-medium px-5 py-2.5" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700" id="saveUserBtn">Sauvegarder</button>
            </div>
        </div>
    </div>
</div>


<!-- Bootstrap 5 JS Bundle (REQUIRED for modal functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Our CRUD JS script -->
<script>
document.addEventListener('DOMContentLoaded', () => {

    const userTableBody = document.getElementById('user-table-body');
    const userModal = new bootstrap.Modal(document.getElementById('userModal'));
    const userForm = document.getElementById('userForm');
    const modalTitle = document.getElementById('modalTitle');
    const saveUserBtn = document.getElementById('saveUserBtn');
    const addUserBtn = document.getElementById('addUserBtn');

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken
    };
    
    // --- UPDATED JAVASCRIPT TO GENERATE NEW ROW STYLE WITH ICONS ---
    const fetchUsers = async () => {
        userTableBody.innerHTML = `<tr><td colspan="5" class="text-center p-8 text-slate-500">Chargement...</td></tr>`;
        try {
            const response = await fetch('/dashboard/users', { headers: {'Accept': 'application/json'} });
            if (!response.ok) throw new Error('HTTP Error: ' + response.status);
            
            let users = await response.json();
            if (users.data) users = users.data;
            
            userTableBody.innerHTML = '';
            if (!Array.isArray(users) || users.length === 0) {
                userTableBody.innerHTML = `<tr><td colspan="5" class="text-center p-8 text-slate-500">Aucun utilisateur trouvé.</td></tr>`;
                return;
            }

            users.forEach(user => {
                const roleBadges = {
                    admin: '<span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Admin</span>',
                    editor: '<span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Éditeur</span>',
                    visitor: '<span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Visiteur</span>'
                };
                const row = `
                    <tr class="bg-white hover:bg-slate-50 transition-colors duration-200">
                        <td class="px-6 py-4 font-mono text-slate-500">${user.id}</td>
                        <td class="px-6 py-4 font-medium text-slate-900">${user.name}</td>
                        <td class="px-6 py-4">${user.email}</td>
                        <td class="px-6 py-4">${roleBadges[user.role] || 'N/A'}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center space-x-4">
                                <button class="text-slate-500 hover:text-blue-600 transition-colors edit-btn" data-id="${user.id}" title="Modifier">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </button>
                                <button class="text-slate-500 hover:text-red-600 transition-colors delete-btn" data-id="${user.id}" title="Supprimer">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                userTableBody.innerHTML += row;
            });
        } catch (error) {
            userTableBody.innerHTML = `<tr><td colspan="5" class="text-center p-8 text-red-600">Erreur lors du chargement des utilisateurs.</td></tr>`;
            console.error(error);
        }
    };

    saveUserBtn.addEventListener('click', async () => {
        const userId = document.getElementById('userId').value;
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const role = document.getElementById('role').value;
        const url = userId ? `/dashboard/users/${userId}` : '/dashboard/users';
        const method = userId ? 'PUT' : 'POST';
        const userData = { name, email, role };
        if (password) userData.password = password;
        try {
            const response = await fetch(url, { method, headers, body: JSON.stringify(userData) });
            if (!response.ok) {
                const errorData = await response.json();
                alert(`Erreur: ${JSON.stringify(errorData.errors)}`);
                throw new Error('Save failed');
            }
            userModal.hide();
            fetchUsers();
        } catch (error) {
            console.error('Save Error:', error);
        }
    });

    userTableBody.addEventListener('click', async (e) => {
        const button = e.target.closest('button');
        if (!button) return;
        
        const id = button.dataset.id;
        if (!id) return;
        
        if (button.classList.contains('edit-btn')) {
            try {
                const response = await fetch(`/dashboard/users/${id}`, { headers: {'Accept': 'application/json'} });
                const user = await response.json();
                modalTitle.textContent = 'Modifier l\'utilisateur';
                document.getElementById('userId').value = user.id;
                document.getElementById('name').value = user.name;
                document.getElementById('email').value = user.email;
                document.getElementById('password').value = '';
                document.getElementById('role').value = user.role;
                userModal.show();
            } catch (error) {
                console.error('Error fetching user for edit:', error);
            }
        }
        if (button.classList.contains('delete-btn')) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')) {
                try {
                    await fetch(`/dashboard/users/${id}`, { method: 'DELETE', headers });
                    fetchUsers();
                } catch (error) {
                    console.error('Error deleting user:', error);
                }
            }
        }
    });

    addUserBtn.addEventListener('click', () => {
        modalTitle.textContent = 'Ajouter un utilisateur';
        userForm.reset();
        document.getElementById('userId').value = '';
        document.getElementById('password').setAttribute('required', 'required');
    });

    document.getElementById('userModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('password').removeAttribute('required');
    });

    fetchUsers();
});
</script>

</body>
</html>