<x-layouts.app.navBar :title="$title ?? null">
    <main>
        <div class="px-8 flex gap-4 items-center justify-between">
            <div class="mt-10">
                <h1 class="text-2xl text-black font-bold mb-2">Gestion des livres</h1>
                <p class="text-gray-600">
                    Ajoutez, modifiez ou supprimez des livres de votre bibliothèque
                </p>
            </div>
            <button class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-md flex items-center">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Ajouter un livre
            </button>
        </div>

        {{-- pour le search --}}
        <div class="px-8 relative max-w-md mt-10">
            <i class="ri-search-line absolute top-1/2 transform -translate-y-1/2 text-xl text-gray-400"></i>
            <input 
                type="search"
                placeholder="Rechercher un livre..."
                class="w-full pl-10 pr-4 py-2 bg-gray-200 text-gray-500 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent"
            />
        </div>

        {{--  --}}
        <div class="py-8 grid md:grid-cols-3 gap-6">
            <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                <p class="text-gray-600 text-sm font-medium">Total de livres</p>
                <p class="text-3xl font-bold mt-2">0</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                <p class="text-gray-600 text-sm font-medium">Catégories</p>
                <p class="text-3xl font-bold mt-2">0</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                <p class="text-gray-600 text-sm font-medium">Résultats de recherche</p>
                <p class="text-3xl font-bold mt-2">0</p>
            </div>
        </div>
    </main>
</x-layouts.app.navBar>