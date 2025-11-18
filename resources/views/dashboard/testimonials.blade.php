{{-- filepath: c:\Users\hp\Desktop\tawjihi\tawjihi-tn\resources\views\dashboard\testimonials.blade.php --}}
<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Témoignages</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                // You can add custom theme configurations here if needed
            },
        },
        plugins: [
            require('@tailwindcss/forms'),
        ],
    }
    </script>
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-full font-sans">

<div class="flex h-screen bg-gray-50">

    <!-- Left Sidebar -->
    @include('layouts.partials.aside') {{-- Assuming you have this partial for the sidebar --}}

    <!-- Main Content -->
    <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto">
        <div class="container mx-auto">
            
            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Témoignages d'Étudiants</h1>
                    <p class="mt-1 text-sm text-gray-600">Gérez les témoignages publiés sur le site.</p>
                </div>
                <button id="openCreateModalBtn" type="button" class="flex-shrink-0 flex items-center gap-x-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md shadow-sm transition-colors duration-200">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                    </svg>
                    <span>Ajouter un témoignage</span>
                </button>
            </div>

            {{-- Alerts --}}
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-md" role="alert">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                        </div>
                        <div class="ml-3"><p class="text-sm font-medium text-green-800">{{ session('success') }}</p></div>
                    </div>
                </div>
            @endif

            {{-- Testimonials Table --}}
            <div class="overflow-x-auto bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Étudiant</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Titre</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Filière</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Statut</th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($testimonials as $testimonial)
                        <tr>
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                <div class="flex items-center">
                                    <div class="h-11 w-11 flex-shrink-0">
                                        <img class="h-11 w-11 rounded-full object-cover" src="{{ $testimonial->student_photo ? asset('storage/' . $testimonial->student_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($testimonial->student_name) . '&color=7F9CF5&background=EBF4FF' }}" alt="Photo de {{ $testimonial->student_name }}">
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900">{{ $testimonial->student_name }}</div>
                                        <div class="mt-1 text-gray-500">{{ $testimonial->level }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $testimonial->title }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $testimonial->orientation_field }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                @if($testimonial->published)
                                    <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Publié</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">Non Publié</span>
                                @endif
                            </td>
                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                <div class="flex items-center justify-end gap-x-2">
                                    <button type="button" class="edit-btn text-indigo-600 hover:text-indigo-900 p-1"
                                            data-testimonial='{{ $testimonial->toJson() }}'
                                            data-action="{{ route('dashboard.testimonials.update', $testimonial) }}">
                                        Modifier
                                    </button>
                                    <form action="{{ route('dashboard.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce témoignage ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 p-1">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 px-6">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                                <h3 class="mt-2 text-base font-semibold text-gray-900">Aucun témoignage</h3>
                                <p class="mt-1 text-sm text-gray-500">Commencez par ajouter un nouveau témoignage.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Add/Edit Modal -->
<div id="testimonialModal" class="relative z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div id="modal-overlay" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <form id="testimonialForm" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    <div id="method-field"></div>
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-6" id="modal-title"></h3>
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6">
                                <div class="sm:col-span-6">
                                    <label for="student_name" class="block text-sm font-medium leading-6 text-gray-900">Nom de l'étudiant</label>
                                    <input type="text" name="student_name" id="student_name" class="mt-1 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600" required>
                                </div>
                                <div class="sm:col-span-3">
                                    <label for="orientation_field" class="block text-sm font-medium leading-6 text-gray-900">Filière</label>
                                    <input type="text" name="orientation_field" id="orientation_field" class="mt-1 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600">
                                </div>
                                <div class="sm:col-span-3">
                                    <label for="level" class="block text-sm font-medium leading-6 text-gray-900">Niveau (ex: Bac+3)</label>
                                    <input type="text" name="level" id="level" class="mt-1 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600">
                                </div>
                                <div class="sm:col-span-6">
                                    <label for="title" class="block text-sm font-medium leading-6 text-gray-900">Titre</label>
                                    <input type="text" name="title" id="title" class="mt-1 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600">
                                </div>
                                <div class="sm:col-span-6">
                                    <label for="content" class="block text-sm font-medium leading-6 text-gray-900">Contenu du témoignage</label>
                                    <textarea name="content" id="content" rows="4" class="mt-1 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600" required></textarea>
                                    <button type="button" id="insertSolutionBtn" class="mt-2 px-3 py-1 bg-gray-200 rounded text-sm text-gray-700 hover:bg-gray-300">Insérer &lt;b&gt;solution&lt;/b&gt;</button>
                                </div>
                                <div class="sm:col-span-6">
                                    <label for="student_photo" class="block text-sm font-medium leading-6 text-gray-900">Photo</label>
                                    <input type="file" name="student_photo" id="student_photo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                                    <p class="text-xs text-gray-500 mt-1">Laisser vide pour ne pas changer la photo actuelle.</p>
                                </div>
                                <div class="sm:col-span-6">
                                     <div class="relative flex gap-x-3">
                                        <div class="flex h-6 items-center">
                                            <input id="published" name="published" type="checkbox" value="1" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                                        </div>
                                        <div class="text-sm leading-6">
                                            <label for="published" class="font-medium text-gray-900">Publier ce témoignage</label>
                                            <p class="text-gray-500">Rendre visible sur le site public.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="submit" id="submitBtn" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto"></button>
                        <button type="button" class="close-modal-btn mt-3 inline-flex w-full justify-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Modal Logic
    const modal = document.getElementById('testimonialModal');
    const modalOverlay = document.getElementById('modal-overlay');
    const openCreateModalBtn = document.getElementById('openCreateModalBtn');
    const closeModalBtns = document.querySelectorAll('.close-modal-btn');
    const editBtns = document.querySelectorAll('.edit-btn');
    
    const form = document.getElementById('testimonialForm');
    const modalTitle = document.getElementById('modal-title');
    const submitBtn = document.getElementById('submitBtn');
    const methodField = document.getElementById('method-field');

    // Form Fields
    const studentNameInput = document.getElementById('student_name');
    const titleInput = document.getElementById('title');
    const contentInput = document.getElementById('content');
    const orientationInput = document.getElementById('orientation_field');
    const levelInput = document.getElementById('level');
    const publishedCheckbox = document.getElementById('published');
    const photoInput = document.getElementById('student_photo');

    function openModal() { modal.classList.remove('hidden'); }
    function closeModal() { modal.classList.add('hidden'); }

    closeModalBtns.forEach(btn => btn.addEventListener('click', closeModal));
    modalOverlay.addEventListener('click', closeModal);

    // Open for CREATE
    openCreateModalBtn.addEventListener('click', () => {
        form.reset();
        form.action = "{{ route('dashboard.testimonials.store') }}";
        methodField.innerHTML = "";
        modalTitle.innerText = "Ajouter un témoignage";
        submitBtn.innerText = "Ajouter";
        publishedCheckbox.checked = false;
        openModal();
    });

    // Open for EDIT
    editBtns.forEach(button => {
        button.addEventListener('click', () => {
            const testimonial = JSON.parse(button.dataset.testimonial);
            
            form.reset();
            form.action = button.dataset.action;
            methodField.innerHTML = `@method('PUT')`;
            modalTitle.innerText = "Modifier le témoignage";
            submitBtn.innerText = "Mettre à jour";
            
            // Populate form
            studentNameInput.value = testimonial.student_name;
            titleInput.value = testimonial.title;
            contentInput.value = testimonial.content;
            orientationInput.value = testimonial.orientation_field;
            levelInput.value = testimonial.level;
            publishedCheckbox.checked = testimonial.published == 1;
            
            openModal();
        });
    });

    // Insert <b>solution</b> in content textarea
    document.getElementById('insertSolutionBtn').addEventListener('click', function() {
        const textarea = document.getElementById('content');
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const text = textarea.value;
        const before = text.substring(0, start);
        const after = text.substring(end, text.length);
        const selected = text.substring(start, end) || 'solution';
        const insert = `<b>${selected}</b>`;
        textarea.value = before + insert + after;
        // Replace selection and set cursor after inserted text
        textarea.focus();
        textarea.selectionStart = textarea.selectionEnd = before.length + insert.length;
    });
});
</script>

</body>
</html>