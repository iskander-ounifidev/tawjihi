<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Catégories</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        plugins: [
          require('@tailwindcss/forms'),
        ]
      }
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        
        <!-- Sidebar (assurez-vous que ce fichier existe) -->
        @include('layouts.partials.aside')

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-10 overflow-y-auto">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {{-- Entête --}}
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-bold text-gray-800">Gestion des Catégories</h1>
                    <button id="createCategoryBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">
                        Ajouter une Catégorie
                    </button>
                </div>

                {{-- Affichage des messages de succès --}}
                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif
                
                {{-- Tableau des catégories --}}
                <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="categories-tbody">
                                @forelse ($categories as $category)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $category->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">{{ $category->slug }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <button class="text-yellow-600 hover:text-yellow-900 edit-btn"
                                                    data-id="{{ $category->id }}"
                                                    data-name="{{ $category->name }}"
                                                    data-slug="{{ $category->slug }}">
                                                Modifier
                                            </button>
                                            <form action="{{ route('dashboard.categories.destroy', $category) }}" method="POST" class="inline-block" onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">Aucune catégorie trouvée.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modale Créer/Modifier Catégorie -->
    <div id="categoryModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-2xl p-6 w-full max-w-lg mx-4">
            <form id="categoryForm" method="POST" action="" data-update-action-template="{{ route('dashboard.categories.update', ['category' => 'ID_PLACEHOLDER']) }}">
                @csrf
                <div id="method-container"></div>
                
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 id="modalLabel" class="text-xl font-semibold text-gray-800"></h3>
                    <button type="button" id="closeModalBtn" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
                </div>

                <div id="modal-errors" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Erreurs de validation :</strong>
                    <ul class="mt-2 list-disc list-inside"></ul>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nom de la catégorie</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                    </div>
                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('slug') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Le slug est généré automatiquement lors de la création.</p>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end space-x-4">
                    <button type="button" id="cancelBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">Annuler</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('categoryModal');
    const form = document.getElementById('categoryForm');
    const modalLabel = document.getElementById('modalLabel');
    const methodContainer = document.getElementById('method-container');
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    const updateActionTemplate = form.dataset.updateActionTemplate;

    const openModal = () => modal.classList.replace('hidden', 'flex');
    const closeModal = () => {
        modal.classList.replace('flex', 'hidden');
        document.getElementById('modal-errors').classList.add('hidden');
    };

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
        if (!slugInput.readOnly) {
           slugInput.value = generateSlug(nameInput.value);
        }
    });

    const setupCreateForm = () => {
        form.reset();
        form.action = "{{ route('dashboard.categories.store') }}";
        methodContainer.innerHTML = '';
        modalLabel.textContent = 'Ajouter une Catégorie';
        slugInput.readOnly = false;
        slugInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
        openModal();
    };
    
    const setupEditForm = (id, name, slug) => {
        form.reset();
        form.action = updateActionTemplate.replace('ID_PLACEHOLDER', id);
        methodContainer.innerHTML = `<input type="hidden" name="_method" value="PUT">`;
        modalLabel.textContent = 'Modifier la Catégorie';
        nameInput.value = name;
        slugInput.value = slug;
        slugInput.readOnly = true; 
        slugInput.classList.add('bg-gray-100', 'cursor-not-allowed');
        openModal();
    }

    // --- GESTIONNAIRES D'ÉVÉNEMENTS ---

    document.getElementById('createCategoryBtn').addEventListener('click', setupCreateForm);

    document.getElementById('categories-tbody').addEventListener('click', function(e) {
        const editButton = e.target.closest('.edit-btn');
        if (editButton) {
            setupEditForm(editButton.dataset.id, editButton.dataset.name, editButton.dataset.slug);
        }
    });

    document.getElementById('closeModalBtn').addEventListener('click', closeModal);
    document.getElementById('cancelBtn').addEventListener('click', closeModal);
    
    // --- GESTION DES ERREURS DE VALIDATION AU RECHARGEMENT DE LA PAGE ---
    @if($errors->any())
        const errorContainer = document.getElementById('modal-errors');
        const errorList = errorContainer.querySelector('ul');
        errorList.innerHTML = '';
        @foreach ($errors->all() as $error)
            errorList.innerHTML += `<li>{{ $error }}</li>`;
        @endforeach
        errorContainer.classList.remove('hidden');

        @if(old('_method') === 'PUT')
            // Erreur sur une MISE À JOUR : on reconstruit l'état de la modale d'édition.
            // La récupération de l'ID depuis l'URL de la requête précédente est une astuce qui fonctionne ici.
            const failedId = "{{ last(request()->segments()) ?: '' }}"; 
            setupEditForm(failedId, "{{ old('name') }}", "{{ old('slug') }}");
        @else
            // CORRECTION CLÉ : Erreur sur une CRÉATION.
            // On n'appelle PAS setupCreateForm() car il effacerait les données `old()`.
            // On configure manuellement la modale en mode création.
            form.action = "{{ route('categories.store') }}";
            methodContainer.innerHTML = '';
            modalLabel.textContent = 'Ajouter une Catégorie';
            slugInput.readOnly = false; // Permet la modification
            slugInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
            // Les champs input conservent les valeurs `old()` rendues par Blade, elles ne sont pas effacées.
            openModal(); // On affiche simplement la modale dans son état actuel.
        @endif
    @endif
});
</script>

</body>
</html>