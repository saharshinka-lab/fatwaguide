<!DOCTYPE html>
<html lang="ur" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اکثر پوچھے گئے سوالات (FAQ) - فتویٰ گائیڈ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@400;500;600;700&family=Noto+Nastaliq+Urdu:wght@400;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #0f172a;
            --secondary: #0b7a4b;
            --gold: #c8a34a;
            --bg-light: #f8fafc;
            --text-main: #111827;
        }

        body {
            font-family: 'Noto Nastaliq Urdu', serif;
            background-color: var(--bg-light);
            color: var(--text-main);
            line-height: 2.2;
        }

        .font-ui {
            font-family: 'Inter', sans-serif;
        }

        .font-arabic {
            font-family: 'Amiri', serif;
            font-size: 1.4em;
        }

        .primary-bg {
            background-color: var(--primary);
        }

        .accent-text {
            color: var(--secondary);
        }

        .border-gold {
            border-color: var(--gold);
        }

        /* Accordion transition for smooth opening */
        .accordion-content {
            transition: max-height 0.3s ease-in-out, padding 0.3s ease-in-out, opacity 0.3s ease-in-out;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
        }

        .accordion-item.active .accordion-content {
            max-height: 500px;
            /* Adjust as needed */
            padding-top: 1rem;
            padding-bottom: 1rem;
            opacity: 1;
        }

        .accordion-item.active .accordion-icon {
            transform: rotate(180deg);
        }
    </style>
</head>

<body class="antialiased flex flex-col min-h-screen">

    <!-- Navbar -->
    <header class="primary-bg text-white shadow-xl relative z-10 border-b-2 border-gold pb-12">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center relative z-20">
            <div class="flex items-center gap-3">
                <a href="index.html" class="flex items-center gap-3 hover:opacity-90 transition">
                    <div
                        class="w-10 h-10 rounded-full border-2 border-gold flex items-center justify-center bg-slate-800">
                        <span class="font-arabic text-xl text-yellow-500">ف</span>
                    </div>
                    <div class="text-2xl font-bold tracking-wider">فتویٰ گائیڈ</div>
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-reverse space-x-8">
                <a href="index.html" class="text-slate-300 hover:text-white hover:text-emerald-400 transition">ہوم</a>
                <a href="#" class="text-slate-300 hover:text-white hover:text-emerald-400 transition">فتاویٰ
                    لائبریری</a>
                <a href="ask-question.html"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-lg font-bold shadow-lg transition">📩
                    سوال پوچھیں</a>
            </div>
        </nav>

        <div class="container mx-auto text-center mt-12 px-6 relative z-10">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 text-white">اکثر پوچھے گئے سوالات</h1>
            <p class="text-lg md:text-xl text-slate-300 max-w-2xl mx-auto font-ui">
                Frequently Asked Questions (FAQ)
            </p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-6 py-16 -mt-10 relative z-20">
        <div class="max-w-3xl mx-auto space-y-6">

            <!-- Question 1 -->
            <div class="bg-white rounded-2xl shadow-md border border-slate-200 accordion-item active overflow-hidden">
                <button
                    class="w-full px-8 py-6 text-right flex justify-between items-center bg-slate-50 hover:bg-slate-100 transition focus:outline-none"
                    onclick="toggleAccordion(this)">
                    <h3 class="text-xl font-bold text-slate-800">جواب ملنے میں کتنا وقت لگتا ہے؟</h3>
                    <svg class="w-6 h-6 text-slate-400 accordion-icon transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="accordion-content px-8 bg-white text-slate-600 leading-relaxed border-t border-slate-100">
                    <p>عام طور پر سوال کی نوعیت کے اعتبار سے 3 سے 7 دن کے اندر جواب ویب سائٹ پر شائع کر دیا جاتا ہے۔ اگر
                        آپ نے ای میل فراہم کی ہے، تو آپ کو جواب کا لنک بھی ارسال کر دیا جائے گا۔ پیچیدہ اور تحقیقی نوعیت
                        کے سوالات میں مزید وقت لگ سکتا ہے۔</p>
                </div>
            </div>

            <!-- Question 2 -->
            <div class="bg-white rounded-2xl shadow-md border border-slate-200 accordion-item overflow-hidden">
                <button
                    class="w-full px-8 py-6 text-right flex justify-between items-center bg-slate-50 hover:bg-slate-100 transition focus:outline-none"
                    onclick="toggleAccordion(this)">
                    <h3 class="text-xl font-bold text-slate-800">کیا میرا سوال اور نام ظاہر کیا جائے گا؟</h3>
                    <svg class="w-6 h-6 text-slate-400 accordion-icon transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="accordion-content px-8 bg-white text-slate-600 leading-relaxed border-t border-slate-100">
                    <p>عوام کی رہنمائی کے لیے سوال اور جواب کو ویب سائٹ پر شائع کیا جاتا ہے، تاہم ذاتی نوعیت کے سوالات،
                        خاندانی مسائل یا عدالت سے متعلق امور میں رازداری کو برقرار رکھنے کے لیے نام اور پہچان کو چھپا
                        دیا جاتا ہے۔</p>
                </div>
            </div>

            <!-- Question 3 -->
            <div class="bg-white rounded-2xl shadow-md border border-slate-200 accordion-item overflow-hidden">
                <button
                    class="w-full px-8 py-6 text-right flex justify-between items-center bg-slate-50 hover:bg-slate-100 transition focus:outline-none"
                    onclick="toggleAccordion(this)">
                    <h3 class="text-xl font-bold text-slate-800">یہ فتاویٰ کس فقہ کے مطابق ہوتے ہیں؟</h3>
                    <svg class="w-6 h-6 text-slate-400 accordion-icon transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="accordion-content px-8 bg-white text-slate-600 leading-relaxed border-t border-slate-100">
                    <p>تمام فتاویٰ قرآن و سنت کی روشنی میں مسلک اہل سنت والجماعت، المقلدین کے اصولوں یعنی فقہ حنفی کے
                        مطابق جاری کیے جاتے ہیں۔</p>
                </div>
            </div>

            <!-- Question 4 -->
            <div class="bg-white rounded-2xl shadow-md border border-slate-200 accordion-item overflow-hidden">
                <button
                    class="w-full px-8 py-6 text-right flex justify-between items-center bg-slate-50 hover:bg-slate-100 transition focus:outline-none"
                    onclick="toggleAccordion(this)">
                    <h3 class="text-xl font-bold text-slate-800">کیا خواب کی تعبیر بتائی جاتی ہے؟</h3>
                    <svg class="w-6 h-6 text-slate-400 accordion-icon transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="accordion-content px-8 bg-white text-slate-600 leading-relaxed border-t border-slate-100">
                    <p>معذرت کے ساتھ، ہمارا دارالافتاء خوابوں کی تعبیر اور عملیات کا کام نہیں کرتا۔ صرف واضح شرعی مسائل
                        اور روزمرہ کے فقہی احکام پر رہنمائی فراہم کی جاتی ہے۔</p>
                </div>
            </div>

        </div>

        <div class="max-w-3xl mx-auto mt-12 text-center bg-emerald-50 border border-emerald-200 p-8 rounded-2xl">
            <h3 class="text-2xl font-bold text-emerald-800 mb-4">آپ کا سوال موجود نہیں؟</h3>
            <p class="text-slate-600 mb-6 font-ui">If you can't find an answer to your question, feel free to ask a new
                one.</p>
            <a href="ask-question.html"
                class="inline-block bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 px-8 rounded-lg shadow transition">
                نیا سوال پوچھیں
            </a>
        </div>
    </main>

    <!-- Footer Simple -->
    <footer class="bg-slate-800 text-slate-400 py-6 mt-12">
        <div class="container mx-auto px-6 text-center font-ui text-sm">
            © 2026 دارالافتاء دارالعلوم محمدیہ - جملہ حقوق محفوظ ہیں۔
        </div>
    </footer>

    <script>
        function toggleAccordion(button) {
            const item = button.parentElement;

            // Optional: Close others
            // document.querySelectorAll('.accordion-item').forEach(other => {
            //     if (other !== item) other.classList.remove('active');
            // });

            item.classList.toggle('active');
        }
    </script>
</body>

</html>