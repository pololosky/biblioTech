<x-layouts.app.navBar :title="$title ?? null">
    <main>
        {{-- Le hero section --}}
        <section class="py-16 px-4 bg-amber-600">
            <div class="container mx-auto text-center space-y-4">
                <h1 class="text-5xl font-bold text-white mb-4">Notre bibliothèque</h1>
                <p class="text-xl text-white/90 max-w-2xl mx-auto">
                    Découvrez tous nos livres disponibles
                </p>
            </div>
        </section>

        {{-- Section de filtrage et de recherche --}}
        <section class="sticky top-16 z-40 bg-white/95 backdrop-blur border-b py-4 px-4">
            <div class="container mx-auto">
                
                {{-- Formulaire de filtrage GET (pour maintenir la cohérence et l'état) --}}
                <form id="filter-form" action="{{ route('livres.index') }}" method="GET" class="w-full flex md:flex-row gap-4">
                    
                    {{-- Champ de recherche (avec ID pour le JS) --}}
                    <div class="relative flex-1">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input 
                            type="search"
                            id="search-input"
                            name="search"
                            placeholder="Rechercher par titre, auteur ou description..."
                            class="w-full pl-10 pr-4 py-2 bg-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-gray-500"
                            value="{{ request('search') }}"
                        />
                    </div>

                    {{-- Category Filter --}}
                    <div class="w-1/5">
                        <div class="flex items-center px-3 py-2 bg-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-gray-700">
                            <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                            <select 
                                name="category_id" 
                                id="category-select"
                                onchange="fetchLivres()" 
                                class="w-full bg-transparent rounded-xl outline-none"
                            >
                                <option value="">Toutes les catégories</option>
                                @foreach ($categoriesWithLivres as $category)
                                    <option 
                                        value="{{ $category->id }}"
                                        {{ (string) $category->id === request('category_id') ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Sort Filter --}}
                    <div class="w-1/5">
                        <div class="flex items-center px-3 py-2 bg-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent text-gray-700">
                            <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                            </svg>
                            <select 
                                name="sort" 
                                id="sort-select"
                                onchange="fetchLivres()"
                                class="w-full bg-transparent rounded-xl outline-none"
                            >
                                <option value="">Trier par</option>
                                <option value="title" {{ request('sort') === 'title' ? 'selected' : '' }}>Titre (A-Z)</option>
                                <option value="author" {{ request('sort') === 'author' ? 'selected' : '' }}>Auteur (A-Z)</option>
                                {{-- J'ai corrigé l'option pour l'année. Assurez-vous que votre modèle a un champ 'year' ou 'published_at' --}}
                                <option value="publication_date" {{ request('sort') === 'publication_date' ? 'selected' : '' }}>Année (récent)</option> 
                                <option value="pages" {{ request('sort') === 'pages' ? 'selected' : '' }}>Pages (plus long)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Clear Filters (Bouton de réinitialisation) --}}     
                    <a href="{{ route('livres.index') }}" class="w-1/7 md:w-auto border border-gray-300 hover:bg-gray-50 px-4 py-2 rounded-xl flex items-center justify-center text-gray-500">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Réinitialiser
                    </a>

                </form>
            </div>
        </section>

        {{-- books grid (avec ID pour le JS) --}}
        <section id="books-grid" class="grid grid-cols-5 gap-8 px-8 mt-10">
            @forelse ($livres as $livre)
                @include('components.livreCard', ['livre' => $livre])
            @empty
                <div class="col-span-full text-center py-10" id="empty-results-message">
                    <p class="text-xl text-gray-500">
                        Aucun livre trouvé.
                    </p>
                </div>
            @endforelse
        </section>
    </main>

    {{-- Script JavaScript pour la recherche en direct et le filtrage AJAX --}}
    <script>
        const searchInput = document.getElementById('search-input');
        const categorySelect = document.getElementById('category-select');
        const sortSelect = document.getElementById('sort-select'); // Assurez-vous que l'ID est là
        const booksGrid = document.getElementById('books-grid');
        
        let debounceTimer; 

        // Fonction pour récupérer les livres via AJAX
        function fetchLivres() {
            // Construire les paramètres de la requête GET
            const params = new URLSearchParams({
                search: searchInput.value,
                category_id: categorySelect.value,
                // Lire la valeur du nouveau sélecteur de tri
                sort: sortSelect.value, 
                is_ajax: 1 
            });

            const url = `{{ route('livres.index') }}?${params.toString()}`;

            // Afficher un état de chargement (optionnel)
            booksGrid.innerHTML = '<div class="col-span-full text-center py-10"><p class="text-xl text-amber-500">Chargement...</p></div>';

            // Utilisation de Fetch API pour la requête AJAX
            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' 
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur réseau lors de la récupération des livres');
                }
                return response.text();
            })
            .then(html => {
                // Remplacer le contenu de la grille par le nouveau HTML
                booksGrid.innerHTML = html;
            })
            .catch(error => {
                console.error('Erreur de filtrage:', error);
                booksGrid.innerHTML = '<div class="col-span-full text-center py-10"><p class="text-xl text-red-500">Une erreur est survenue lors du chargement des résultats.</p></div>';
            });
        }

        // Événement pour la recherche en direct
        searchInput.addEventListener('keyup', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                fetchLivres();
            }, 300);
        });

        // Empêche la soumission classique du formulaire
        document.getElementById('filter-form').addEventListener('submit', function(e) {
            e.preventDefault();
        });
    </script>
</x-layouts.app.navBar>