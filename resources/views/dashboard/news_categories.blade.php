<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Catégories d'Actualités</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans">
    

   <div class="flex h-screen">
        
        <!-- Left Sidebar -->
        @include('layouts.partials.aside')

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-10 overflow-y-auto">
            <!-- Page Title/Header -->
        

            <!-- Page Content -->
            <div class="content">

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- En-tête de la page --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Catégories d'Actualités</h1>
            <p class="mt-1 text-slate-500">Gérez les catégories pour organiser vos articles.</p>
        </div>
        <button id="openCreateModalBtn" class="mt-4 sm:mt-0 flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300 transform hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
            <span>Ajouter une catégorie</span>
        </button>
    </div>

    {{-- Alertes --}}
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md shadow" role="alert">
            <p class="font-bold">Succès</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md shadow" role="alert">
            <p class="font-bold">Oups ! Il y a des erreurs.</p>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tableau des catégories --}}
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Slug</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($newsCategories as $category)
                        <tr class="hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $category->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-mono">{{ $category->slug }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-x-4">
                                    <button title="Modifier" class="edit-btn text-slate-400 hover:text-indigo-600 p-1"
                                            data-action="{{ route('dashboard.news_categories.update', $category) }}"
                                            data-category="{{ $category->toJson() }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" /></svg>
                                    </button>
                                    <form action="{{ route('dashboard.news_categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Supprimer" class="text-slate-400 hover:text-red-600 p-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-slate-500">
                                Aucune catégorie n'a été trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODALE DE CRÉATION/MODIFICATION -->
<div id="categoryModal" class="fixed z-50 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div id="modal-overlay" class="fixed inset-0 bg-slate-800 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">​</span>

        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
            <form id="categoryForm" method="POST" action="">
                @csrf
                <div id="method-field"></div>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-8">
                    <h3 class="text-2xl leading-6 font-bold text-slate-900 mb-6" id="modal-title"></h3>
                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700">Nom de la catégorie</label>
                            <input type="text" name="name" id="name" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                        <div>
                            <label for="slug" class="block text-sm font-medium text-slate-700">Slug</label>
                            <input type="text" name="slug" id="slug" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm bg-slate-50 focus:border-indigo-500 focus:ring-indigo-500" placeholder="sera-genere-automatiquement" required>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 px-4 py-4 sm:px-8 sm:flex sm:flex-row-reverse rounded-b-2xl">
                    <button type="submit" id="submitBtn" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-6 py-2.5 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm transition transform hover:scale-105">
                        Sauvegarder
                    </button>
                    <button type="button" id="closeModalBtn" class="mt-3 w-full inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-6 py-2.5 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm transition">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Modal Logic
    const modal = document.getElementById('categoryModal');
    const openCreateModalBtn = document.getElementById('openCreateModalBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalOverlay = document.getElementById('modal-overlay');
    const editBtns = document.querySelectorAll('.edit-btn');
    
    const form = document.getElementById('categoryForm');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submitBtn');
    const methodField = document.getElementById('method-field');
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    let userModifiedSlug = false;

    // Slug generation
    const generateSlug = (text) => {
        // Génère un slug compatible arabe/latin
        return text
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
    };

    nameInput.addEventListener('input', () => {
        if (!userModifiedSlug) {
            slugInput.value = generateSlug(nameInput.value);
        }
    });
    
    slugInput.addEventListener('input', () => {
        userModifiedSlug = slugInput.value.length > 0;
    });

    // Modal functions
    function openModal() { modal.classList.remove('hidden'); }
    function closeModal() { modal.classList.add('hidden'); }

    closeModalBtn.addEventListener('click', closeModal);
    modalOverlay.addEventListener('click', closeModal);

    // Open for CREATE
    openCreateModalBtn.addEventListener('click', () => {
        form.reset();
        form.action = "{{ route('dashboard.news_categories.store') }}";
        methodField.innerHTML = "";
        modalTitle.innerText = "Ajouter une nouvelle catégorie";
        submitBtn.innerText = "Ajouter";
        userModifiedSlug = false;
        openModal();
    });

    // Open for EDIT
    editBtns.forEach(button => {
        button.addEventListener('click', (event) => {
            const category = JSON.parse(button.dataset.category);
            
            form.reset();
            form.action = button.dataset.action;
            methodField.innerHTML = `@method('PUT')`;
            modalTitle.innerText = "Modifier la catégorie";
            submitBtn.innerText = "Mettre à jour";
            
            nameInput.value = category.name;
            slugInput.value = category.slug;
            userModifiedSlug = true; // Prevent auto-slug on edit
            
            openModal();
        });
    });

    // Re-open modal if validation fails
    @if ($errors->any())
        openModal();
    @endif
});
</script>
</body>
</html>