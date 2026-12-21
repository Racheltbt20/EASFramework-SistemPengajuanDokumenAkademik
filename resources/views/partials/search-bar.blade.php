<form id="search-form" class="flex flex-wrap items-center gap-2 mb-5 text-sm">
    <input type="text" id="search-input" placeholder="{{ $placeholder ?? 'Cari nama atau NPM...' }}" class="w-full sm:w-72 h-10 px-3 border border-slate-300 rounded-md bg-white focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15">
    <button type="submit" class="h-10 px-5 rounded-md bg-slate-800 hover:bg-slate-700 text-white font-medium cursor-pointer transition">Cari</button>
    <button type="button" id="search-reset" class="h-10 px-4 rounded-md border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 cursor-pointer transition">Reset</button>
</form>