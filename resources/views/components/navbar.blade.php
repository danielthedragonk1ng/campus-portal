<nav class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md rounded-b-lg">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-4">
                <!-- small logo / mark -->
                <div class="flex items-center justify-center w-10 h-10 rounded-full bg-white/10 ring-1 ring-white/10">
                    <span class="font-bold text-sm">CP</span>
                </div>
                <div class="hidden sm:block">
                    <h1 class="font-semibold text-lg">CampusPortal</h1>
                    <p class="text-xs text-white/80">Electrical Engineering</p>
                </div>
            </div>

            <div class="flex-1 px-4">
                <!-- search (decorative) -->
                <div class="hidden md:flex items-center max-w-md mx-auto bg-white/10 backdrop-blur-sm rounded-full px-3 py-1">
                    <svg class="w-4 h-4 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"></path></svg>
                    <input type="text" placeholder="Cari mata kuliah, kegiatan..." class="ml-2 bg-transparent placeholder-white/70 w-full text-sm text-white outline-none" />
                </div>
            </div>

            <ul class="flex items-center gap-4">
                <li>
                    <a href="/" class="px-3 py-1 rounded-full transition ring-1 ring-white/20"
                        @if(Request::is('/'))
                            style="background-color:rgba(255,255,255,0.15);box-shadow:0 0 0 2px #fff2;"
                        @endif
                    >Home</a>
                </li>
                <li>
                    <a href="/about" class="px-3 py-1 rounded-full transition ring-1 ring-white/20"
                        @if(Request::is('about'))
                            style="background-color:rgba(255,255,255,0.15);box-shadow:0 0 0 2px #fff2;"
                        @endif
                    >About</a>
                </li>
                <li>
                    <a href="/dashboard" class="px-3 py-1 rounded-full transition ring-1 ring-white/20"
                        @if(Request::is('dashboard'))
                            style="background-color:rgba(255,255,255,0.15);box-shadow:0 0 0 2px #fff2;"
                        @endif
                    >Dashboard</a>
                </li>

                <!-- dark mode toggle (kept functionality) -->
                <li>
                    <button id="toggleDarkMode" aria-label="Toggle dark mode" title="Toggle dark mode" 
                        class="flex items-center justify-center w-10 h-10 rounded-full bg-white text-blue-600 text-sm font-semibold shadow-sm hover:brightness-95 transition">
                        🌙
                    </button>
                </li>

                <!-- profile avatar placeholder -->
                <li>
                    <div class="w-9 h-9 rounded-full bg-white/20 ring-1 ring-white/10 flex items-center justify-center text-sm">F</div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('toggleDarkMode');

    const applyTheme = (isDark) => {
        document.documentElement.classList.toggle('dark', isDark);
        btn.textContent = isDark ? '☀️' : '🌙';
        localStorage.theme = isDark ? 'dark' : 'light';
    };

    // Terapkan tema sesuai preferensi saat ini
    applyTheme(document.documentElement.classList.contains('dark'));

    // Toggle saat tombol diklik
    btn.addEventListener('click', () => {
        const isDark = !document.documentElement.classList.contains('dark');
        applyTheme(isDark);
    });
});
</script>

