<!-- Newsletter - Option 1: Design Épuré et Léger -->

<!--

 <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('newsletter-form');
        const messageDiv = document.getElementById('newsletter-message');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            messageDiv.innerHTML = '';
            const formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(async response => {
                let data;
                try {
                    data = await response.json();
                } catch {
                    data = {};
                }
                if (response.ok && data.success) {
                    messageDiv.innerHTML = `<div class='mb-4 text-green-600 font-semibold'>${data.success}</div>`;
                    form.reset();
                } else if (data.errors && data.errors.email) {
                    messageDiv.innerHTML = `<div class='mb-4 text-red-600 font-semibold'>${data.errors.email[0]}</div>`;
                } else if (data.message) {
                    messageDiv.innerHTML = `<div class='mb-4 text-red-600 font-semibold'>${data.message}</div>`;
                } else {
                    messageDiv.innerHTML = `<div class='mb-4 text-red-600 font-semibold'>حدث خطأ ما. حاول مرة أخرى.</div>`;
                }
            })
            .catch(() => {
                messageDiv.innerHTML = `<div class='mb-4 text-red-600 font-semibold'>حدث خطأ ما. حاول مرة أخرى.</div>`;
            });
        });
    });
    </script>
<section class="py-20 bg-slate-100 border-t border-slate-200">
    <div class="container mx-auto max-w-2xl px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800 mb-4">اشترك في نشرتنا الإخبارية</h2>
        <p class="text-lg mb-8 text-slate-600">
            ابق على اطلاع بآخر الأخبار التعليمية والنصائح والموارد الخاصة بالطلاب وأولياء الأمور في تونس.
        </p>
        <div id="newsletter-message"></div>
        <form id="newsletter-form" class="flex flex-col sm:flex-row gap-3 max-w-lg mx-auto" action="{{ route('dashboard.newsletter.store') }}" method="POST">
            @csrf
            <input 
                type="email" 
                name="email"
                class="flex-1 w-full sm:w-auto py-3 px-4 text-base text-slate-800 border-2 border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" 
                placeholder="أدخل بريدك الإلكتروني هنا"
                required
            >
            <button type="submit" class="bg-blue-600 text-white font-semibold py-3 px-8 rounded-lg transition-colors duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                اشتراك
            </button>
        </form>
    </div>
   
</section>-->


