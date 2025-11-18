<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Actualités</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
<!-- Remplace TinyMCE par CKEditor -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
    <style>
        .tox-tinymce-aux { display: none !important; }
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
            <div class="content">   
                
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- En-tête de la page --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Gestion des Actualités</h1>
            <p class="mt-1 text-slate-500">Créez, modifiez et gérez toutes vos actualités ici.</p>
        </div>
        <button id="openCreateModalBtn" class="mt-4 sm:mt-0 flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300 transform hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
            <span>Ajouter une actualité</span>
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

    {{-- Tableau des actualités --}}
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="w-20 px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Image</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Catégorie</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($news as $news_item)
                        <tr class="hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4">
                                @if($news_item->image)
                                    <img src="{{ asset('storage/' . $news_item->image) }}" alt="{{ $news_item->title }}" class="h-12 w-12 rounded-md object-cover">
                                @else
                                    <div class="h-12 w-12 rounded-md bg-slate-200 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-slate-900">{{ $news_item->title }}</div>
                                <div class="text-xs text-slate-500">par {{ $news_item->author->name ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-slate-100 text-slate-800">{{ $news_item->category->name ?? 'Non classé' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($news_item->published_at && \Carbon\Carbon::parse($news_item->published_at)->isPast())
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Publié</span>
                                @else
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Brouillon</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-x-4">
                                    <button title="Modifier" class="edit-btn text-slate-400 hover:text-indigo-600 p-1"
                                            data-action="{{ route('dashboard.news.update', $news_item) }}"
                                            data-news="{{ $news_item->toJson() }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" /></svg>
                                    </button>
                                    <form action="{{ route('dashboard.news.destroy', $news_item) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr ?');">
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
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">Aucune actualité trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODALE DE CRÉATION/MODIFICATION -->
<div id="newsModal" class="fixed z-50 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div id="modal-overlay" class="fixed inset-0 bg-slate-800 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">​</span>

        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-5xl sm:w-full">
            <form id="newsForm" method="POST" action="" enctype="multipart/form-data">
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
                                <input type="text" name="slug" id="slug" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm bg-slate-50 focus:border-indigo-500 focus:ring-indigo-500" placeholder="sera-genere-automatiquement" required>
                            </div>
                            <div>
                                <label for="content" class="block text-sm font-medium text-slate-700">Contenu</label>
                                <div class="mt-1"><textarea name="content" id="content"></textarea></div>
                            </div>
                        </div>

                        <!-- Colonne de droite (métadonnées) -->
                        <div class="lg:col-span-1 space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Image de l'actualité</label>
                                <div id="image-preview-container" class="mt-2">
                                    <img id="image-preview" src="" alt="Aperçu de l'image" class="w-full h-48 object-cover rounded-lg bg-slate-100 hidden">
                                </div>
                                <label for="image" class="mt-2 cursor-pointer flex justify-center w-full px-4 py-6 border-2 border-slate-300 border-dashed rounded-lg text-sm text-slate-500 hover:bg-slate-50 hover:border-indigo-400 transition">
                                    <div class="text-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                                        <span class="mt-2 block font-medium">Cliquez pour choisir une image</span>
                                    </div>
                                    <input type="file" name="image" id="image" class="hidden" accept="image/*">
                                </label>
                            </div>
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-slate-700">Catégorie</label>
                                <select id="category_id" name="category_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-slate-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                    <option value="">Aucune catégorie</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="author_id" class="block text-sm font-medium text-slate-700">Auteur</label>
                                <select id="author_id" name="author_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-slate-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                    <option value="">Choisir un auteur</option>
                                    @foreach($authors as $author)
                                        <option value="{{ $author->id }}">{{ $author->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                             <div>
                                <label for="published_at" class="block text-sm font-medium text-slate-700">Date de publication</label>
                                <input type="datetime-local" name="published_at" id="published_at" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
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
</main>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Détruire l'éditeur s'il existe déjà (évite le bug de readonly ou d'éditeur non éditable)
    if (tinymce.editors && tinymce.editors.length) {
        tinymce.editors.forEach(e => e.remove());
    }
    tinymce.init({
        selector: '#content',
        plugins: 'link lists image code help wordcount table media',
        toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link image media table | alignleft aligncenter alignright | code | help',
        menubar: false,
        height: 350,
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }',
        setup: function (editor) {
            editor.on('init', function () {
                editor.setMode('design');
            });
        }
    });

    // --- Variables ---
    const modal = document.getElementById('newsModal');
    const openCreateModalBtn = document.getElementById('openCreateModalBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalOverlay = document.getElementById('modal-overlay');
    const editBtns = document.querySelectorAll('.edit-btn');
    
    const form = document.getElementById('newsForm');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submitBtn');
    const methodField = document.getElementById('method-field');
    
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    let userModifiedSlug = false;

    // --- Slug Generation ---
    const generateSlug = (text) => {
        // Génère un slug compatible arabe/latin
        return text
            .toLowerCase()
            .trim()
            .replace(/\s+/g, '-') // espaces en tirets
            .replace(/[\u0600-\u06FF\w\-]+/gu, function(match) {
                // conserve lettres arabes, lettres latines, chiffres, tirets/underscores
                return match;
            })
            .replace(/[^-\w\u0600-\u06FF]+/gu, '') // retire tout sauf arabe, latin, chiffres, tirets
            .replace(/\-\-+/g, '-') // plusieurs tirets en un seul
            .replace(/^-+/, '') // trim début
            .replace(/-+$/, ''); // trim fin
    };
    titleInput.addEventListener('input', () => {
        if (!userModifiedSlug) { slugInput.value = generateSlug(titleInput.value); }
    });
    slugInput.addEventListener('input', () => { userModifiedSlug = slugInput.value.length > 0; });

    // --- Modal Control ---
    function openModal() {
        modal.classList.remove('hidden');
        // Détruire et recréer l'éditeur pour garantir l'édition
        if (tinymce.get('content')) {
            tinymce.get('content').remove();
        }
        tinymce.init({
            selector: '#content',
            plugins: 'link lists image code help wordcount table media',
            toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link image media table | alignleft aligncenter alignright | code | help',
            menubar: false,
            height: 350,
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }',
            setup: function (editor) {
                editor.on('init', function () {
                    editor.setMode('design');
                });
            }
        });
    }
    function closeModal() {
        modal.classList.add('hidden');
        form.reset();
        imageInput.value = '';
        imagePreview.src = '';
        imagePreview.classList.add('hidden');
        tinymce.get('content').setContent('');
    }
    closeModalBtn.addEventListener('click', closeModal);
    modalOverlay.addEventListener('click', closeModal);

    // --- Image Preview ---
    imageInput.addEventListener('change', function(event) {
        if (event.target.files && event.target.files[0]) {
            imagePreview.src = URL.createObjectURL(event.target.files[0]);
            imagePreview.classList.remove('hidden');
        }
    });

    // --- CRUD Logic ---
    // CREATE
    openCreateModalBtn.addEventListener('click', () => {
        form.reset();
        form.action = "{{ route('dashboard.news.store') }}";
        methodField.innerHTML = "";
        modalTitle.innerText = "Ajouter une nouvelle actualité";
        submitBtn.innerText = "Ajouter";
        userModifiedSlug = false;
        tinymce.get('content').setContent('');
        imagePreview.classList.add('hidden');
        document.getElementById('author_id').value = "{{ auth()->id() }}"; // Pre-select current user
        openModal();
    });

    // EDIT
    editBtns.forEach(button => {
        button.addEventListener('click', () => {
            const news = JSON.parse(button.dataset.news);
            
            form.reset();
            form.action = button.dataset.action;
            methodField.innerHTML = `@method('PUT')`;
            modalTitle.innerText = "Modifier l'actualité";
            submitBtn.innerText = "Mettre à jour";
            userModifiedSlug = true;

            // Populate fields
            document.getElementById('title').value = news.title;
            document.getElementById('slug').value = news.slug;
            tinymce.get('content').setContent(news.content || '');
            document.getElementById('category_id').value = news.category_id || '';
            document.getElementById('author_id').value = news.author_id || '';
            // Format date for datetime-local input
            if(news.published_at) {
                const date = new Date(news.published_at);
                // Adjust for timezone offset
                date.setMinutes(date.getMinutes() - date.getTimezoneOffset());
                document.getElementById('published_at').value = date.toISOString().slice(0,16);
            }
            
            imagePreview.classList.add('hidden');
            if (news.image) {
                imagePreview.src = `{{ asset('storage') }}/${news.image}`;
                imagePreview.classList.remove('hidden');
            }
            
            openModal();
        });
    });

    // Re-open modal if validation fails
    @if ($errors->any())
        openModal();
    @endif
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    let editorInstance;

    // Initialiser CKEditor
    ClassicEditor
        .create(document.querySelector('#content'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'underline', 'link', 'bulletedList', 'numberedList', '|',
                'insertTable', 'undo', 'redo'
            ]
        })
        .then(editor => {
            editorInstance = editor;
        })
        .catch(error => {
            console.error(error);
        });

    // --- Variables ---
    const modal = document.getElementById('newsModal');
    const openCreateModalBtn = document.getElementById('openCreateModalBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalOverlay = document.getElementById('modal-overlay');
    const editBtns = document.querySelectorAll('.edit-btn');

    const form = document.getElementById('newsForm');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submitBtn');
    const methodField = document.getElementById('method-field');

    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    let userModifiedSlug = false;

    // Slug auto
    const generateSlug = (text) => text.toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim().replace(/\s+/g, '-').replace(/[^\w-]+/g, '').replace(/--+/g, '-');
    titleInput.addEventListener('input', () => {
        if (!userModifiedSlug) {
            slugInput.value = generateSlug(titleInput.value);
        }
    });
    slugInput.addEventListener('input', () => {
        userModifiedSlug = slugInput.value.length > 0;
    });

    // Image preview
    imageInput.addEventListener('change', function(event) {
        if (event.target.files && event.target.files[0]) {
            imagePreview.src = URL.createObjectURL(event.target.files[0]);
            imagePreview.classList.remove('hidden');
        }
    });

    // Ouvrir modal
    function openModal() {
        modal.classList.remove('hidden');
    }

    // Fermer modal
    function closeModal() {
        modal.classList.add('hidden');
        form.reset();
        imageInput.value = '';
        imagePreview.src = '';
        imagePreview.classList.add('hidden');
        if (editorInstance) editorInstance.setData('');
    }
    closeModalBtn.addEventListener('click', closeModal);
    modalOverlay.addEventListener('click', closeModal);

    // CREATE
    openCreateModalBtn.addEventListener('click', () => {
        form.reset();
        form.action = "{{ route('dashboard.news.store') }}";
        methodField.innerHTML = "";
        modalTitle.innerText = "Ajouter une nouvelle actualité";
        submitBtn.innerText = "Ajouter";
        userModifiedSlug = false;
        if (editorInstance) editorInstance.setData('');
        imagePreview.classList.add('hidden');
        document.getElementById('author_id').value = "{{ auth()->id() }}";
        openModal();
    });

    // EDIT
    editBtns.forEach(button => {
        button.addEventListener('click', () => {
            const news = JSON.parse(button.dataset.news);
            form.reset();
            form.action = button.dataset.action;
            methodField.innerHTML = `@method('PUT')`;
            modalTitle.innerText = "Modifier l'actualité";
            submitBtn.innerText = "Mettre à jour";
            userModifiedSlug = true;

            titleInput.value = news.title;
            slugInput.value = news.slug;
            if (editorInstance) editorInstance.setData(news.content || '');
            document.getElementById('category_id').value = news.category_id || '';
            document.getElementById('author_id').value = news.author_id || '';
            if(news.published_at) {
                const date = new Date(news.published_at);
                date.setMinutes(date.getMinutes() - date.getTimezoneOffset());
                document.getElementById('published_at').value = date.toISOString().slice(0,16);
            }

            imagePreview.classList.add('hidden');
            if (news.image) {
                imagePreview.src = `{{ asset('storage') }}/${news.image}`;
                imagePreview.classList.remove('hidden');
            }

            openModal();
        });
    });

    // Soumettre le contenu de l'éditeur dans le textarea avant submit
    form.addEventListener('submit', function () {
        if (editorInstance) {
            document.querySelector('#content').value = editorInstance.getData();
        }
    });

    // Réouvrir si erreurs de validation
    @if ($errors->any())
        openModal();
    @endif
});
</script>

</body>
</html>