  <div class="bg-gradient-to-br from-blue-600 to-sky-500 text-white py-20">
        <div class="container mx-auto max-w-7xl px-4 text-center">
            <h1 class="text-3xl md:text-4xl font-bold mb-4">الأخبار التعليمية</h1>
            <p class="text-xl max-w-2xl mx-auto opacity-90">تابع آخر المستجدات والتطورات في المنظومة التعليمية التونسية</p>
        </div>
    </div>
    
    <!-- Breadcrumbs -->
    <div class="container mx-auto max-w-7xl px-4 py-4">
        <nav class="bg-slate-100 rounded-lg p-3 mb-8">
            <ol class="flex items-center text-sm">
                <li><a href="#" class="text-slate-500 hover:text-blue-600 transition-colors">الرئيسية</a></li>
                <li class="px-2 text-slate-400">/</li>
                <li><span class="text-blue-600 font-semibold">الأخبار التعليمية</span></li>
            </ol>
        </nav>
    </div>
    
    <!-- Main Content -->
    <main class="container mx-auto max-w-7xl px-4 mb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- News Content -->
            <div class="lg:col-span-8">
                <!-- News Tabs -->
                <div id="news-tabs" class="flex border-b border-gray-200 mb-8">
                    <button class="px-4 py-2 font-semibold border-b-2 border-blue-600 text-blue-600">الأحدث</button>
                    <button class="px-4 py-2 text-gray-500 font-medium hover:text-blue-600 border-b-2 border-transparent">الأكثر قراءة</button>
                    <button class="px-4 py-2 text-gray-500 font-medium hover:text-blue-600 border-b-2 border-transparent">الجامعات</button>
                    <button class="px-4 py-2 text-gray-500 font-medium hover:text-blue-600 border-b-2 border-transparent">البكالوريا</button>
                </div>
                
                <!-- Featured News -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8 md:flex">
                    <div class="md:w-1/2 h-64 md:h-auto"><img src="https://images.unsplash.com/photo-1584697964358-3e14ca57658b?auto=format&fit=crop&w=800&h=600" alt="إصلاح التعليم" class="w-full h-full object-cover"></div>
                    <div class="md:w-1/2 p-6 flex flex-col">
                        <div class="flex items-center mb-4"><span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">عاجل</span><span class="text-slate-500 me-3 text-sm"><i class="far fa-clock ms-1"></i> 2 ساعة مضت</span></div>
                        <h2 class="text-2xl font-bold mb-4">وزير التعليم يعلن عن خطة شاملة لإصلاح المنظومة التعليمية</h2>
                        <p class="text-slate-600 mb-6 flex-grow">كشف وزير التربية اليوم عن خطة إصلاح شاملة للمنظومة التعليمية تشمل تحديث المناهج وتطوير البنية التحتية.</p>
                        <a href="#news-detail" class="mt-4 self-start bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center gap-2"><span>قراءة التفاصيل</span><i class="fas fa-arrow-left"></i></a>
                    </div>
                </div>
                
                <!-- News Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <!-- News Card Template -->
                    <div class="news-card bg-white rounded-2xl shadow-lg overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl opacity-0 animate-fade-in-up">
                        <div class="h-56"><img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=600&h=300" alt="جامعة تونس" class="w-full h-full object-cover"></div>
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-3"><span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">التعليم العالي</span><span class="text-slate-500 text-sm"><i class="far fa-clock ms-1"></i> 5 ساعات</span></div>
                            <h3 class="text-xl font-bold mb-3">جامعة تونس تدخل التصنيف العالمي لأفضل 500 جامعة</h3>
                            <a href="#news-detail" class="text-blue-600 font-semibold hover:underline">قراءة المزيد...</a>
                        </div>
                    </div>
                    <div class="news-card bg-white rounded-2xl shadow-lg overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl opacity-0 animate-fade-in-up">
                        <div class="h-56"><img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=600&h=300" alt="التعليم الرقمي" class="w-full h-full object-cover"></div>
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-3"><span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">التكنولوجيا</span><span class="text-slate-500 text-sm"><i class="far fa-clock ms-1"></i> 12 ساعة</span></div>
                            <h3 class="text-xl font-bold mb-3">إطلاق منصة تعليمية رقمية لدعم الطلاب في المناطق النائية</h3>
                            <a href="#news-detail" class="text-blue-600 font-semibold hover:underline">قراءة المزيد...</a>
                        </div>
                    </div>
                    <div class="news-card bg-white rounded-2xl shadow-lg overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl opacity-0 animate-fade-in-up">
                        <div class="h-56"><img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=600&h=300" alt="البكالوريا" class="w-full h-full object-cover"></div>
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-3"><span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">البكالوريا</span><span class="text-slate-500 text-sm"><i class="far fa-clock ms-1"></i> يوم مضى</span></div>
                            <h3 class="text-xl font-bold mb-3">وزارة التربية تعلن مواعيد امتحانات البكالوريا 2024</h3>
                            <a href="#news-detail" class="text-blue-600 font-semibold hover:underline">قراءة المزيد...</a>
                        </div>
                    </div>
                    <div class="news-card bg-white rounded-2xl shadow-lg overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl opacity-0 animate-fade-in-up">
                        <div class="h-56"><img src="https://images.unsplash.com/photo-1584697964358-3e14ca57658b?auto=format&fit=crop&w=600&h=300" alt="المدارس الابتدائية" class="w-full h-full object-cover"></div>
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-3"><span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">التعليم الأساسي</span><span class="text-slate-500 text-sm"><i class="far fa-clock ms-1"></i> يومين</span></div>
                            <h3 class="text-xl font-bold mb-3">افتتاح 12 مدرسة ابتدائية جديدة في المناطق الريفية</h3>
                            <a href="#news-detail" class="text-blue-600 font-semibold hover:underline">قراءة المزيد...</a>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div class="flex justify-center mt-8">
                    <nav class="flex items-center gap-2">
                        <a href="#" class="px-3 py-1 bg-white rounded-lg shadow-md text-slate-600 hover:bg-slate-100"><i class="fas fa-arrow-right"></i></a>
                        <a href="#" class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow-md font-bold">1</a>
                        <a href="#" class="px-4 py-2 bg-white rounded-lg shadow-md text-slate-600 hover:bg-slate-100">2</a>
                        <a href="#" class="px-4 py-2 bg-white rounded-lg shadow-md text-slate-600 hover:bg-slate-100">3</a>
                        <a href="#" class="px-3 py-1 bg-white rounded-lg shadow-md text-slate-600 hover:bg-slate-100"><i class="fas fa-arrow-left"></i></a>
                    </nav>
                </div>
            </div>
            
            <!-- Sidebar -->
            <aside class="lg:col-span-4 space-y-8">
                <!-- Search -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-4 pb-3 border-b-2 border-slate-200 relative after:content-[''] after:absolute after:right-0 after:bottom-[-2px] after:w-16 after:h-0.5 after:bg-blue-600">بحث</h3>
                    <div class="flex"><input type="text" placeholder="ابحث هنا..." class="w-full p-3 border border-slate-300 rounded-s-lg focus:ring-2 focus:ring-blue-300 focus:outline-none"><button class="bg-blue-600 text-white px-4 rounded-e-lg"><i class="fas fa-search"></i></button></div>
                </div>
                
                <!-- Categories -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-4 pb-3 border-b-2 border-slate-200 relative after:content-[''] after:absolute after:right-0 after:bottom-[-2px] after:w-16 after:h-0.5 after:bg-blue-600">التصنيفات</h3>
                    <ul class="space-y-2">
                        <li class="border-b border-slate-100 last:border-b-0"><a href="#" class="flex justify-between items-center py-2 text-slate-700 hover:text-blue-600"><span>التعليم الأساسي</span><span class="bg-slate-100 text-slate-800 px-2 py-0.5 rounded-full text-xs font-semibold">42</span></a></li>
                        <li class="border-b border-slate-100 last:border-b-0"><a href="#" class="flex justify-between items-center py-2 text-slate-700 hover:text-blue-600"><span>التعليم الثانوي</span><span class="bg-slate-100 text-slate-800 px-2 py-0.5 rounded-full text-xs font-semibold">35</span></a></li>
                        <li class="border-b border-slate-100 last:border-b-0"><a href="#" class="flex justify-between items-center py-2 text-slate-700 hover:text-blue-600"><span>التعليم العالي</span><span class="bg-slate-100 text-slate-800 px-2 py-0.5 rounded-full text-xs font-semibold">28</span></a></li>
                    </ul>
                </div>
                
                <!-- Tags -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-4 pb-3 border-b-2 border-slate-200 relative after:content-[''] after:absolute after:right-0 after:bottom-[-2px] after:w-16 after:h-0.5 after:bg-blue-600">الكلمات المفتاحية</h3>
                    <div class="flex flex-wrap gap-2">
                        <a href="#" class="bg-slate-100 text-slate-800 px-3 py-1.5 rounded-full text-sm hover:bg-blue-100 hover:text-blue-600 transition-colors">إصلاح التعليم</a>
                        <a href="#" class="bg-slate-100 text-slate-800 px-3 py-1.5 rounded-full text-sm hover:bg-blue-100 hover:text-blue-600 transition-colors">البكالوريا</a>
                        <a href="#" class="bg-slate-100 text-slate-800 px-3 py-1.5 rounded-full text-sm hover:bg-blue-100 hover:text-blue-600 transition-colors">الجامعات</a>
                        <a href="#" class="bg-slate-100 text-slate-800 px-3 py-1.5 rounded-full text-sm hover:bg-blue-100 hover:text-blue-600 transition-colors">المناهج</a>
                        <a href="#" class="bg-slate-100 text-slate-800 px-3 py-1.5 rounded-full text-sm hover:bg-blue-100 hover:text-blue-600 transition-colors">التعليم الرقمي</a>
                    </div>
                </div>
            </aside>
        </div>
    </main> 

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate cards on load
            document.querySelectorAll('.news-card').forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Mobile menu toggle
            document.getElementById('mobile-menu-button').addEventListener('click', () => {
                document.getElementById('mobile-menu').classList.toggle('hidden');
            });
            
            // Tab switching
            const tabContainer = document.getElementById('news-tabs');
            if (tabContainer) {
                const tabs = tabContainer.querySelectorAll('button');
                tabs.forEach(tab => {
                    tab.addEventListener('click', () => {
                        tabs.forEach(t => t.classList.remove('text-blue-600', 'border-blue-600'));
                        tab.classList.add('text-blue-600', 'border-blue-600');
                    });
                });
            }
        });
    </script>