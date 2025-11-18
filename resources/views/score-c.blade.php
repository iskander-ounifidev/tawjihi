<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>احسب معدل و سكور البكالوريا - منصة التعليم التونسي</title>
  <meta name="description" content="احسب معدل و سكور البكالوريا التونسية لجميع الشعب (رياضيات، علوم، تقنية، اقتصاد، إعلامية، رياضة، آداب) مع شروط الإسعاف والتوجيه الجامعي.">
  <meta name="keywords" content="حساب معدل البكالوريا, سكور البكالوريا, توجيه جامعي, إسعاف, تونس, نتائج الباك, bac tunisie, orientation universitaire, calcul score bac, معدل الباك, حساب المعدل, باكالوريا تونس">
  <meta name="robots" content="index, follow">
  <meta property="og:title" content="احسب معدل و سكور البكالوريا - منصة التعليم التونسي">
  <meta property="og:description" content="أدخل علاماتك واحصل على نتيجتك المتوقعة في لحظات مع شروط الإسعاف وسكور التوجيه الجامعي لجميع الشعب.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="{{ asset('images/seo-bac-score.png') }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="احسب معدل و سكور البكالوريا - منصة التعليم التونسي">
  <meta name="twitter:description" content="احسب معدل و سكور البكالوريا التونسية لجميع الشعب مع شروط الإسعاف والتوجيه الجامعي.">
  <meta name="twitter:image" content="{{ asset('images/seo-bac-score.png') }}">
  <!-- Google Font: Tajawal -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Apply Tajawal font to the entire page */
    body {
      font-family: 'Tajawal', sans-serif;
      background-color: #f8fafc; /* bg-slate-50 */
      color: #1e293b; /* text-slate-800 */
    }

    /* Hide number input spinners */
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
    input[type=number] {
      -moz-appearance: textfield;
    }
  </style>
</head>

<body class="bg-slate-50 text-slate-800">
     @include('layouts.header')

    <div class="py-20"></div>
  <div id="root">
    <div class="min-h-screen">
     
   
      <main class="max-w-4xl mx-auto px-4 pb-20">
        <div class="space-y-8">
          <div class="text-center space-y-4 py-8">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900">احسب معدل و سكور البكالوريا</h1>
            <p class="text-lg text-slate-600">أدخل علاماتك واحصل على نتيجتك المتوقعة في لحظات.</p>
          </div>

          <div id="app-container">
             <!-- JS will render the main calculator content here -->
          </div>
          
          <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
            <h3 class="text-xl font-bold mb-6 text-center text-slate-900">تابعنا لمعرفة كل جديد عن التوجيه الجامعي</h3>
            <div class="flex justify-center gap-8">
              <a href="https://www.facebook.com/Faccna" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center text-slate-600 hover:text-blue-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-facebook"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg><span class="mt-2 text-sm font-medium">Facebook</span>
              </a>
              <a href="https://www.instagram.com/faccna.tn" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center text-slate-600 hover:text-pink-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-instagram"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg><span class="mt-2 text-sm font-medium">Instagram</span>
              </a>
            </div>
          </div>
          
          <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
            <h3 class="text-xl font-bold mb-6 text-center text-slate-900">كيف يعمل الموقع ؟</h3>
            <div class="grid md:grid-cols-2 gap-x-8 gap-y-4 text-right">
              <div class="flex items-start gap-3"><span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center font-bold text-xs flex-shrink-0 mt-1">1</span><span>قم بإدخال معدلاتك في المواد (دورة رئيسية و/أو دورة مراقبة).</span></div>
              <div class="flex items-start gap-3"><span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center font-bold text-xs flex-shrink-0 mt-1">2</span><span>أدخل معدلك السنوي العام للتحقق من شروط الإسعاف.</span></div>
              <div class="flex items-start gap-3"><span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center font-bold text-xs flex-shrink-0 mt-1">3</span><span>إذا كان المعدل بين 9 و 10، سيُفحص آليًا هل يمكن إسعافك.</span></div>
              <div class="flex items-start gap-3"><span class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center font-bold text-xs flex-shrink-0 mt-1">4</span><span>تتحصّل على نتيجتك النهائية و سكور التوجيه بوضوح.</span></div>
            </div>
          </div>
          
          <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
            <h3 class="text-xl font-bold mb-6 text-center text-slate-900">أسئلة شائعة</h3>
            <div class="space-y-4 text-right">
              <div>
                <h4 class="font-bold text-md mb-1">هل النتيجة رسمية؟</h4>
                <p class="text-slate-600">الأداة تحسب المعدل وفق المعادلة الرسمية، لكن النتيجة النهائية الرسمية تصدرها وزارة التربية فقط.</p>
              </div>
              <div class="border-t border-slate-200 pt-4">
                <h4 class="font-bold text-md mb-1">هل يمكنني استخدام الأداة لدورة المراقبة؟</h4>
                <p class="text-slate-600">نعم، يمكنك إدخال علامات دورة المراقبة وسيتم أخذ الأفضل أوتوماتيكياً لحساب المعدل النهائي.</p>
              </div>
              <div class="border-t border-slate-200 pt-4">
                <h4 class="font-bold text-md mb-1">هل يتم احتساب إمكانية الإسعاف؟</h4>
                <p class="text-slate-600">نعم، الأداة تحلل الشروط الأربعة الرسمية وتعلمك إن كنت مؤهلاً للنجاح بالإسعاف.</p>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>
  @include("layouts.newsletter")
  @include('layouts.footer')

  <script>
    document.addEventListener('DOMContentLoaded', () => {

        // --- DATA & CONFIG (Icons updated to SVG) ---
        const sectionsConfig = {
            math: { name: 'BAC MATHÉMATIQUES', icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 mx-auto text-slate-400 group-hover:text-blue-500 transition-colors"><path d="M12 21s-8-4.5-8-11.5A8 8 0 0 1 12 4a8 8 0 0 1 8 7.5c0 7-8 11.5-8 11.5z"></path></svg>', fields: [{id:"math",label:"الرياضيات (Math)",c:4},{id:"physics",label:"الفيزياء (Physique)",c:4},{id:"science",label:"العلوم الطبيعية (Science)",c:1},{id:"french",label:"الفرنسية (Français)",c:1},{id:"philosophy",label:"الفلسفة (Philo)",c:1},{id:"arabic",label:"العربية (Arabe)",c:1},{id:"english",label:"الإنجليزية (Anglais)",c:1},{id:"informatics",label:"الإعلامية (Informatique)",c:1}], distinctive: {s1:'math', s2:'physics'}, scoreFormula: g=>2*g.math+1.5*g.physics+.5*g.science+g.english+g.french },
            sciences: { name: 'BAC SCIENCES EXP', icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 mx-auto text-slate-400 group-hover:text-blue-500 transition-colors"><path d="M14.5 2v17.5c0 1.4-1.1 2.5-2.5 2.5h0c-1.4 0-2.5-1.1-2.5-2.5V2"/><path d="M8.5 2h7"/><path d="M14.5 16h-5"/></svg>', fields: [{id:"science",label:"العلوم الطبيعية (Science)",c:4},{id:"physics",label:"الفيزياء (Physique)",c:4},{id:"math",label:"الرياضيات (Math)",c:3},{id:"french",label:"الفرنسية (Français)",c:1},{id:"philosophy",label:"الفلسفة (Philo)",c:1},{id:"arabic",label:"العربية (Arabe)",c:1},{id:"english",label:"الإنجليزية (Anglais)",c:1},{id:"informatics",label:"الإعلامية (Informatique)",c:1}], distinctive: {s1:'science', s2:'physics'}, scoreFormula: g=>g.math+1.5*g.physics+1.5*g.science+g.english+g.french },
            technique: { name: 'BAC TECHNIQUE', icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 mx-auto text-slate-400 group-hover:text-blue-500 transition-colors"><path d="M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"/><path d="M12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/><path d="M12 2v2"/><path d="M12 22v-2"/><path d="m17 20.66-1-1.73"/><path d="M11 10.27 7 3.34"/><path d="m20.66 17-1.73-1"/><path d="m3.34 7 1.73 1"/><path d="M14 12h8"/><path d="M2 12h2"/><path d="m20.66 7-1.73 1"/><path d="m3.34 17 1.73-1"/><path d="m17 3.34-1 1.73"/><path d="m11 13.73-4 6.93"/></svg>', fields: [{id:"technique",label:"التقنية (Technique)",c:3},{id:"math",label:"الرياضيات (Math)",c:3},{id:"physics",label:"الفيزياء (Physique)",c:3},{id:"techniqueTp",label:"تطبيقي التقنية (Technologie TP)",c:1},{id:"french",label:"الفرنسية (Français)",c:1},{id:"philosophy",label:"الفلسفة (Philo)",c:1},{id:"arabic",label:"العربية (Arabe)",c:1},{id:"english",label:"الإنجليزية (Anglais)",c:1},{id:"informatics",label:"الإعلامية (Informatique)",c:1}], distinctive: {s1:'technique', s2:'physics'}, scoreFormula: g=>1.5*g.math+g.physics+1.5*g.technique+g.english+g.french },
            economie: { name: 'BAC ÉCONOMIE GESTION', icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 mx-auto text-slate-400 group-hover:text-blue-500 transition-colors"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>', fields: [{id:"economics",label:"الاقتصاد (Economie)",c:3},{id:"management",label:"التصرف (Gestion)",c:3},{id:"historyGeography",label:"تاريخ و جغرافيا (Hist/Geo)",c:2},{id:"math",label:"الرياضيات (Math)",c:2},{id:"french",label:"الفرنسية (Français)",c:1},{id:"philosophy",label:"الفلسفة (Philo)",c:1},{id:"arabic",label:"العربية (Arabe)",c:1},{id:"english",label:"الإنجليزية (Anglais)",c:1},{id:"informatics",label:"الإعلامية (Informatique)",c:1}], distinctive: {s1:'economics', s2:'management'}, scoreFormula: g=>.5*g.math+1.5*g.economics+1.5*g.management+.5*g.historyGeography+g.english+g.french },
            informatique: { name: 'BAC INFORMATIQUE', icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 mx-auto text-slate-400 group-hover:text-blue-500 transition-colors"><path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55A1 1 0 0 1 20.28 20H3.72a1 1 0 0 1-.99-1.45L4 16z"/></svg>', fields: [{id:"algorithm",label:"الخوارزميات (Algorithme)",c:3},{id:"sti",label:"STI",c:3},{id:"math",label:"الرياضيات (Math)",c:3},{id:"physics",label:"الفيزياء (Physique)",c:2},{id:"french",label:"الفرنسية (Français)",c:1},{id:"philosophy",label:"الفلسفة (Philo)",c:1},{id:"arabic",label:"العربية (Arabe)",c:1},{id:"english",label:"الإنجليزية (Anglais)",c:1}], distinctive: {s1:'algorithm', s2:'math'}, scoreFormula: g=>1.5*g.math+.5*g.physics+1.5*g.algorithm+.5*g.sti+g.english+g.french },
            sport: { name: 'BAC SPORT', icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 mx-auto text-slate-400 group-hover:text-blue-500 transition-colors"><path d="m12.01 2.49.02-3.49-3.52 1.55a.5.5 0 0 0-.21.43l1.19 5.95 3.52-3.94Z"/><path d="m12.01 2.49.02-3.49 3.52 1.55a.5.5 0 0 1 .21.43l-1.19 5.95-3.52-3.94Z"/><path d="M4.24 10.13h-4.2a.5.5 0 0 0-.49.57l1.55 3.52 5.95-1.19a.5.5 0 0 0-.43-.21l-2.38-.69Z"/><path d="M19.76 10.13h4.2a.5.5 0 0 1 .49.57l-1.55 3.52-5.95-1.19a.5.5 0 0 1 .43-.21l2.38-.69Z"/><path d="m13.88 19.77.01-4.18a.5.5 0 0 0-.57-.49l-3.52 1.55-1.19 5.95a.5.5 0 0 0 .21.43l3.94-3.52Z"/><path d="m10.12 19.77-.01-4.18a.5.5 0 0 1 .57-.49l3.52 1.55 1.19 5.95a.5.5 0 0 1-.21.43l-3.94-3.52Z"/><circle cx="12" cy="12" r="10"/></svg>', fields: [{id:"biology",label:"علوم الحياة والأرض (Sc Biologique)",c:3},{id:"sportPractice",label:"الرياضة التطبيقية (Sport Pratique)",c:2.5},{id:"philosophy",label:"الفلسفة (Philo)",c:1.5},{id:"french",label:"الفرنسية (Français)",c:1.5},{id:"english",label:"الإنجليزية (Anglais)",c:1.5},{id:"math",label:"الرياضيات (Math)",c:1},{id:"physics",label:"الفيزياء (Physique)",c:1},{id:"arabic",label:"العربية (Arabe)",c:1},{id:"sportTheory",label:"الرياضة النظرية (Sport théorique)",c:.5},{id:"physicalEducation",label:"التربية البدنية (Education Phy)",c:1}], distinctive: {s1:'biology', s2:'sportPractice'}, scoreFormula: g=>1.5*g.biology+.5*g.physics+.5*g.philosophy+.5*g.sportPractice+g.english+g.french+g.sportTheory },
            lettres: { name: 'BAC LETTRES', icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 mx-auto text-slate-400 group-hover:text-blue-500 transition-colors"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>', fields: [{id:"arabic",label:"العربية (Arabe)",c:4},{id:"philosophy",label:"الفلسفة (Philo)",c:4},{id:"historyGeography",label:"تاريخ و جغرافيا (Hist/Geo)",c:3},{id:"french",label:"الفرنسية (Français)",c:2},{id:"english",label:"الإنجليزية (Anglais)",c:2},{id:"islamicThought",label:"الفكر الإسلامي (Pnse Islamique)",c:1},{id:"informatics",label:"الإعلامية (Informatique)",c:1}], distinctive: {s1:'philosophy', s2:'arabic'}, scoreFormula: g=>1.5*g.arabic+1.5*g.philosophy+g.historyGeography+g.english+g.french },
        };
        const controlFieldMap = {
            math: ['math','physics','science','french','arabic','english'],
            sciences: ['math','physics','science','french','arabic','english'],
            technique: ['math','physics','technique','french','arabic','english'],
            economie: ['management','math','historyGeography','french','economics','arabic','english'],
            informatique: ['math','physics','algorithm','sti','french','arabic','english'],
            sport: ['biology','math','physics','sportTheory','french','arabic','english'],
            lettres: ['historyGeography','philosophy','french','english','arabic'],
        };
        
        // --- STATE MANAGEMENT (Unchanged) ---
        let state = {};
        const resetState = () => {
            state = {
                currentSection: '',
                sessionType: 'principale',
                grades: {},
                controlGrades: {},
                goodConduct: false,
                isDispensed: false,
                yearlyAverage: '',
                results: null,
            };
        };
        resetState();
        
        // --- DOM ELEMENTS (Unchanged) ---
        const appContainer = document.getElementById('app-container');

        // --- CALCULATION LOGIC (Unchanged) ---
        const calculateAndRender = () => {
            if (!state.currentSection) return;
            const section = sectionsConfig[state.currentSection];

            const getGradesFromDOM = () => {
                const grades = {};
                section.fields.forEach(f => {
                    grades[f.id] = parseFloat(document.getElementById(`p-${f.id}`)?.value) || 0;
                });
                grades.option = parseFloat(document.getElementById('p-option')?.value) || 0;
                if(state.currentSection !== 'sport') {
                     grades.sport = state.isDispensed ? undefined : (parseFloat(document.getElementById('p-sport')?.value) || 0);
                }
                return grades;
            };
             const getControlGradesFromDOM = () => {
                const controlGrades = {};
                controlFieldMap[state.currentSection].forEach(id => {
                    controlGrades[id] = parseFloat(document.getElementById(`c-${id}`)?.value) || 0;
                });
                return controlGrades;
            };

            const principalGrades = getGradesFromDOM();
            const controlGrades = state.sessionType === 'controle' ? getControlGradesFromDOM() : null;

            const finalGrades = {...principalGrades};
            if(controlGrades){
                for(const subjectId in controlGrades){
                    finalGrades[subjectId] = Math.max(principalGrades[subjectId] || 0, controlGrades[subjectId] || 0);
                }
            }
            
            const optionBonus = finalGrades.option > 10 ? finalGrades.option - 10 : 0;
            let totalPoints = optionBonus;
            let totalCoeffs = 0;
            section.fields.forEach(f => {
                totalPoints += (finalGrades[f.id] || 0) * f.c;
                totalCoeffs += f.c;
            });

            if (finalGrades.sport !== undefined) {
                totalPoints += finalGrades.sport;
                totalCoeffs += 1;
            }

            let finalAverage = totalCoeffs > 0 ? totalPoints / totalCoeffs : 0;

            if (state.sessionType === 'controle') {
                let principalTotalPoints = optionBonus;
                section.fields.forEach(f => {
                    principalTotalPoints += (principalGrades[f.id] || 0) * f.c;
                });
                if (principalGrades.sport !== undefined) {
                    principalTotalPoints += principalGrades.sport;
                }
                const principalAverage = totalCoeffs > 0 ? principalTotalPoints / totalCoeffs : 0;
                finalAverage = (principalAverage * 2 + finalAverage) / 3;
            }

            const scoreGrades = {...finalGrades};
            if(state.sessionType === 'controle'){
                for(const subjectId in controlGrades){
                    scoreGrades[subjectId] = ( (principalGrades[subjectId] || 0) * 2 + (controlGrades[subjectId] || 0) ) / 3;
                }
            }
            const baseScore = section.scoreFormula(scoreGrades);
            const score = finalAverage * 4 + baseScore;

            let canBeRescued = false;
            let rescueConditions = null;
            if (finalAverage >= 9 && finalAverage < 10) {
                const {s1, s2} = section.distinctive;
                const distinctiveAvg = ((finalGrades[s1] || 0) + (finalGrades[s2] || 0)) / 2;
                
                const yearlyAverageOk = parseFloat(state.yearlyAverage) >= 10;
                const specialSubjectsAverageOk = distinctiveAvg >= 9;
                const noZeroGrades = !section.fields.some(f => finalGrades[f.id] === 0);
                
                rescueConditions = {
                    yearlyAverageOk,
                    specialSubjectsAverageOk,
                    noZeroGrades,
                    goodConduct: state.goodConduct,
                    specialSubjectsAverage: parseFloat(distinctiveAvg.toFixed(2))
                };
                if (yearlyAverageOk && specialSubjectsAverageOk && noZeroGrades && state.goodConduct) {
                    canBeRescued = true;
                }
            }

            state.results = {
                average: finalAverage,
                score,
                scoreWith7Percent: score * 1.07,
                canBeRescued,
                rescueConditions,
            };
            
            render();
        };

        // --- RENDERING (UI Updated) ---
        const render = () => {
            if (!state.currentSection) {
                appContainer.innerHTML = getSectionSelectionHTML();
                addSectionSelectionEventListeners();
            } else {
                appContainer.innerHTML = getCalculatorHTML();
                addCalculatorEventListeners();
            }
        };

        const getSectionSelectionHTML = () => {
            const buttonsHTML = Object.keys(sectionsConfig).map(key => {
                const section = sectionsConfig[key];
                return `
                    <button data-section="${key}" class="section-btn group w-full bg-white rounded-xl shadow-sm border border-slate-200 hover:border-blue-500 hover:shadow-md transition-all duration-300 p-6 text-center">
                        <div class="mb-3">${section.icon}</div>
                        <h3 class="text-md font-bold text-slate-800 group-hover:text-blue-600 transition-colors">${section.name}</h3>
                    </button>
                `;
            }).join('');

            return `
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
                    <div class="text-center mb-6">
                        <h2 class="text-2xl font-bold text-slate-900 mb-1">اختر شعبتك</h2>
                        <p class="text-md text-slate-500">Choisissez votre section</p>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">${buttonsHTML}</div>
                </div>
            `;
        };

        const getCalculatorHTML = () => {
            const section = sectionsConfig[state.currentSection];
            
            const createFieldHTML = (field, typePrefix) => `
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5 text-right">${field.label} ${typePrefix === 'p' ? '*' : ''}</label>
                    <input type="number" id="${typePrefix}-${field.id}" min="0" max="20" step="0.01" class="grade-input w-full px-3 py-2 rounded-md border border-slate-300 bg-white text-slate-900 focus:ring-1 focus:ring-blue-500 focus:border-blue-500" placeholder="0.00" value="${state.grades[field.id] || ''}">
                </div>
            `;
            const createControlFieldHTML = (fieldId) => {
                 const field = section.fields.find(f => f.id === fieldId) || {id: fieldId, label: fieldId};
                 return createFieldHTML(field, 'c');
            };

            const mainFieldsLeft = section.fields.slice(0, Math.ceil(section.fields.length / 2));
            const mainFieldsRight = section.fields.slice(Math.ceil(section.fields.length / 2));
            
            const controlFieldsIds = controlFieldMap[state.currentSection];
            const controlFieldsLeft = controlFieldsIds.slice(0, Math.ceil(controlFieldsIds.length / 2));
            const controlFieldsRight = controlFieldsIds.slice(Math.ceil(controlFieldsIds.length / 2));

            const formHTML = `
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sm:p-8">
                    <div class="flex justify-center bg-slate-100 rounded-lg p-1 mb-6">
                        <button id="session-principale" class="w-1/2 px-4 py-2 rounded-md text-sm font-medium transition-colors ${state.sessionType === 'principale' ? 'bg-white shadow-sm text-blue-600' : 'bg-transparent text-slate-600 hover:text-slate-900'}">الدورة الرئيسية</button>
                        <button id="session-controle" class="w-1/2 px-4 py-2 rounded-md text-sm font-medium transition-colors ${state.sessionType === 'controle' ? 'bg-white shadow-sm text-blue-600' : 'bg-transparent text-slate-600 hover:text-slate-900'}">دورة المراقبة</button>
                    </div>
                    <div id="principale-form" class="space-y-6">
                        <h3 class="text-lg font-bold text-slate-800 text-center">علامات الدورة الرئيسية</h3>
                        <div class="grid md:grid-cols-2 gap-x-6 gap-y-4">
                            <div class="space-y-4">${mainFieldsLeft.map(f => createFieldHTML(f, 'p')).join('')}</div>
                            <div class="space-y-4">
                                ${mainFieldsRight.map(f => createFieldHTML(f, 'p')).join('')}
                                ${state.currentSection !== 'sport' ? `
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1.5 text-right">التربية البدنية (Sport)</label>
                                        <div class="flex items-center gap-3">
                                            <input type="number" id="p-sport" min="0" max="20" step="0.01" class="grade-input w-full px-3 py-2 rounded-md border border-slate-300 bg-white" value="${state.grades.sport || ''}" ${state.isDispensed ? 'disabled' : ''}>
                                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                              <input type="checkbox" id="p-dispensed" class="grade-input h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" ${state.isDispensed ? 'checked' : ''}>
                                              <label for="p-dispensed" class="text-sm text-slate-600">معفى</label>
                                            </div>
                                        </div>
                                    </div>
                                ` : ''}
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1.5 text-right">الاختيارية (Option)</label>
                                    <input type="number" id="p-option" min="0" max="20" step="0.01" class="grade-input w-full px-3 py-2 rounded-md border border-slate-300 bg-white" placeholder="0.00" value="${state.grades.option || ''}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="controle-form" class="mt-6 pt-6 border-t border-slate-200 ${state.sessionType === 'principale' ? 'hidden' : ''}">
                        <h3 class="text-lg font-bold text-slate-800 text-center mb-2">علامات دورة المراقبة</h3>
                        <p class="text-center text-sm text-slate-500 mb-6">أدخل علامات المواد التي أعدتها فقط.</p>
                        <div class="grid md:grid-cols-2 gap-x-6 gap-y-4">
                            <div class="space-y-4">${controlFieldsLeft.map(id => createControlFieldHTML(id)).join('')}</div>
                            <div class="space-y-4">${controlFieldsRight.map(id => createControlFieldHTML(id)).join('')}</div>
                        </div>
                    </div>
                </div>
            `;
            
            const getResultsHTML = () => {
                if (!state.results) return '';
                const { average, score, scoreWith7Percent, canBeRescued, rescueConditions } = state.results;
                
                let rescueHTML = '';
                if (rescueConditions) {
                    const getSpecialSubjectsLabel = () => {
                        const s = sectionsConfig[state.currentSection];
                        const {s1, s2} = s.distinctive;
                        const label1 = s.fields.find(f => f.id === s1)?.label.split(' ')[0] || s1;
                        const label2 = s.fields.find(f => f.id === s2)?.label.split(' ')[0] || s2;
                        return `معدل ${label1} و${label2} ≥ 9`;
                    };
                    rescueHTML = `
                        <div class="mt-6 pt-6 border-t border-slate-200">
                            <h4 class="text-lg font-bold text-slate-800 text-center mb-4">شروط الإسعاف</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-100">
                                    <span class="${rescueConditions.specialSubjectsAverageOk ? 'text-green-500' : 'text-red-500'}">${rescueConditions.specialSubjectsAverageOk ? '✓' : '✗'}</span>
                                    <span class="text-slate-600">${getSpecialSubjectsLabel()} (<strong>${rescueConditions.specialSubjectsAverage}</strong>)</span>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-100">
                                    <span class="${rescueConditions.noZeroGrades ? 'text-green-500' : 'text-red-500'}">${rescueConditions.noZeroGrades ? '✓' : '✗'}</span>
                                    <span class="text-slate-600">لا توجد علامة صفر في المواد الكتابية</span>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-100">
                                    <input type="number" id="yearlyAverage" min="0" max="20" step="0.01" class="grade-input w-20 px-2 py-1 rounded-md border border-slate-300 text-center" placeholder="10.00" value="${state.yearlyAverage}">
                                    <label for="yearlyAverage" class="text-slate-600">المعدل السنوي ≥ 10</label>
                                </div>
                                <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-100">
                                    <input type="checkbox" id="goodConduct" class="grade-input h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" ${state.goodConduct ? 'checked' : ''}>
                                    <label for="goodConduct" class="text-slate-600">حسن السيرة والمواظبة</label>
                                </div>
                            </div>
                        </div>`;
                }

                let verdictHTML = '';
                if (average >= 10) verdictHTML = `<p class="text-2xl font-bold text-green-600">🎉 مبروك! ناجح</p>`;
                else if (canBeRescued) verdictHTML = `<p class="text-2xl font-bold text-yellow-500">✅ ناجح بالإسعاف</p>`;
                else if (average >= 9) verdictHTML = `<p class="text-2xl font-bold text-red-600">🔴 غير مؤهل للإسعاف — راسب</p>`;
                else verdictHTML = `<p class="text-2xl font-bold text-red-600">❌ راسب — المعدل أقل من 9</p>`;


                return `
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sm:p-8 mt-8">
                        <h3 class="text-xl font-bold text-slate-900 text-center mb-6">النتائج</h3>
                        <div class="grid md:grid-cols-3 gap-4 text-center mb-6">
                            <div><h4 class="text-sm text-slate-500 uppercase tracking-wider font-medium">المعدل النهائي</h4><p class="text-4xl font-bold text-blue-600">${average.toFixed(3)}</p></div>
                            <div><h4 class="text-sm text-slate-500 uppercase tracking-wider font-medium">السكور</h4><p class="text-4xl font-bold text-green-600">${score.toFixed(2)}</p></div>
                            <div><h4 class="text-sm text-slate-500 uppercase tracking-wider font-medium">السكور مع 7%</h4><p class="text-4xl font-bold text-purple-600">${scoreWith7Percent.toFixed(2)}</p></div>
                        </div>
                        <div class="text-center bg-slate-100 rounded-lg py-4">${verdictHTML}</div>
                        ${rescueHTML || ''}
                    </div>
                `;
            };

            return `
                <div class="space-y-6">
                    <div class="text-center">
                        <button id="back-to-sections" class="text-sm text-blue-600 hover:underline mb-4 inline-flex items-center gap-1">← العودة لاختيار الشعبة</button>
                        <h2 class="text-2xl font-bold text-slate-900">${section.name}</h2>
                    </div>
                    ${formHTML}
                    ${getResultsHTML()}
                </div>
            `;
        };

        // --- EVENT HANDLING (Unchanged) ---
        const addSectionSelectionEventListeners = () => {
            document.querySelectorAll('.section-btn').forEach(button => {
                button.addEventListener('click', (e) => {
                    resetState();
                    state.currentSection = e.currentTarget.dataset.section;
                    render();
                });
            });
        };

        const addCalculatorEventListeners = () => {
            document.getElementById('back-to-sections').addEventListener('click', () => {
                resetState();
                render();
            });

            document.getElementById('session-principale').addEventListener('click', () => {
                state.sessionType = 'principale';
                calculateAndRender();
            });

            document.getElementById('session-controle').addEventListener('click', () => {
                state.sessionType = 'controle';
                calculateAndRender();
            });

            document.querySelectorAll('.grade-input').forEach(input => {
                input.addEventListener('input', (e) => {
                    const id = e.target.id;
                    const value = e.target.value;
                    const type = e.target.type;
                    const checked = e.target.checked;
                    
                    if(id.startsWith('p-')){
                        if(id === 'p-dispensed') state.isDispensed = checked;
                        else state.grades[id.substring(2)] = value;
                    } else if (id.startsWith('c-')){
                         state.controlGrades[id.substring(2)] = value;
                    } else if (id === 'yearlyAverage') {
                        state.yearlyAverage = value;
                    } else if (id === 'goodConduct') {
                        state.goodConduct = checked;
                    }
                    calculateAndRender();
                });
                input.addEventListener('wheel', e => e.currentTarget.blur());
            });
        };
        
        // --- INITIAL RENDER ---
        render();

    });
  </script>
</body>

</html>