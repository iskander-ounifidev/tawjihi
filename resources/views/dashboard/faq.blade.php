 {{-- filepath: resources/views/dashboard/faq.blade.php --}}
<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <title>Gestion de la FAQ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Ajoute une transition douce pour l'ouverture/fermeture de l'accordéon */
        .accordion-content {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.3s ease-out;
        }
        .accordion-content.open {
            grid-template-rows: 1fr;
        }
        .accordion-content > div {
            overflow: hidden;
        }
    </style>
</head>
<body class="h-full font-sans bg-gray-50">
    <div class="flex h-screen">
        @include('layouts.partials.aside')
        <main class="flex-1 p-4 sm:p-6 lg:p-8 xl:p-10 overflow-y-auto">
            <div class="max-w-4xl mx-auto">
                {{-- Entête de la page --}}
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10 gap-4">
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Gestion de la FAQ</h1>
                        <p class="mt-1 text-base text-gray-600">Ajoutez, modifiez et supprimez les questions fréquentes.</p>
                    </div>
                    <button id="openCreateModalBtn" type="button" class="open-create-modal-btn inline-flex flex-shrink-0 items-center gap-x-2 rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors">
                        <svg class="-ml-0.5 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        <span>Nouvelle FAQ</span>
                    </button>
                </div>

                {{-- Alertes de statut --}}
                @if (session('success'))
                    <div class="bg-green-100 border border-green-200 text-green-800 px-4 py-3 mb-6 rounded-lg flex items-center gap-3" role="alert">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-200 text-red-800 px-4 py-3 mb-6 rounded-lg" role="alert">
                        <div class="flex items-center gap-3">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" /></svg>
                            <h3 class="font-bold">Une ou plusieurs erreurs sont survenues :</h3>
                        </div>
                        <ul class="list-disc pl-10 mt-2 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Liste des FAQs --}}
                <div class="space-y-3">
                    @forelse ($faqs as $faq)
                        <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5">
                            <button class="faq-toggle w-full flex justify-between items-center p-5 text-left">
                                <div class="flex items-center gap-x-3">
                                    <span class="font-semibold text-gray-800">{{ $faq->question }}</span>
                                    @if($faq->categorie)
                                        <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-600/10">
                                            {{ $faq->categorie->name }}
                                        </span>
                                    @endif
                                </div>
                                <svg class="chevron-icon w-5 h-5 text-gray-500 transition-transform transform" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>
                            {{-- Contenu dépliable --}}
                            <div class="accordion-content">
                                <div>
                                    <div class="px-5 pb-5">
                                        <div class="prose prose-sm max-w-none text-gray-600 border-t border-gray-200 pt-4">
                                            {!! nl2br(e($faq->answer)) !!}
                                        </div>
                                        {{-- Actions déplacées ici --}}
                                        <div class="mt-5 pt-4 border-t border-gray-200 flex justify-end items-center gap-x-3">
                                            <button type="button" class="edit-btn inline-flex items-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    data-action="{{ route('dashboard.faq.update', $faq) }}"
                                                    data-faq="{{ $faq->toJson() }}"
                                                    data-categorie="{{ $faq->categorie_faq_id }}">
                                                <svg class="-ml-0.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" /></svg>
                                                Modifier
                                            </button>
                                            <form action="{{ route('dashboard.faq.destroy', $faq) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette FAQ ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-x-1.5 rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                                                    <svg class="-ml-0.5 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.58.22-2.326.468C2.895 4.88 2.25 5.548 2.25 6.375v2.25c0 .827.645 1.495 1.424 1.718.746.248 1.53.391 2.326.468v.443A2.75 2.75 0 008.75 14h2.5A2.75 2.75 0 0014 11.25v-.443c.795-.077 1.58-.22 2.326-.468C17.105 10.12 17.75 9.452 17.75 8.625v-2.25c0-.827-.645-1.495-1.424-1.718A10.995 10.995 0 0014 4.193v-.443A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.093 2.5.275V5.5h-5V4.275C8.327 4.093 9.16 4 10 4zM8.75 8.75a.75.75 0 000 1.5h2.5a.75.75 0 000-1.5h-2.5z" clip-rule="evenodd" /></svg>
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-16 px-6 bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                            </svg>
                            <h3 class="mt-2 text-base font-semibold text-gray-900">Aucune FAQ pour le moment</h3>
                            <p class="mt-1 text-sm text-gray-500">Soyez le premier à ajouter une question pour aider vos utilisateurs.</p>
                            <div class="mt-6">
                                <button type="button" class="open-create-modal-btn inline-flex items-center gap-x-2 rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                                    <svg class="-ml-0.5 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" /></svg>
                                    <span>Ajouter la première FAQ</span>
                                </button>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Modale de Création/Édition (pas de changements majeurs, déjà très bien) -->
            <div id="faqModal" class="relative z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div id="modal-overlay" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                        <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                            <form id="faqForm" method="POST" action="">
                                @csrf
                                <div id="method-field"></div>
                                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                    <div class="sm:flex sm:items-start">
                                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-indigo-100 sm:mx-0 sm:h-10 sm:w-10">
                                            <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" /></svg>
                                        </div>
                                        <div class="mt-3 w-full text-center sm:ml-4 sm:mt-0 sm:text-left">
                                            <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title"></h3>
                                            <div class="mt-6 space-y-5">
                                                <div>
                                                    <label for="question" class="block text-sm font-medium leading-6 text-gray-900">Question</label>
                                                    <input type="text" name="question" id="question" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" required>
                                                </div>
                                                <div>
                                                    <label for="answer" class="block text-sm font-medium leading-6 text-gray-900">Réponse</label>
                                                    <textarea name="answer" id="answer" rows="5" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" required></textarea>
                                                </div>
                                                <div>
                                                    <label for="categorie_faq_id" class="block text-sm font-medium leading-6 text-gray-900">Catégorie (Optionnel)</label>
                                                    <select name="categorie_faq_id" id="categorie_faq_id" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                        <option value="">Aucune catégorie</option>
                                                        @foreach($categories as $cat)
                                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                    <button type="submit" id="submitBtn" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto transition-colors"></button>
                                    <button type="button" class="close-modal-btn mt-3 inline-flex w-full justify-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Annuler</button>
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
    // --- Accordion Logic ---
    document.querySelectorAll('.faq-toggle').forEach(toggle => {
        toggle.addEventListener('click', () => {
            const content = toggle.nextElementSibling;
            const chevron = toggle.querySelector('.chevron-icon');
            
            content.classList.toggle('open');
            chevron.classList.toggle('rotate-180');
        });
    });

    // --- Modal Logic (unchanged from your original, it's already well-structured) ---
    const modal = document.getElementById('faqModal');
    const modalOverlay = document.getElementById('modal-overlay');
    const openCreateModalBtns = document.querySelectorAll('.open-create-modal-btn');
    const closeModalBtns = document.querySelectorAll('.close-modal-btn');
    const editBtns = document.querySelectorAll('.edit-btn');
    
    const form = document.getElementById('faqForm');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submitBtn');
    const methodField = document.getElementById('method-field');
    const questionInput = document.getElementById('question');
    const answerInput = document.getElementById('answer');
    const categorieSelect = document.getElementById('categorie_faq_id');

    function openModal() { modal.classList.remove('hidden'); }
    function closeModal() { modal.classList.add('hidden'); }

    closeModalBtns.forEach(btn => btn.addEventListener('click', closeModal));
    modalOverlay.addEventListener('click', closeModal);

    // Open for CREATE
    openCreateModalBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            form.reset();
            form.action = "{{ route('dashboard.faq.store') }}";
            methodField.innerHTML = "";
            modalTitle.innerText = "Ajouter une nouvelle FAQ";
            submitBtn.innerText = "Ajouter";
            questionInput.value = '';
            answerInput.value = '';
            categorieSelect.value = "";
            openModal();
        });
    });

    // Open for EDIT
    editBtns.forEach(button => {
        button.addEventListener('click', () => {
            const faq = JSON.parse(button.dataset.faq);
            form.reset();
            form.action = button.dataset.action;
            methodField.innerHTML = `@method('PUT')`;
            modalTitle.innerText = "Modifier la FAQ";
            submitBtn.innerText = "Mettre à jour";
            questionInput.value = faq.question;
            answerInput.value = faq.answer;
            categorieSelect.value = button.dataset.categorie || "";
            openModal();
        });
    });
    
    // Re-open modal on validation errors
    @if ($errors->any())
        // A simple check to see if we were editing (an ID was present in the old data)
        @if (old('id'))
             // This is a simplified logic. For a robust solution, you might pass the full form action URL back
            modalTitle.innerText = "Modifier la FAQ";
            submitBtn.innerText = "Mettre à jour";
            form.action = '{{ old("form_action_url") }}'; // Assumes you pass this back on validation fail
            methodField.innerHTML = `@method('PUT')`;
        @else
            modalTitle.innerText = "Ajouter une nouvelle FAQ";
            submitBtn.innerText = "Ajouter";
            form.action = "{{ route('dashboard.faq.store') }}";
        @endif
        
        // Repopulate fields from old input
        questionInput.value = `{{ old('question') }}`;
        answerInput.value = `{{ old('answer') }}`;
        categorieSelect.value = `{{ old('categorie_faq_id') }}`;
        openModal();
    @endif
});
</script>
</body>
</html>