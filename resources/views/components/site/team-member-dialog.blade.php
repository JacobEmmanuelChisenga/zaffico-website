<dialog id="member-dialog" class="m-auto w-[calc(100%-2rem)] max-w-2xl rounded-3xl bg-white p-0 text-stone-700 shadow-2xl backdrop:bg-brand-green-900/60 open:flex"
    aria-labelledby="member-dialog-name">
    <div class="grid max-h-[85vh] overflow-hidden md:grid-cols-[14rem_1fr]">
        <div id="member-dialog-photo" class="aspect-square bg-brand-green-50 md:aspect-auto md:min-h-full"></div>
        <div class="relative overflow-y-auto p-6 sm:p-8">
            <button type="button" class="absolute top-4 right-4 rounded-full p-2 text-stone-500 hover:bg-stone-100 hover:text-stone-800"
                data-member-close aria-label="Close biography">
                <x-site.icon name="close" class="size-5" />
            </button>
            <div id="member-dialog-name"></div>
            <div id="member-dialog-position"></div>
            <div id="member-dialog-text"></div>
        </div>
    </div>
</dialog>