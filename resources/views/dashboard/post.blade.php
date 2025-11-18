 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Articles</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Trix Editor: CSS and JS (Free, no API key required) -->
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

    <style>
        /* Custom styles to integrate Trix Editor with Tailwind CSS */
        trix-toolbar .trix-button-row {
            flex-wrap: wrap;
        }
        trix-toolbar .trix-button-group {
            border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: -1px;
        }
        trix-editor {
            border: 1px solid #d1d5db;
            border-radius: 0.5rem; /* rounded-lg */
            min-height: 25rem; /* 400px, similar to previous editor height */
            padding: 0.75rem;
            background-color: white;
        }
        trix-editor:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 1px #4f46e5;
        }
        /* Hide the file attachment button as we have a dedicated "Image de l'article" input */
        .trix-button-group--file-tools {
            display: none;
        }
    </style>
</head>
<body class="bg-slate-100 font-sans">
    
   <div class="flex h-screen">
        
        <!-- Left Sidebar -->
        @include('layouts.partials.aside')

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-10 overflow-y-auto">
            <!-- Page Title/Header -->
        

            <!-- Page Content -->
            <div class="content"></div>
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- En-tête de la page --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Gestion des Articles</h1>
            <p class="mt-1 text-slate-500">Créez, modifiez et gérez tous vos articles ici.</p>
        </div>
        <button id="openCreateModalBtn" class="mt-4 sm:mt-0 flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300 transform hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
            <span>Créer un article</span>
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

    {{-- Tableau des articles --}}
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="w-20 px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Image</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Catégories</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4">
                                @if($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="h-12 w-12 rounded-md object-cover">
                                @else
                                    <div class="h-12 w-12 rounded-md bg-slate-200 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-slate-900">{{ $post->title }}</div>
                                <div class="text-xs text-slate-500">par {{ $post->author->name ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                @foreach($post->categories as $category)
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">{{ $category->name }}</span>
                                @endforeach
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-x-4">
                                    <button title="Partager" class="text-slate-400 hover:text-green-600 transition-colors share-btn" data-title="{{ $post->title }}" data-url="{{ route('posts.show', $post) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z" /></svg>
                                    </button>
                                    <button title="Modifier" class="text-slate-400 hover:text-indigo-600 transition-colors edit-btn" data-id="{{ $post->id }}" data-action="{{ route('posts.update', $post) }}" data-post="{{ $post->toJson() }}" data-categories="{{ $post->categories->pluck('id')->toJson() }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" /></svg>
                                    </button>
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Supprimer" class="text-slate-400 hover:text-red-600 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">Aucun article n'a été trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODALE DE CRÉATION/MODIFICATION -->
<div id="postModal" class="fixed z-50 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div id="modal-overlay" class="fixed inset-0 bg-slate-800 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">​</span>

        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-5xl sm:w-full">
            <form id="postForm" method="POST" action="" enctype="multipart/form-data">
                @csrf
                <div id="method-field"></div>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-8">
                    <h3 class="text-2xl leading-6 font-bold text-slate-900 mb-6" id="modal-title"></h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Colonne de gauche (principale) -->
                        <div class="lg:col-span-2 space-y-6">
                            <div>
                                <label for="title" class="block text-sm font-medium text-slate-700">Titre</label>
                                <input type="text" name="title" id="title" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                            <div>
                                <label for="slug" class="block text-sm font-medium text-slate-700">Slug</label>
                                <input type="text" name="slug" id="slug" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm bg-slate-50 focus:border-indigo-500 focus:ring-indigo-500" placeholder="sera-genere-automatiquement">
                            </div>
                            <div>
                                <label for="trix-editor-content" class="block text-sm font-medium text-slate-700">Contenu</label>
                                <!-- Trix editor structure -->
                                <input id="content" type="hidden" name="content">
                                <div class="mt-1">
                                    <trix-editor id="trix-editor-content" input="content"></trix-editor>
                                </div>
                            </div>
                        </div>

                        <!-- Colonne de droite (métadonnées) -->
                        <div class="lg:col-span-1 space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Image de l'article</label>
                                <div id="image-preview-container" class="mt-2">
                                    <img id="image-preview" src="" alt="Aperçu de l'image" class="w-full h-48 object-cover rounded-lg bg-slate-100 hidden">
                                </div>
                                <label for="image" class="mt-2 cursor-pointer flex justify-center w-full px-4 py-6 border-2 border-slate-300 border-dashed rounded-lg text-sm text-slate-500 hover:bg-slate-50 hover:border-indigo-400 transition">
                                    <div class="text-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                                        <span class="mt-2 block font-medium">Cliquez pour choisir une image</span>
                                        <span class="mt-1 block text-xs">PNG, JPG, GIF jusqu'à 2Mo</span>
                                    </div>
                                    <input type="file" name="image" id="image" class="hidden" accept="image/*">
                                </label>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Catégories</label>
                                <div id="categories-container" class="mt-2 space-y-2 max-h-48 overflow-y-auto pr-2">
                                    @forelse ($categories as $category)
                                        <label for="cat-{{$category->id}}" class="flex items-center p-3 rounded-lg hover:bg-slate-50 cursor-pointer transition">
                                            <input id="cat-{{$category->id}}" name="categories[]" type="checkbox" value="{{ $category->id }}" class="h-4 w-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                                            <span class="ml-3 text-sm text-slate-800">{{ $category->name }}</span>
                                        </label>
                                    @empty
                                        <div class="text-slate-500 text-sm">Aucune catégorie disponible.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="author_id" id="author_id" value="{{ auth()->id() }}">
                    <input type="hidden" name="published_at" id="published_at" value="">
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
</main>
</div>
{{-- SCRIPT JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // Get Trix editor element
    const trixEditor = document.querySelector('trix-editor');

    const modal = document.getElementById('postModal');
    const openCreateModalBtn = document.getElementById('openCreateModalBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalOverlay = document.getElementById('modal-overlay');
    const editBtns = document.querySelectorAll('.edit-btn');
    const shareBtns = document.querySelectorAll('.share-btn');
    
    const form = document.getElementById('postForm');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submitBtn');
    const methodField = document.getElementById('method-field');
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    
    // Éléments et variable pour la génération du slug
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    let userModifiedSlug = false;

    // Fonction pour générer le slug
    const generateSlug = (text) => {
        return text.toString().toLowerCase()
            .normalize('NFD')                   // Retirer les accents
            .replace(/[\u0300-\u036f]/g, '')
            .trim()                             // Retirer les espaces au début/fin
            .replace(/\s+/g, '-')               // Remplacer les espaces par -
            .replace(/[^\w-]+/g, '')            // Retirer les caractères invalides
            .replace(/--+/g, '-');              // Remplacer plusieurs - par un seul
    };

    // Écouteur pour la saisie du titre
    titleInput.addEventListener('input', () => {
        if (!userModifiedSlug) {
            slugInput.value = generateSlug(titleInput.value);
        }
    });
    
    // Écouteur pour la modification manuelle du slug
    slugInput.addEventListener('input', () => {
        userModifiedSlug = true;
    });

    function openModal() { modal.classList.remove('hidden'); }

    function resetImagePreview() {
        imageInput.value = '';
        imagePreview.src = '';
        imagePreview.classList.add('hidden');
    }

    function closeModal() {
        modal.classList.add('hidden');
        form.reset();
        resetImagePreview();
        // Clear Trix editor content
        if (trixEditor) {
            trixEditor.editor.loadHTML('');
        }
    }

    closeModalBtn.addEventListener('click', closeModal);
    modalOverlay.addEventListener('click', closeModal);

    imageInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    // --- GESTION DE LA CRÉATION ---
    openCreateModalBtn.addEventListener('click', () => {
        form.reset();
        form.action = "{{ route('posts.store') }}";
        methodField.innerHTML = "";
        modalTitle.innerText = "Créer un nouvel article";
        submitBtn.innerHTML = "Créer l'article";
        
        // Réinitialiser le flag du slug
        userModifiedSlug = false; 

        resetImagePreview();
        // Clear Trix editor content
        if (trixEditor) {
            trixEditor.editor.loadHTML('');
        }
        
        document.querySelectorAll('#categories-container input[type="checkbox"]').forEach(cb => cb.checked = false);
        document.getElementById('author_id').value = "{{ auth()->id() }}";
        openModal();
    });

    // --- GESTION DE L'ÉDITION ---
    editBtns.forEach(button => {
        button.addEventListener('click', () => {
            const post = JSON.parse(button.dataset.post);
            const postCategories = JSON.parse(button.dataset.categories);

            form.reset();
            form.action = button.dataset.action;
            methodField.innerHTML = `<input type="hidden" name="_method" value="PUT">`;
            modalTitle.innerText = `Modifier l'article`;
            submitBtn.innerHTML = "Mettre à jour";

            // Mettre le flag à true pour ne pas écraser un slug existant
            userModifiedSlug = true;
            
            // Pré-remplir le formulaire
            document.getElementById('title').value = post.title;
            document.getElementById('slug').value = post.slug;
            document.getElementById('author_id').value = post.author_id ?? "{{ auth()->id() }}";
            
            // Set Trix editor content
            if (trixEditor) {
                trixEditor.editor.loadHTML(post.content || '');
            }
            
            resetImagePreview();
            if (post.image) {
                imagePreview.src = `{{ asset('storage') }}/${post.image}`;
                imagePreview.classList.remove('hidden');
            }
            
            document.querySelectorAll('#categories-container input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = postCategories.includes(parseInt(checkbox.value));
            });
            
            openModal();
        });
    });

    // --- GESTION DU PARTAGE ---
    shareBtns.forEach(button => {
        button.addEventListener('click', async (event) => {
            event.preventDefault();
            const shareData = {
                title: button.dataset.title,
                text: `Jetez un œil à cet article : ${button.dataset.title}`,
                url: button.dataset.url,
            };
            try {
                if (navigator.canShare && navigator.canShare(shareData)) {
                    await navigator.share(shareData);
                } else {
                    throw new Error("API de partage non supportée");
                }
            } catch (error) {
                navigator.clipboard.writeText(shareData.url).then(() => {
                    alert('Lien copié dans le presse-papiers !');
                }).catch(err => {
                    alert('Échec de la copie du lien.');
                });
            }
        });
    });
    
    @if ($errors->any())
        const oldMethod = "{{ old('_method') }}";
        if (oldMethod === 'PUT') {
            if(editBtns.length > 0) {
                 const fakeEvent = new MouseEvent('click', { bubbles: true, cancelable: true, view: window });
                 editBtns[0].dispatchEvent(fakeEvent);
            }
        } else {
             openCreateModalBtn.click();
        }
    @endif
});
</script>
</body>
</html>