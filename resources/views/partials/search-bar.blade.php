<form id="search-form" class="mb-4 flex gap-2">
    <input
        type="text"
        id="search-input"
        placeholder="Cari nama atau NPM..."
        class="flex-1 border border-slate-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500"
    >

    <x-button type="submit" variant="primary">
        Cari
    </x-button>

    <x-button type="button" id="search-reset" variant="secondary" class="hidden">
        Reset
    </x-button>
</form>