<x-layouts.app.navBar :title="'Tableau de Bord'">
    <main class="min-h-screen">
        <div class="flex">
            
            {{-- Sidebar (Barre Latérale) --}}
            <aside class="w-64 bg-white border-r border-gray-200 sticky top-0 h-screen p-4 pt-20 flex-shrink-0 flex flex-col justify-between">
                
                {{-- Contenu de Navigation (partie supérieure) --}}
                <div class="flex-grow overflow-y-auto">
                    <nav class="space-y-2">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Ma Bibliothèque</h3>
                        
                        {{-- Lien Favoris --}}
                        <button 
                            data-list="favorites" 
                            data-url="{{ route('dashboard.favorites') }}"
                            data-title="Mes Livres Favoris"
                            class="sidebar-link w-full text-left flex items-center p-3 rounded-lg transition-colors duration-200 
                                   {{ $current_title == 'Mes Livres Favoris' ? 'bg-amber-100 text-amber-700' : 'text-gray-600 hover:bg-gray-50' }}"
                        >
                            <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            Favoris
                        </button>

                        {{-- Lien Liste de Lecture --}}
                        <button 
                            data-list="reading-list" 
                            data-url="{{ route('dashboard.save-books') }}"
                            data-title="Liste de Lecture"
                            class="sidebar-link w-full text-left flex items-center p-3 rounded-lg transition-colors duration-200 
                                   {{ $current_title == 'Liste de Lecture' ? 'bg-amber-100 text-amber-700' : 'text-gray-600 hover:bg-gray-50' }}"
                        >
                            <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3-7 3V5z" />
                            </svg>
                            Enregistrés
                        </button>
                        
                        {{-- Retour à tous les livres --}}
                        <a 
                            href="{{ route('livres.index') }}"
                            class="w-full text-left flex items-center p-3 rounded-lg transition-colors duration-200 text-gray-600 hover:bg-gray-50 mt-4 border-t pt-4"
                        >
                            <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            Voir tous les livres
                        </a>
                    </nav>
                </div>

                {{-- Bloc Utilisateur et Actions (partie inférieure) --}}
                <div class="mt-8 pt-4 border-t border-gray-200">
                    <div class="mb-3">
                        {{-- Nom de l'utilisateur --}}
                        <p class="text-sm font-semibold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                    </div>

                    {{-- Bouton Profil --}}
                    <a href="{{ route('profile.edit') }}" 
                       class="w-full text-left flex items-center p-2 rounded-lg transition-colors duration-200 text-gray-600 hover:bg-gray-50 hover:text-amber-600 mb-2"
                    >
                        <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.518 0 4.896.79 6.879 2.016v.148a2 2 0 01-1.942 1.836H5.122a2 2 0 01-1.942-1.836v-.148zM12 12a4 4 0 100-8 4 4 0 000 8zm-2 2h4" />
                        </svg>
                        Modifier mon profil
                    </a>

                    {{-- Bouton Déconnexion --}}
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" 
                                class="w-full text-left flex items-center p-2 rounded-lg transition-colors duration-200 text-red-500 hover:bg-red-50"
                        >
                            <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Déconnexion
                        </button>
                    </form>
                </div>
            </aside>
            
            {{-- Contenu Principal --}}
            <section class="flex-1 p-8 pt-20">
                <h1 id="content-title" class="text-3xl font-bold text-gray-800 mb-8">{{ $current_title }}</h1>
                
                {{-- Conteneur où le contenu AJAX sera injecté --}}
                <div 
                    id="dashboard-content" 
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8"
                >
                    {{-- Contenu initial (Favoris) --}}
                    @include('partials.dashboard-content', ['livres' => $livres])
                </div>
                
                {{-- Indicateur de chargement caché par défaut --}}
                <div id="loading-indicator" class="col-span-full text-center py-10 hidden">
                    <p class="text-xl text-amber-500">Chargement des livres...</p>
                </div>
            </section>
        </div>
    </main>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const contentContainer = document.getElementById('dashboard-content');
            const titleElement = document.getElementById('content-title');
            const links = document.querySelectorAll('.sidebar-link');
            const loadingIndicator = document.getElementById('loading-indicator');

            // Fonction pour mettre à jour le contenu via AJAX
            function fetchDashboardContent(url, newTitle, clickedElement) {
                
                // 1. Afficher le chargement et mettre à jour le titre
                contentContainer.style.opacity = '0.5';
                loadingIndicator.classList.remove('hidden');
                titleElement.textContent = newTitle;
                
                // 2. Mettre à jour la classe active dans la sidebar
                links.forEach(link => link.classList.remove('bg-amber-100', 'text-amber-700'));
                links.forEach(link => link.classList.add('text-gray-600', 'hover:bg-gray-50'));

                clickedElement.classList.remove('text-gray-600', 'hover:bg-gray-50');
                clickedElement.classList.add('bg-amber-100', 'text-amber-700');

                // 3. Effectuer la requête Fetch
                fetch(url)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Erreur réseau');
                        }
                        return response.text(); // On s'attend à du HTML
                    })
                    .then(html => {
                        // 4. Injecter le nouveau contenu
                        contentContainer.innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Erreur de chargement:', error);
                        contentContainer.innerHTML = '<div class="col-span-full text-center py-10"><p class="text-xl text-red-500">Impossible de charger les données.</p></div>';
                    })
                    .finally(() => {
                        // 5. Masquer le chargement et restaurer l'opacité
                        contentContainer.style.opacity = '1';
                        loadingIndicator.classList.add('hidden');
                    });
            }

            // Attacher l'événement de clic à tous les liens de la sidebar
            links.forEach(link => {
                link.addEventListener('click', (e) => {
                    const url = e.currentTarget.dataset.url;
                    const title = e.currentTarget.dataset.title;
                    
                    fetchDashboardContent(url, title, e.currentTarget);
                });
            });
        });
    </script>
</x-layouts.app.navBar>