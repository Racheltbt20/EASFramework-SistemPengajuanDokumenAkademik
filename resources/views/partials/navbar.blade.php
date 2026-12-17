<nav class="bg-white border-b border-slate-200 shadow-sm relative">
    <div class="max-w-5xl mx-auto px-8 py-3 grid grid-cols-3 items-center">

        <span class="font-bold text-slate-800 justify-self-start">Sistem Pengajuan Surat Akademik</span>

        <div class="flex items-center gap-2 justify-self-center">
            <a href="{{ route('dashboard') }}"
            class="px-3 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('dashboard') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                Dashboard
            </a>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('students.index') }}"
                class="px-3 py-2 rounded-lg text-sm font-medium transition
                        {{ request()->routeIs('students.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    Data Mahasiswa
                </a>
                <a href="{{ route('jenis-surat.index') }}"
                class="px-3 py-2 rounded-lg text-sm font-medium transition
                        {{ request()->routeIs('jenis-surat.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    Jenis Surat
                </a>
            @endif

            <a href="{{ route('pengajuan-surat.index') }}"
            class="px-3 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('pengajuan-surat.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                {{ auth()->user()->role === 'admin' ? 'Pengajuan Surat' : 'Ajukan Surat' }}
            </a>
        </div>

        <div class="relative justify-self-end">
            <button
                onclick="document.getElementById('user-menu').classList.toggle('hidden'); document.getElementById('chevron').classList.toggle('rotate-180')"
                class="flex items-center gap-2 text-sm text-slate-700 hover:bg-slate-100 px-3 py-1.5 rounded-lg transition"
            >
                <span>{{ auth()->user()->name }}</span>
                <svg id="chevron" class="w-4 h-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="user-menu" class="hidden absolute right-0 mt-2 w-40 bg-white border border-slate-200 rounded-xl shadow-lg py-1 z-50">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 rounded-lg transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>