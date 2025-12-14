<x-layouts.app.navBar :title="$title ?? null">
    <main>
        {{-- header --}}
        <div class="flex px-8 mt-8 gap-4 items-start md:items-center justify-between">
            <div>
                <h1 class="text-2xl text-black font-bold mb-2">Gestion des livres</h1>
                <p class="text-gray-600">
                    Ajoutez, modifiez ou supprimez des livres de votre bibliothèque
                </p>
            </div>
            <div class="flex gap-4">
                <a href="/AdminDashboard/CreateLivres" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-md flex items-center">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Ajouter un livre
                </a>
                <button class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-md flex items-center cursor-pointer">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Ajouter une categorie
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md flex items-center cursor-pointer">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>

        {{-- search --}}
        <section class="px-8 mt-8">
            <div class="relative max-w-md rounded-xl bg-gray-200">
                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input 
                    type="search"
                    placeholder="Rechercher un livre..."
                    class="w-full pl-10 pr-10 py-2 text-gray-500 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                    id="bookSearch"
                />
                <button id="clearSearch" class="absolute right-3 top-1/2 transform -translate-y-1/2 hidden">
                    <svg class="h-4 w-4 text-gray-400 hover:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div> 
        </section>

        {{-- stats --}}
        <section class="px-8 mt-8">
            <div class="grid md:grid-cols-3 gap-4">
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <p class="text-gray-600">Total de livres</p>
                    <p class="text-3xl text-black font-semibold mt-2" id="totalBooks">{{$livres->count()}}</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <p class="text-gray-600">Catégories</p>
                    <p class="text-3xl text-black font-semibold mt-2" id="totalCategories">{{$categoriesWithLivres->count()}}</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <p class="text-gray-600">Résultats de recherche</p>
                    <p class="text-3xl text-black font-semibold mt-2" id="searchResults">0</p>
                </div>
            </div>
        </section>

        {{-- le dialogue --}}
        <section class="grid grid-cols-4 gap-8 px-8 mt-10 mb-10">
            @foreach ($livres as $livre)
                @include('components.livreCard')
            @endforeach
        </section>
    </main>
</x-layouts.app.navBar>