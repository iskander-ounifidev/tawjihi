<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Catégories de FAQ</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* A simple style for modal transitions */
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow-x: hidden; overflow-y: hidden; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800">
  



   <div class="flex h-screen">
        
        <!-- Left Sidebar -->
        @include('layouts.partials.aside')

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-10 overflow-y-auto">
            <!-- Page Title/Header -->
        

            <!-- Page Content -->
            <div class="content">

  <div class="container mx-auto px-4 sm:px-8 py-8">
        <!-- Page Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900">Gestion des Catégories de FAQ</h1>
            <button id="add-category-button" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-semibold flex items-center gap-2 hover:bg-blue-700 transition-colors">
                <i class="fas fa-plus"></i>
                <span class="hidden sm:inline">Ajouter une catégorie</span>
            </button>
        </div>

        <!-- Success/Error Alerts -->
        @if (session('success'))
            <div id="alert-success" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md flex justify-between items-center" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <p class="font-bold">{{ session('success') }}</p>
                </div>
                <button onclick="document.getElementById('alert-success').style.display='none'">×</button>
            </div>
        @endif
        @if ($errors->any())
             <div id="alert-error" class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                <p class="font-bold">Erreur de validation</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Categories Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs text-slate-700 uppercase bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3">#</th>
                            <th scope="col" class="px-6 py-3">Nom</th>
                            <th scope="col" class="px-6 py-3">Slug</th>
                            <th scope="col" class="px-6 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $categorie)
                            <tr class="bg-white border-b hover:bg-slate-50">
                                <th scope="row" class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap">{{ $categorie->id }}</th>
                                <td class="px-6 py-4">{{ $categorie->name }}</td>
                                <td class="px-6 py-4 font-mono">{{ $categorie->slug }}</td>
                                <td class="px-6 py-4 text-center">
                                    <button
                                        class="edit-button font-medium text-blue-600 hover:underline mx-2"
                                        data-id="{{ $categorie->id }}"
                                        data-name="{{ $categorie->name }}"
                                        data-slug="{{ $categorie->slug }}"
                                        data-action="{{ route('dashboard.categorie_faq.update', $categorie) }}">
                                        Modifier
                                    </button>
                                    <button
                                        class="delete-button font-medium text-red-600 hover:underline mx-2"
                                        data-action="{{ route('dashboard.categorie_faq.destroy', $categorie) }}">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-8 text-slate-500">
                                    Aucune catégorie trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="category-modal" class="modal-container hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-auto">
            <div class="flex justify-between items-center p-5 border-b">
                <h3 id="modal-title" class="text-xl font-bold">Ajouter une catégorie</h3>
                <button class="modal-close-button text-slate-400 hover:text-slate-800">×</button>
            </div>
            <form id="category-form" method="POST" action="{{ route('dashboard.categorie_faq.store') }}">
                @csrf
                <div id="modal-method-field"></div>
                <div class="p-6 space-y-4">
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-slate-900">Nom de la catégorie</label>
                        <input type="text" name="name" id="name" class="bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="ex: Inscription" required>
                    </div>
                    <div>
                        <label for="slug" class="block mb-2 text-sm font-medium text-slate-900">Slug</label>
                        <input type="text" name="slug" id="slug" class="bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="ex: inscription" required>
                    </div>
                </div>
                <div class="flex items-center p-6 border-t space-x-2 rtl:space-x-reverse">
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Enregistrer</button>
                    <button type="button" class="modal-close-button text-slate-500 bg-white hover:bg-slate-100 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg border border-slate-200 text-sm font-medium px-5 py-2.5">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="modal-container hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-auto">
             <form id="delete-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="p-6 text-center">
                    <i class="fas fa-exclamation-triangle text-5xl text-red-500 mx-auto mb-4"></i>
                    <h3 class="mb-5 text-lg font-normal text-slate-600">Êtes-vous sûr de vouloir supprimer cette catégorie ?</h3>
                    <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">
                        Oui, supprimer
                    </button>
                    <button type="button" class="modal-close-button text-slate-500 bg-white hover:bg-slate-100 focus:ring-4 focus:outline-none focus:ring-slate-200 rounded-lg border border-slate-200 text-sm font-medium px-5 py-2.5">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const addCategoryButton = document.getElementById('add-category-button');
            const editButtons = document.querySelectorAll('.edit-button');
            const deleteButtons = document.querySelectorAll('.delete-button');

            const categoryModal = document.getElementById('category-modal');
            const deleteModal = document.getElementById('delete-modal');
            
            const categoryForm = document.getElementById('category-form');
            const deleteForm = document.getElementById('delete-form');

            const modalTitle = document.getElementById('modal-title');
            const modalMethodField = document.getElementById('modal-method-field');
            const nameInput = document.getElementById('name');
            const slugInput = document.getElementById('slug');

            // --- Generic Modal Logic ---
            const openModal = (modal) => modal.classList.remove('hidden');
            const closeModal = (modal) => modal.classList.add('hidden');

            document.querySelectorAll('.modal-container').forEach(modal => {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal || e.target.closest('.modal-close-button')) {
                        closeModal(modal);
                    }
                });
            });

            // --- Add Category Logic ---
            addCategoryButton.addEventListener('click', () => {
                // Reset form for "Add"
                categoryForm.action = "{{ route('dashboard.categorie_faq.store') }}";
                modalMethodField.innerHTML = ''; // No method spoofing for POST
                modalTitle.textContent = 'Ajouter une catégorie';
                nameInput.value = '';
                slugInput.value = '';
                openModal(categoryModal);
            });

            // --- Edit Category Logic ---
            editButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Populate form for "Edit"
                    categoryForm.action = button.dataset.action;
                    modalMethodField.innerHTML = `@method('PUT')`;
                    modalTitle.textContent = 'Modifier la catégorie';
                    nameInput.value = button.dataset.name;
                    slugInput.value = button.dataset.slug;
                    openModal(categoryModal);
                });
            });

            // --- Delete Category Logic ---
            deleteButtons.forEach(button => {
                button.addEventListener('click', () => {
                    deleteForm.action = button.dataset.action;
                    openModal(deleteModal);
                });
            });

            // --- Slug Generation ---
            nameInput.addEventListener('keyup', () => {
                // Génère un slug compatible avec l'arabe et les caractères latins
                slugInput.value = nameInput.value
                    .toLowerCase()
                    .trim()
                    .replace(/\s+/g, '-') // espaces en tirets
                    .replace(/[\u0640-\u06FF\w\-]+/gu, function(match) {
                        // conserve lettres arabes, lettres latines, chiffres, tirets/underscores
                        return match;
                    })
                    .replace(/[^-\w\u0600-\u06FF]+/gu, '') // retire tout sauf arabe, latin, chiffres, tirets
                    .replace(/\-\-+/g, '-') // plusieurs tirets en un seul
                    .replace(/^-+/, '') // trim début
                    .replace(/-+$/, ''); // trim fin
            });
        });
    </script>

        </div>
            
        </main>
    </div>
    </body>