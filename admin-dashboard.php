<!DOCTYPE html>
<html lang="ur" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ایڈمن پینل - فتویٰ گائیڈ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Noto Nastaliq Urdu', serif; background-color: #f1f5f9; }
        .sidebar { background-color: #0f172a; }
        .stat-card { background: white; border-right: 4px solid #0b7a4b; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        /* خودکار گرافک بار */
        .chart-bar { height: 8px; border-radius: 4px; background: #e2e8f0; position: relative; overflow: hidden; }
        .chart-fill { position: absolute; height: 100%; background: #0b7a4b; border-radius: 4px; }
    </style>
</head>
<body class="flex min-h-screen">

    <aside class="sidebar w-64 text-white hidden md:block">
        <div class="p-6 text-center border-b border-slate-700">
            <h2 class="text-xl font-bold text-emerald-400">فتویٰ گائیڈ</h2>
            <p class="text-xs opacity-60">ایڈمن کنٹرول</p>
        </div>
        <nav class="p-4 space-y-2">
            <a href="<?= APP_URL ?>/admin/dashboard" class="block p-3 bg-emerald-700 rounded-lg">ڈیش بورڈ</a>
            <a href="<?= APP_URL ?>/" class="block p-3 hover:bg-slate-800 rounded-lg">ویب سائٹ دیکھیں</a>
            <a href="<?= APP_URL ?>/admin/security" class="block p-3 hover:bg-slate-800 rounded-lg">سیکیورٹی رپورٹ</a>
            <hr class="border-slate-700 my-4">
            <p class="text-xs text-slate-500 px-3">انتظامیہ</p>
            <a href="#" class="block p-3 hover:bg-slate-800 rounded-lg">نئے سوالات (5)</a>
            <a href="#" class="block p-3 hover:bg-slate-800 rounded-lg">جاری کردہ فتاویٰ</a>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">خوش آمدید، مفتی محمد الیاس صاحب</h1>
                <p class="text-slate-500">دارالافتاء دارالعلوم محمدیہ، حضرو</p>
            </div>
            <div class="flex items-center space-x-reverse space-x-4">
                <span class="bg-emerald-100 text-emerald-800 px-4 py-1 rounded-full text-sm font-bold">آن لائن</span>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="stat-card p-6 shadow-sm rounded-xl">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-slate-500">کل فتاویٰ</span>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0b7a4b" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                </div>
                <div class="text-3xl font-bold text-slate-800">1,240</div>
            </div>

            <div class="stat-card p-6 shadow-sm rounded-xl" style="border-right-color: #c8a34a;">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-slate-500">زیرِ التواء</span>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#c8a34a" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                </div>
                <div class="text-3xl font-bold text-slate-800">14</div>
            </div>

            <div class="stat-card p-6 shadow-sm rounded-xl">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-slate-500">آج کے سوالات</span>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0b7a4b" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                </div>
                <div class="text-3xl font-bold text-slate-800">08</div>
            </div>

            <div class="stat-card p-6 shadow-sm rounded-xl" style="border-right-color: #0f172a;">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-slate-500">کل ویوز (Views)</span>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0f172a" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </div>
                <div class="text-3xl font-bold text-slate-800">45.2K</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-10">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="font-bold text-lg">حالیہ موصول ہونے والے سوالات</h3>
                <button class="text-emerald-700 text-sm font-bold">تمام دیکھیں</button>
            </div>
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm">
                        <th class="p-4">سائل کا نام</th>
                        <th class="p-4">زمرہ</th>
                        <th class="p-4">سوال کا خلاصہ</th>
                        <th class="p-4">ایکشن</th>
                    </tr>
                </thead>
                <tbody class="text-slate-700">
                    <tr class="border-b hover:bg-slate-50">
                        <td class="p-4 font-bold">عبداللہ خان</td>
                        <td class="p-4">معاملات</td>
                        <td class="p-4">آن لائن تجارت پر زکوٰۃ کا حکم...</td>
                        <td class="p-4">
                            <button class="bg-emerald-600 text-white px-3 py-1 rounded text-xs">AI ڈرافٹ بنائیں</button>
                        </td>
                    </tr>
                    <tr class="border-b hover:bg-slate-50">
                        <td class="p-4 font-bold">زید احمد</td>
                        <td class="p-4">عبادات</td>
                        <td class="p-4">سفر کے دوران نمازِ قصر...</td>
                        <td class="p-4">
                            <button class="bg-emerald-600 text-white px-3 py-1 rounded text-xs">AI ڈرافٹ بنائیں</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm">
                <h4 class="font-bold mb-6">سب سے زیادہ پوچھے گئے مسائل</h4>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-sm mb-1"><span>عبادات</span><span>70%</span></div>
                        <div class="chart-bar"><div class="chart-fill" style="width: 70%;"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-1"><span>جدید مسائل</span><span>45%</span></div>
                        <div class="chart-bar"><div class="chart-fill" style="width: 45%; background: #c8a34a;"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-1"><span>معاملات</span><span>30%</span></div>
                        <div class="chart-bar"><div class="chart-fill" style="width: 30%; background: #0f172a;"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
