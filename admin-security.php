<!DOCTYPE html>
<html lang="ur" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سیکیورٹی ڈائجسٹ - فتویٰ گائیڈ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Nastaliq+Urdu:wght@400;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #0f172a;
            --secondary: #0b7a4b;
            --bg-light: #f1f5f9;
            --text-main: #1e293b;
        }

        body {
            font-family: 'Noto Nastaliq Urdu', serif;
            background-color: var(--bg-light);
            color: var(--text-main);
        }

        .font-ui {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="flex min-h-screen antialiased bg-slate-50">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden md:flex shrink-0">
        <div class="h-20 flex items-center px-6 border-b border-slate-800 bg-slate-950">
            <div class="text-xl font-bold text-white tracking-wider flex items-center gap-3">
                <div
                    class="w-8 h-8 rounded-full bg-emerald-600 flex items-center justify-center text-sm font-ui border border-emerald-400 text-emerald-50">
                    ف</div>
                فتویٰ گائیڈ
            </div>
        </div>

        <nav class="flex-1 px-4 py-8 space-y-2">
            <a href="admin-dashboard.html"
                class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 rounded-lg transition text-slate-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                    </path>
                </svg>
                ڈیش بورڈ
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                موصولہ سوالات
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                    </path>
                </svg>
                منظوری کے منتظر
            </a>

            <a href="#"
                class="flex items-center gap-3 px-4 py-3 bg-red-900/40 text-red-500 rounded-lg transition font-bold shadow-sm border border-red-800/50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                    </path>
                </svg>
                سیکیورٹی ڈائجسٹ
            </a>
        </nav>
    </aside>

    <!-- Main View -->
    <main class="flex-1 flex flex-col min-w-0">

        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8">
            <h1 class="text-2xl font-bold text-slate-800">سیکیورٹی اور خطرات کی رپورٹ</h1>
            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-bold font-ui">
                1 Active Alert
            </span>
        </header>

        <div class="p-8 flex-1 overflow-auto">

            <!-- Warning Alert -->
            <div class="bg-red-50 border-r-4 border-red-500 p-6 rounded-lg mb-8 shadow-sm flex gap-4">
                <div class="text-red-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-red-800 mb-1">مشکوک لاگ ان کوششیں (Suspicious Login Attempts)</h3>
                    <p class="text-red-700/80 text-sm">پچھلے 24 گھنٹوں میں 45 ناکام لاگ ان کوششیں ایک ہی IP ایڈریس
                        (192.168.1.45) سے نوٹ کی گئی ہیں۔</p>
                    <button
                        class="mt-3 bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-1.5 px-4 rounded transition">IP
                        بلاک کریں</button>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 font-ui text-left" dir="ltr">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="text-slate-500 text-sm mb-1">Failed Logins (24h)</div>
                    <div class="text-3xl font-bold text-slate-800">48</div>
                    <div class="mt-2 h-1 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-500 w-[60%]"></div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="text-slate-500 text-sm mb-1">Blocked IPs</div>
                    <div class="text-3xl font-bold text-slate-800">12</div>
                    <div class="mt-2 h-1 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 w-[20%]"></div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="text-slate-500 text-sm mb-1">Rate Limit Hits (Spam)</div>
                    <div class="text-3xl font-bold text-slate-800">156</div>
                    <div class="mt-2 h-1 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-red-500 w-[85%]"></div>
                    </div>
                </div>
            </div>

            <!-- Audit Log Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <h3 class="font-bold text-slate-800">سسٹم لاگز (Recent Audit Logs)</h3>
                </div>
                <div class="overflow-x-auto" dir="ltr">
                    <table class="w-full text-left font-ui text-sm">
                        <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 font-medium">Timestamp</th>
                                <th class="px-6 py-3 font-medium">Event</th>
                                <th class="px-6 py-3 font-medium">User/IP</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-600">
                            <tr class="hover:bg-slate-50 cursor-pointer">
                                <td class="px-6 py-4">2026-02-25 10:45:12</td>
                                <td class="px-6 py-4 font-bold text-slate-800">Failed Admin Login</td>
                                <td class="px-6 py-4">192.168.1.45</td>
                                <td class="px-6 py-4"><span
                                        class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">Failed</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 cursor-pointer">
                                <td class="px-6 py-4">2026-02-25 09:12:05</td>
                                <td class="px-6 py-4 font-bold text-slate-800">Fatwa #10452 Approved</td>
                                <td class="px-6 py-4 text-emerald-600">mufti_ilyas</td>
                                <td class="px-6 py-4"><span
                                        class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded text-xs font-bold">Success</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 cursor-pointer">
                                <td class="px-6 py-4">2026-02-25 08:30:22</td>
                                <td class="px-6 py-4 font-bold text-slate-800">New Database Backup</td>
                                <td class="px-6 py-4 text-slate-400">System (Cron)</td>
                                <td class="px-6 py-4"><span
                                        class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded text-xs font-bold">Success</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 cursor-pointer items-center">
                                <td class="px-6 py-4">2026-02-25 02:15:00</td>
                                <td class="px-6 py-4 font-bold text-slate-800">Rate Limit Exceeded (Form Submit)</td>
                                <td class="px-6 py-4">45.22.10.99</td>
                                <td class="px-6 py-4"><span
                                        class="bg-amber-100 text-amber-700 px-2 py-1 rounded text-xs font-bold">Warning</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

</body>

</html>