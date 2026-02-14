<!-- Sidebar Navigation -->
<aside
    class="w-64 border-r border-slate-200 dark:border-slate-800 flex flex-col bg-white dark:bg-background-dark sticky top-0 h-screen">
    <div class="p-6 flex items-center gap-3">
    </div>
    <nav class="flex-1 px-4 space-y-1 flex flex-col gap-3">
        <div class="size-10 bg-primary rounded-lg flex items-center justify-center text-white">
            <span class="material-symbols-outlined">
                school
            </span>
        </div>
        <a href="{{ route('article.index') }}">
            <div
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ Route::is('article.*') || Route::is('index') ? 'bg-primary/10 text-primary' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                {{-- <span class="material-symbols-outlined">dashboard</span> --}}
                <p class="text-sm font-medium">Articles</p>
            </div>
        </a>
        <a href="{{ route('index.archive') }}">
            <div
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ Route::is('index.archive') ? 'bg-primary/10 text-primary' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                {{-- <span class="material-symbols-outlined">dashboard</span> --}}
                <p class="text-sm font-medium">Articles archive</p>
            </div>
        </a>
        <a href="{{ route('categorie.index') }}">
            <div
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg  transition-colors {{ Route::is('categorie.*') ? 'bg-primary/10 text-primary' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                {{-- <span class="material-symbols-outlined">
                    group
                </span> --}}
                <p class="text-sm font-medium">Categorie</p>
            </div>
        </a>
    </nav>
</aside>
