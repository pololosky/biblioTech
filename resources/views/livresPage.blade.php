<x-layouts.app.navBar :title="$title ?? null">
    <main>
        {{-- le hero section --}}
        <section class="py-16 px-4 bg-amber-600">
            <div class="container mx-auto text-center space-y-4">
                <h1 class="text-5xl font-bold text-white mb-4">Notre bibliothèque</h1>
                <p class="text-xl text-white/90 max-w-2xl mx-auto">
                    Découvrez tous nos livres disponibles
                </p>
            </div>
        </section>

        {{--  --}}
        <section class="sticky top-16 z-40 bg-white/95 backdrop-blur border-b py-4 px-4">
            <div class="container mx-auto">
                <div class="w-full flex md:flex-row gap-4">
                    {{-- search --}}
                    <div class="relative flex-1">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input 
                            type="search"
                            placeholder="Rechercher par titre, auteur ou description..."
                            class="w-full pl-10 pr-4 py-2 bg-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-gray-500"
                        />
                    </div>

                    {{-- Category Filter --}}
                    <div class="w-1/5">
                        <div class="flex items-center px-3 py-2 bg-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-gray-400">
                            <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                            <select class="w-full rounded-xl outline-none">
                                <option value="">Catégorie</option>
                                <option value="all">Toutes les catégories</option>
                                {{-- Ajoutez d'autres options ici --}}
                            </select>
                        </div>
                    </div>

                    {{-- Sort --}}
                    <div class="w-1/5">
                        <div class="flex items-center px-3 py-2 bg-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-gray-400">
                            <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                            </svg>
                            <select class="w-full bg-transparent outline-none">
                                <option value="">Trier par</option>
                                <option value="title">Titre (A-Z)</option>
                                <option value="author">Auteur (A-Z)</option>
                                <option value="year">Année (récent)</option>
                                <option value="pages">Pages (plus long)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Clear Filters --}}     
                    {{-- <button class="w-full md:w-auto border border-gray-300 hover:bg-gray-50 px-4 py-2 rounded-md flex items-center justify-center">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Réinitialiser
                    </button> --}}
                </div>
            </div>
        </section>
    </main>
</x-layouts.app.navBar>