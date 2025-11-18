<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Sliders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- On ajoute le plugin @tailwindcss/forms pour améliorer les styles de formulaires --}}
    <script>
      tailwind.config = {
        plugins: [
          require('@tailwindcss/forms'),
        ]
      }
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* Animation pour l'ouverture/fermeture de la modale */
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; } }
        .modal-open { display: flex; animation: fadeIn 0.3s ease-out forwards; }
        .modal-closing { animation: fadeOut 0.2s ease-in forwards; }
    </style>
</head>
<body class="bg-gray-100">
       <div class="flex h-screen">
        
        <!-- Left Sidebar -->
        @include('layouts.partials.aside')

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-10 overflow-y-auto">
            <!-- Page Title/Header -->
        

            <!-- Page Content -->
            <div class="content"></div>
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Entête de la page --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Sliders</h1>
        <button id="createSliderBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">
            Ajouter un Slider
        </button>
    </div>

    {{-- Affichage des messages de succès et d'erreurs --}}
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p class="font-bold">Erreurs de validation :</p>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tableau des sliders --}}
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    {{-- Boucle pour afficher les sliders de la base de données --}}
                    @forelse ($sliders as $slider)
                        <tr class="odd:bg-white even:bg-gray-50 hover:bg-gray-100">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <img src="{{ $slider->image }}" alt="{{ $slider->title }}" class="h-12 w-20 object-cover rounded">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $slider->title }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($slider->active)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Actif</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Inactif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button type="button" class="text-yellow-600 hover:text-yellow-900 edit-btn"
                                        data-id="{{ $slider->id }}"
                                        data-title="{{ $slider->title }}"
                                        data-description="{{ $slider->description }}"
                                        data-image="{{ $slider->image }}"
                                        data-link="{{ $slider->link }}"
                                        data-active="{{ $slider->active ? '1' : '0' }}">
                                    Modifier
                                </button>
                                {{-- Formulaire pour la suppression --}}
                                <form action="{{ route('dashboard.slide.destroy', $slider->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce slider ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                Aucun slider trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Modale Créer/Modifier -->
<div id="sliderModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-2xl p-6 w-full max-w-lg mx-4">
        <form id="sliderForm" method="POST" action="">
            @csrf
            <div id="method-container"></div>
            <div class="flex justify-between items-center border-b pb-3 mb-4">
                <h3 id="sliderModalLabel" class="text-xl font-semibold text-gray-800">Ajouter un Slider</h3>
                <button type="button" id="closeModalBtn" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">×</button>
            </div>
            <div class="space-y-4">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Titre</label>
                    <input type="text" id="title" name="title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700">URL de l'image</label>
                    <input type="text" id="image" name="image" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="https://.../image.jpg">
                </div>
                <div>
                    <label for="link" class="block text-sm font-medium text-gray-700">Lien (optionnel)</label>
                    <input type="text" id="link" name="link" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="flex items-center">
                    <input id="active" name="active" type="checkbox" value="1" class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <label for="active" class="ml-2 block text-sm text-gray-900">Activer le slider</label>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-4">
                <button type="button" id="cancelBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg transition duration-300">
                    Annuler
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

</main>
</div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const sliderModal = document.getElementById('sliderModal');
    const modalContent = sliderModal.querySelector('div');
    const modalTitle = document.getElementById('sliderModalLabel');
    const sliderForm = document.getElementById('sliderForm');
    const methodContainer = document.getElementById('method-container');
    const createBtn = document.getElementById('createSliderBtn');
    const closeBtn = document.getElementById('closeModalBtn');
    const cancelBtn = document.getElementById('cancelBtn');

    // Fonction pour ouvrir la modale
    function openModal() {
        sliderModal.classList.remove('hidden');
        sliderModal.classList.add('modal-open');
        document.body.classList.add('overflow-hidden');
    }

    // Fonction pour fermer la modale
    function closeModal() {
        sliderModal.classList.add('modal-closing');
        document.body.classList.remove('overflow-hidden');
        setTimeout(() => {
            sliderModal.classList.remove('modal-open', 'modal-closing');
            sliderModal.classList.add('hidden');
        }, 200);
    }

    // Gestionnaires d'événements
    closeBtn.onclick = closeModal;
    cancelBtn.onclick = closeModal;
    sliderModal.onclick = function(e) {
        if (e.target === sliderModal) closeModal();
    };

    // Ouvrir la modale pour CRÉER un slider
    createBtn.onclick = function () {
        sliderForm.reset();
        sliderForm.action = "{{ route('dashboard.sliders.store') }}";
        methodContainer.innerHTML = '';
        modalTitle.textContent = "Ajouter un Slider";
        document.getElementById('active').checked = true;
        openModal();
    };

    // Ouvrir la modale pour MODIFIER un slider
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.onclick = function () {
            sliderForm.reset();
            const sliderId = this.dataset.id;
            sliderForm.action = "{{ url('sliders') }}/" + sliderId;
            methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            modalTitle.textContent = "Modifier le Slider";
            document.getElementById('title').value = this.dataset.title;
            document.getElementById('description').value = this.dataset.description;
            document.getElementById('image').value = this.dataset.image;
            document.getElementById('link').value = this.dataset.link;
            document.getElementById('active').checked = this.dataset.active === "1";
            openModal();
        };
    });

    // Empêcher la propagation des clics à l'intérieur de la modale
    modalContent.onclick = function(e) {
        e.stopPropagation();
    };
});
</script>
</body>
</html>