<!DOCTYPE html>
<html lang="ur" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فتویٰ گائیڈ - دارالافتاء دارالعلوم محمدیہ</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Noto Nastaliq Urdu (Primary), Amiri (Arabic Quotes), Inter (UI) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@400;500;600;700&family=Noto+Nastaliq+Urdu:wght@400;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #0f172a;
            /* Deep Navy */
            --secondary: #0b7a4b;
            /* Emerald */
            --gold: #c8a34a;
            /* Accent Gold */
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
            /* In RTL, Inter numbers/english keep LTR within themselves */
        }

        .font-arabic {
            font-family: 'Amiri', serif;
            font-size: 1.2em;
            /* Amiri needs to be slightly larger to match Nastaliq optical size */
        }

        .primary-bg {
            background-color: var(--primary);
        }

        .accent-bg {
            background-color: var(--secondary);
        }

        .accent-text {
            color: var(--secondary);
        }

        /* Premium subtle pattern header */
        .mihrab-pattern {
            background-image:
                radial-gradient(circle at top center, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 1) 100%),
                url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%231e293b" fill-opacity="0.4"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
            border-bottom: 2px solid var(--gold);
        }

        /* Subtle gold border class */
        .border-gold {
            border-color: var(--gold);
        }

        /* Smooth transitions */
        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px -5px rgba(11, 122, 75, 0.1), 0 8px 10px -6px rgba(11, 122, 75, 0.1);
        }
    </style>
</head>

<body class="antialiased selection:bg-emerald-200 selection:text-emerald-900">

    <!-- Navbar -->
    <header class="primary-bg text-white pb-24 mihrab-pattern shadow-2xl relative overflow-hidden">

        <!-- Top Nav -->
        <nav class="container mx-auto px-6 py-6 flex justify-between items-center relative z-10">
            <div class="flex items-center gap-3">
                <!-- Simple Logo Placeholder -->
                <div class="w-10 h-10 rounded-full border-2 border-gold flex items-center justify-center bg-slate-800">
                    <span class="font-arabic text-xl text-yellow-500">ف</span>
                </div>
                <div class="text-2xl font-bold tracking-wider">فتویٰ گائیڈ</div>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-reverse space-x-8">
                <a href="#" class="text-slate-300 hover:text-white hover:text-emerald-400 transition">ہوم</a>
                <a href="#" class="text-slate-300 hover:text-white hover:text-emerald-400 transition">فتاویٰ
                    لائبریری</a>
                <a href="#" class="text-slate-300 hover:text-white hover:text-emerald-400 transition">محفوظ فتاویٰ</a>
                <a href="#" class="text-slate-300 hover:text-white hover:text-emerald-400 transition">ہمارے بارے میں</a>
                <a href="#"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-lg font-bold shadow-lg shadow-emerald-900/50 transition transform hover:-translate-y-0.5">📩
                    سوال پوچھیں</a>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-slate-300 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </nav>

        <!-- Hero Content -->
        <div class="container mx-auto text-center mt-12 px-6 relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 text-white leading-tight">
                مستند فتویٰ <span class="text-emerald-400 font-normal mx-2">•</span> ذمہ دار رہنمائی
            </h1>
            <p class="text-lg md:text-xl text-slate-300 mb-10 max-w-2xl mx-auto">
                قرآن و سنت اور فقہ حنفی کی روشنی میں مدلل شرعی رہنمائی
            </p>

            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto relative group">
                <div class="absolute inset-y-0 right-0 flex items-center pr-6 pointer-events-none">
                    <span class="text-xl">🔎</span>
                </div>
                <input type="text" placeholder="اپنا مسئلہ یہاں تلاش کریں..."
                    class="w-full py-5 pr-14 pl-6 rounded-2xl text-slate-800 focus:outline-none focus:ring-4 focus:ring-emerald-500/30 shadow-2xl text-xl bg-white/95 backdrop-blur-sm transition font-ui placeholder:font-ui">
                <button
                    class="absolute inset-y-2 left-2 bg-emerald-600 hover:bg-emerald-500 text-white px-6 rounded-xl transition font-bold">
                    تلاش کریں
                </button>
            </div>

            <div class="mt-8 flex justify-center gap-4 text-sm text-slate-400">
                <span>رجحان میں:</span>
                <a href="#" class="hover:text-emerald-400 underline decoration-slate-500 underline-offset-4">زکوٰۃ
                    کیلکولیٹر</a>
                <a href="#" class="hover:text-emerald-400 underline decoration-slate-500 underline-offset-4">رمضان کے
                    مسائل</a>
            </div>
        </div>
    </header>

    <!-- Category Section -->
    <section class="container mx-auto px-6 -mt-12 mb-20 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Category Card 1 -->
            <a href="#" class="bg-white p-8 rounded-2xl shadow-lg border-t-4 border-emerald-600 card-hover group block">
                <div class="flex justify-between items-start mb-4">
                    <div class="text-3xl text-emerald-700 font-bold group-hover:text-emerald-600 transition">عقائد</div>
                    <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600 group-hover:bg-emerald-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-600 text-lg leading-relaxed">ایمان، عقیدہ اہل سنت، بنیادی اعتقادی مسائل</p>
            </a>

            <!-- Category Card 2 -->
            <a href="#" class="bg-white p-8 rounded-2xl shadow-lg border-t-4 border-emerald-600 card-hover group block">
                <div class="flex justify-between items-start mb-4">
                    <div class="text-3xl text-emerald-700 font-bold group-hover:text-emerald-600 transition">عبادات
                    </div>
                    <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600 group-hover:bg-emerald-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-600 text-lg leading-relaxed">نماز، روزہ، زکوٰۃ، حج و عمرہ</p>
            </a>

            <!-- Category Card 3 -->
            <a href="#" class="bg-white p-8 rounded-2xl shadow-lg border-t-4 border-emerald-600 card-hover group block">
                <div class="flex justify-between items-start mb-4">
                    <div class="text-3xl text-emerald-700 font-bold group-hover:text-emerald-600 transition">معاملات
                    </div>
                    <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600 group-hover:bg-emerald-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-600 text-lg leading-relaxed">خرید و فروخت، تجارت، مالی مسائل</p>
            </a>

            <!-- Category Card 4 -->
            <a href="#" class="bg-white p-8 rounded-2xl shadow-lg border-t-4 border-emerald-600 card-hover group block">
                <div class="flex justify-between items-start mb-4">
                    <div class="text-3xl text-emerald-700 font-bold group-hover:text-emerald-600 transition">اخلاق</div>
                    <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600 group-hover:bg-emerald-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-600 text-lg leading-relaxed">معاشرت، حقوق العباد، آداب</p>
            </a>

            <!-- Category Card 5 -->
            <a href="#" class="bg-white p-8 rounded-2xl shadow-lg border-t-4 border-emerald-600 card-hover group block">
                <div class="flex justify-between items-start mb-4">
                    <div class="text-3xl text-emerald-700 font-bold group-hover:text-emerald-600 transition">تصوف</div>
                    <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600 group-hover:bg-emerald-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                            </path>
                        </svg>
                    </div>
                </div>
                <p class="text-slate-600 text-lg leading-relaxed">ذکر و اذکار، روحانی اصلاح</p>
            </a>

            <!-- See All Categories -->
            <a href="#"
                class="bg-slate-100 p-8 rounded-2xl border-2 border-dashed border-slate-300 hover:border-emerald-500 hover:bg-emerald-50 transition flex items-center justify-center group h-full block">
                <div class="text-center">
                    <span class="text-2xl text-slate-500 group-hover:text-emerald-600 font-bold mb-2 block">مزید
                        دیکھیں</span>
                    <svg class="w-8 h-8 mx-auto text-slate-400 group-hover:text-emerald-500 transition transform group-hover:-translate-x-1"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </div>
            </a>

        </div>
    </section>

    <!-- Recently Added Section -->
    <section class="container mx-auto px-6 mb-24">
        <div class="flex justify-between items-end mb-8 border-b pb-4">
            <h2 class="text-3xl font-bold text-slate-800">حالیہ فتاویٰ</h2>
            <a href="#" class="text-emerald-600 hover:text-emerald-700 font-bold flex items-center gap-1 group">
                سب دیکھیں
                <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Fatwa List Item -->
            <a href="#"
                class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 hover:shadow-md hover:border-emerald-200 transition group block">
                <div class="flex items-center gap-3 mb-3 text-sm font-ui">
                    <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-medium">عبادات</span>
                    <span class="text-slate-400">فتویٰ نمبر: 10452</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-3 group-hover:text-emerald-700 transition leading-snug">
                    سفر میں نماز قصر کی مقدار اور شرائط کیا ہیں؟</h3>
                <p class="text-slate-500 line-clamp-2 leading-relaxed">کسی شخص کے لیے سفر میں نماز قصر کرنے کی مندرجہ
                    ذیل شرائط ہیں، اگر وہ اپنے شہر یا بستی کی حدود سے باہر نکل جائے...</p>
                <div class="mt-4 text-sm text-slate-400 font-ui flex gap-4">
                    <span>📅 12 فروری 2026</span>
                    <span>👁️ 245 مرتبہ دیکھا گیا</span>
                </div>
            </a>

            <!-- Fatwa List Item -->
            <a href="#"
                class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 hover:shadow-md hover:border-emerald-200 transition group block">
                <div class="flex items-center gap-3 mb-3 text-sm font-ui">
                    <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-medium">معاملات</span>
                    <span class="text-slate-400">فتویٰ نمبر: 10451</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-3 group-hover:text-emerald-700 transition leading-snug">
                    ڈیجیٹل کرنسی (کرپٹو) کی خرید و فروخت کا شرعی حکم</h3>
                <p class="text-slate-500 line-clamp-2 leading-relaxed">ڈیجیٹل کرنسی (بٹ کوائن وغیرہ) چونکہ کوئی مادی
                    وجود نہیں رکھتی اور نہ ہی کسی حکومت کی طرف سے اس کی پشت پناہی حاصل ہے...</p>
                <div class="mt-4 text-sm text-slate-400 font-ui flex gap-4">
                    <span>📅 10 فروری 2026</span>
                    <span>👁️ 890 مرتبہ دیکھا گیا</span>
                </div>
            </a>
        </div>
    </section>

    <!-- Trust Statement & Support Section -->
    <section class="bg-white py-16 border-y border-slate-200">
        <div class="container mx-auto px-6 text-center max-w-4xl">
            <h2 class="text-3xl font-bold text-slate-800 mb-6">مستند اور معتبر شرعی رہنمائی</h2>
            <p class="text-xl text-slate-600 leading-relaxed mb-8">
                ہماری ویب سائٹ پر موجود تمام فتاویٰ دارالافتاء دارالعلوم محمدیہ کے مستند مفتیانِ کرام کی زیرِ نگرانی اور
                <strong class="text-emerald-700">مفتی محمد الیاس</strong> صاحب کی حتمی تصدیق کے بعد شائع کیے جاتے ہیں۔
                ہمارا مقصد امتِ مسلمہ تک خالص دین پہنچانا ہے۔
            </p>
            <div class="flex justify-center gap-4">
                <a href="#"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3 rounded-lg font-bold shadow-lg transition">ابھی
                    سوال پوچھیں</a>
                <a href="#"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-8 py-3 rounded-lg font-bold transition border border-slate-300">تصدیق
                    کا طریقہِ کار</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="primary-bg text-slate-300 py-12 border-t-4 border-gold mt-auto">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-12 text-center md:text-right">

            <div class="md:text-right">
                <div class="text-2xl font-bold text-white mb-4">فتویٰ گائیڈ</div>
                <p class="text-slate-400 mb-4 leading-relaxed">دارالافتاء دارالعلوم محمدیہ کی آفیشل ویب سائٹ جہاں آپ
                    قرآن وسنت کی روشنی میں اپنے مسائل کا حل جان سکتے ہیں۔</p>
                <div class="font-ui text-sm text-slate-500">
                    © 2026 دارالافتاء دارالعلوم محمدیہ. All rights reserved.
                </div>
            </div>

            <div class="md:text-right">
                <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-700 pb-2 inline-block">اہم روابط</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="hover:text-emerald-400 transition">فتاویٰ کی فہرست</a></li>
                    <li><a href="#" class="hover:text-emerald-400 transition">نیا سوال پوچھیں</a></li>
                    <li><a href="#" class="hover:text-emerald-400 transition">اکثر پوچھے گئے سوالات (FAQ)</a></li>
                    <li><a href="#" class="hover:text-emerald-400 transition">رازداری کی پالیسی (Privacy Policy)</a>
                    </li>
                </ul>
            </div>

            <div class="md:text-right">
                <h3 class="text-lg font-bold text-white mb-4 border-b border-slate-700 pb-2 inline-block">رابطہ کریں
                </h3>
                <ul class="space-y-3">
                    <li class="flex items-center gap-2 md:justify-start justify-center">
                        <span>📍</span>
                        <span>حضرو، اٹک، پاکستان</span>
                    </li>
                    <li class="flex items-center gap-2 md:justify-start justify-center">
                        <span>👤</span>
                        <span>زیرِ نگرانی: مفتی محمد الیاس</span>
                    </li>
                    <li class="flex items-center gap-2 md:justify-start justify-center font-ui text-sm mt-4">
                        <a href="/admin/login" class="text-slate-500 hover:text-emerald-400 transition">Admin Login</a>
                    </li>
                </ul>
            </div>

        </div>
    </footer>

</body>

</html>
