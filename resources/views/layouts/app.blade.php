<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Talangin</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/talangin-logo.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/talangin-logo.webp') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 antialiased">
    <div id="app-shell" class="app-shell min-h-screen lg:grid">
        <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>
        <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-all duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
            <div class="flex h-20 items-center justify-between border-b border-slate-100 px-5">
                <a href="{{ route('dashboard') }}" class="sidebar-brand flex items-center gap-3" aria-label="Talangin beranda">
                    <img src="{{ asset('images/talangin-logo.webp') }}" alt="" width="768" height="768" class="h-10 w-10 shrink-0 rounded-xl object-cover">
                    <span class="sidebar-copy">
                        <span class="block text-lg font-extrabold tracking-tight text-slate-950">talangin</span>
                        <span class="block text-[11px] text-slate-500">Biar urusan uang tetap enak</span>
                    </span>
                </a>
                <button id="sidebar-collapse" type="button" class="hidden rounded-lg p-2 text-slate-500 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-700/30 lg:flex" aria-label="Ciutkan sidebar" aria-controls="app-sidebar" aria-expanded="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14 5 7 12l7 7M8 12h12"/></svg>
                </button>
                <button id="sidebar-close" type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Tutup menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <div class="px-4 pt-7">
                <p class="px-3 text-[10px] font-bold uppercase tracking-[.16em] text-slate-400">Menu utama</p>
                <nav class="mt-3 space-y-1" aria-label="Navigasi utama">
                    <a href="{{ route('dashboard') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition',
                        'bg-emerald-50 font-semibold text-emerald-900' => request()->routeIs('dashboard'),
                        'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-950' => ! request()->routeIs('dashboard'),
                    ])>
                        <svg @class(['h-5 w-5', 'text-emerald-700' => request()->routeIs('dashboard'), 'text-slate-400' => ! request()->routeIs('dashboard')]) viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                        <span class="sidebar-copy">Dashboard</span>
                    </a>
                    <a href="{{ route('transactions.unpaid') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition',
                        'bg-emerald-50 font-semibold text-emerald-900' => request()->routeIs('transactions.unpaid'),
                        'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-950' => ! request()->routeIs('transactions.unpaid'),
                    ])>
                        <svg @class(['h-5 w-5', 'text-emerald-700' => request()->routeIs('transactions.unpaid'), 'text-slate-400' => ! request()->routeIs('transactions.unpaid')]) viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/></svg>
                        <span class="sidebar-copy">Belum Lunas</span>
                        @if ($unpaidCount > 0)
                            <span class="sidebar-copy ml-auto rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-600">{{ $unpaidCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('transactions.history') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition',
                        'bg-emerald-50 font-semibold text-emerald-900' => request()->routeIs('transactions.history'),
                        'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-950' => ! request()->routeIs('transactions.history'),
                    ])>
                        <svg @class(['h-5 w-5', 'text-emerald-700' => request()->routeIs('transactions.history'), 'text-slate-400' => ! request()->routeIs('transactions.history')]) viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m5 12 4 4L19 6"/><circle cx="12" cy="12" r="9"/></svg>
                        <span class="sidebar-copy">Riwayat Lunas</span>
                    </a>
                    <button id="chat-menu-toggle" type="button" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-emerald-700/30" aria-label="Buka Asisten AI" aria-controls="chat-panel" aria-expanded="false" title="Asisten AI">
                        <svg class="h-5 w-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.64 5.64l2.12 2.12m8.48 8.48 2.12 2.12m0-12.72-2.12 2.12m-8.48 8.48-2.12 2.12"/><circle cx="12" cy="12" r="4.5"/></svg>
                        <span class="sidebar-copy">Asisten AI</span>
                    </button>
                </nav>
            </div>

            <div class="mt-8 px-4">
                <a href="{{ route('transactions.unpaid') }}#catat-transaksi" title="Catat transaksi" class="sidebar-action flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-800 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-emerald-700/20">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    <span class="sidebar-copy">Catat transaksi</span>
                </a>
            </div>

            <div class="mt-auto border-t border-slate-100 p-4">
                <div class="sidebar-profile flex items-center gap-3 rounded-2xl bg-slate-50 p-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-800" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-3.5 7-10V5l-7-2-7 2v6c0 6.5 7 10 7 10Z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div class="sidebar-copy min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-800">Ruang pribadimu</p>
                        <p class="truncate text-xs text-slate-500">Catatan uang yang lebih rapi</p>
                    </div>
                    <span class="ml-auto h-2 w-2 rounded-full bg-emerald-500" aria-label="Aktif"></span>
                </div>
            </div>
        </aside>

        <div class="min-w-0">
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur lg:static">
                <div class="flex h-16 items-center justify-between px-4 sm:px-7 lg:h-20 lg:px-9">
                    <div class="flex items-center gap-3">
                        <button id="sidebar-open" type="button" class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden" aria-label="Buka menu" aria-controls="app-sidebar" aria-expanded="false">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                        </button>
                        <img src="{{ asset('images/talangin-logo.webp') }}" alt="" width="768" height="768" class="h-9 w-9 shrink-0 rounded-lg object-cover sm:h-10 sm:w-10">
                        <div>
                            <p class="hidden text-xs font-medium text-slate-400 sm:block">{{ now()->translatedFormat('l, d F Y') }}</p>
                            <h1 class="text-lg font-bold tracking-tight text-slate-950 sm:mt-0.5 sm:text-xl">@yield('page_heading', 'Dashboard')</h1>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-[10px] font-bold tracking-wide text-emerald-800 sm:text-xs">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        RUANG PRIBADI
                    </span>
                </div>
            </header>

            <main class="mx-auto max-w-6xl px-4 py-6 sm:px-7 sm:py-8 lg:px-9 lg:py-9">
                @if (session('success'))
                    <div role="status" class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                        {{ session('success') }}
                    </div>
                @endif
                @yield('content')
                <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-400">Talangin · Catatan kecil, pertemanan tetap baik.</footer>
            </main>
        </div>

        <div id="chat-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm" aria-hidden="true"></div>
        <aside id="chat-panel" class="fixed inset-y-0 right-0 z-50 hidden w-full max-w-md flex-col border-l border-slate-200 bg-white shadow-2xl">
            <header class="flex h-20 shrink-0 items-center justify-between border-b border-slate-100 px-5">
                <div class="flex items-center gap-3">
                    <span class="relative flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-800 text-lg text-white">✦<span class="absolute -right-0.5 -top-0.5 h-3 w-3 rounded-full border-2 border-white bg-emerald-400"></span></span>
                    <div>
                        <h2 class="text-sm font-bold text-slate-950">Teman ngobrol</h2>
                        <p class="mt-0.5 text-[11px] text-slate-500">Asisten AI Talangin</p>
                    </div>
                </div>
                <button id="chat-close" type="button" class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100" aria-label="Tutup chat">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </header>
            <div id="chat-messages" class="flex min-h-0 flex-1 flex-col gap-3 overflow-y-auto bg-slate-50/70 p-4 sm:p-5" aria-live="polite">
                <div class="mb-2 rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm">
                    <p class="text-sm font-semibold text-slate-800">Hai, aku siap bantu! 👋</p>
                    <p class="mt-2 text-xs leading-5 text-slate-500">Coba catat transaksi seperti “Rani pinjam Rp50.000 untuk makan siang”, atau tanya “siapa yang belum bayar?”</p>
                </div>
            </div>
            <div class="shrink-0 border-t border-slate-100 bg-white p-4">
                <p id="chat-error" class="mb-2 hidden rounded-xl bg-rose-50 px-3 py-2 text-xs text-rose-700" role="alert"></p>
                <form id="chat-form" action="{{ route('chat') }}" method="POST" class="flex items-end gap-2">
                    @csrf
                    <label class="sr-only" for="chat-message">Pesan untuk Teman ngobrol Talangin</label>
                    <textarea id="chat-message" name="message" required maxlength="2000" rows="1" placeholder="Tulis pesanmu..." class="max-h-28 min-h-11 flex-1 resize-none rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-600/10"></textarea>
                    <button id="chat-submit" type="submit" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-800 text-white transition hover:bg-emerald-900 disabled:cursor-wait disabled:opacity-60" aria-label="Kirim pesan">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m21 3-7.5 18-3.4-7.1L3 10.5 21 3Z"/><path d="M10.1 13.9 21 3"/></svg>
                    </button>
                </form>
                <p class="mt-2 text-center text-[10px] text-slate-400">AI bisa keliru. Periksa kembali catatan transaksimu.</p>
            </div>
        </aside>
    </div>

    <button id="chat-open" type="button" class="fixed bottom-5 right-5 z-30 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-800 text-white shadow-lg shadow-emerald-950/20 transition hover:scale-105 hover:bg-emerald-900 focus:outline-none focus:ring-4 focus:ring-emerald-700/30" aria-label="Buka Teman ngobrol AI" title="Buka Teman ngobrol AI" aria-controls="chat-panel" aria-expanded="false">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-8 7.5 8.7 8.7 0 0 1-3.5-.7L4 20l1.2-3.3A7.3 7.3 0 0 1 4 12.5 7.5 7.5 0 0 1 12 5a7.5 7.5 0 0 1 8 6.5Z"/></svg>
    </button>

    @stack('scripts')
    <script>
        (() => {
            const sidebar = document.getElementById('app-sidebar');
            const sidebarBackdrop = document.getElementById('sidebar-backdrop');
            const sidebarOpen = document.getElementById('sidebar-open');
            const sidebarClose = document.getElementById('sidebar-close');
            const sidebarCollapse = document.getElementById('sidebar-collapse');
            const chatMenuToggle = document.getElementById('chat-menu-toggle');
            const chatPanel = document.getElementById('chat-panel');
            const chatBackdrop = document.getElementById('chat-backdrop');
            const chatOpen = document.getElementById('chat-open');
            const chatClose = document.getElementById('chat-close');
            const form = document.getElementById('chat-form');
            const input = document.getElementById('chat-message');
            const messages = document.getElementById('chat-messages');
            const error = document.getElementById('chat-error');
            const submit = document.getElementById('chat-submit');

            const setSidebarOpen = (open) => {
                sidebar.classList.toggle('-translate-x-full', !open);
                sidebarBackdrop.classList.toggle('hidden', !open);
                sidebarOpen.setAttribute('aria-expanded', String(open));
            };
            const setChatOpen = (open) => {
                chatPanel.classList.toggle('hidden', !open);
                chatBackdrop.classList.toggle('hidden', !open);
                chatOpen.setAttribute('aria-expanded', String(open));
                chatMenuToggle.setAttribute('aria-label', open ? 'Tutup Asisten AI' : 'Buka Asisten AI');
                chatMenuToggle.setAttribute('aria-expanded', String(open));
                chatMenuToggle.classList.toggle('bg-emerald-50', open);
                chatMenuToggle.classList.toggle('font-semibold', open);
                chatMenuToggle.classList.toggle('text-emerald-900', open);
                chatMenuToggle.querySelector('svg').classList.toggle('text-emerald-700', open);
                chatMenuToggle.querySelector('svg').classList.toggle('text-slate-400', !open);
                if (open) input.focus();
            };
            const setSidebarCollapsed = (collapsed) => {
                document.getElementById('app-shell').classList.toggle('sidebar-collapsed', collapsed);
                sidebarCollapse.setAttribute('aria-expanded', String(!collapsed));
                sidebarCollapse.setAttribute('aria-label', collapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar');
                sidebarCollapse.title = collapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar';
            };

            sidebarOpen.addEventListener('click', () => setSidebarOpen(true));
            sidebarClose.addEventListener('click', () => setSidebarOpen(false));
            sidebarBackdrop.addEventListener('click', () => setSidebarOpen(false));
            sidebarCollapse.addEventListener('click', () => {
                setSidebarCollapsed(!document.getElementById('app-shell').classList.contains('sidebar-collapsed'));
            });
            sidebar.querySelectorAll('nav a, a[href$="#catat-transaksi"]').forEach((link) => {
                link.addEventListener('click', () => setSidebarOpen(false));
            });
            chatOpen.addEventListener('click', () => setChatOpen(true));
            chatMenuToggle.addEventListener('click', () => setChatOpen(chatPanel.classList.contains('hidden')));
            chatClose.addEventListener('click', () => setChatOpen(false));
            chatBackdrop.addEventListener('click', () => setChatOpen(false));

            if (window.location.hash === '#catat-transaksi') {
                const transactionDetails = document.querySelector('#catat-transaksi details');
                if (transactionDetails) transactionDetails.open = true;
            }

            const addMessage = (text, isUser) => {
                const bubble = document.createElement('p');
                bubble.className = `max-w-[88%] whitespace-pre-line rounded-2xl px-4 py-3 text-sm leading-6 ${isUser ? 'self-end rounded-br-md bg-emerald-800 text-white' : 'self-start rounded-bl-md border border-slate-100 bg-white text-slate-700 shadow-sm'}`;
                bubble.textContent = text;
                messages.appendChild(bubble);
                messages.scrollTop = messages.scrollHeight;
            };

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const text = input.value.trim();
                if (!text) return;

                addMessage(text, true);
                input.value = '';
                error.textContent = '';
                error.classList.add('hidden');
                submit.disabled = true;

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ message: text }),
                    });
                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Maaf, pesanmu belum terkirim. Coba lagi, ya.');
                    }

                    addMessage(data.message, false);
                    if (data.refresh) {
                        window.setTimeout(() => window.location.reload(), 1200);
                    }
                } catch (exception) {
                    error.textContent = exception.message || 'Koneksi bermasalah. Coba lagi sebentar, ya.';
                    error.classList.remove('hidden');
                } finally {
                    submit.disabled = false;
                    input.focus();
                }
            });

            input.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    form.requestSubmit();
                }
            });
        })();
    </script>
</body>
</html>
