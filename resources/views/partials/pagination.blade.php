<div class="mt-4 w-full flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
    <div id="pagination-info"></div>
    <div class="flex items-center gap-2 ml-auto">
        <button type="button" id="page-prev" class="size-9 rounded-md border border-slate-300 bg-white hover:bg-slate-100 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">&lsaquo;</button>
        <input type="text" id="page-input" inputmode="numeric" pattern="[0-9]*" class="w-16 h-9 rounded-md border border-slate-300 bg-white text-center focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15">
        <span>dari <span id="page-total">1</span></span>
        <button type="button" id="page-next" class="size-9 rounded-md border border-slate-300 bg-white hover:bg-slate-100 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">&rsaquo;</button>
    </div>
</div>