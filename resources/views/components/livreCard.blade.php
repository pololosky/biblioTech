<div class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition-shadow duration-300 relative">
    
    {{-- Image de couverture --}}
    <div class="p-0 relative">
        @if(isset($livre->image) && $livre->image)
            <img 
                src="{{ $livre->image }}" 
                alt="{{ $livre->title }}"
                class="w-full h-48 object-cover"
                onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2YzZjRmNiIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIiBmaWxsPSIjNmM3NTgwIj5BdWN1bmUgY291dmVydHVyZTwvdGV4dD48L3N2ZyE=';"
            />
        @else
            <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                <svg class="h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
        @endif

        {{-- Boutons flottants (seulement pour les lecteurs connectés) --}}
        @auth
            @if(!auth()->user()->is_admin)
            <div class="absolute top-2 right-2 flex flex-col space-y-2">
                
                {{-- 1. Bouton Favoris --}}
                {{-- Vous aurez besoin d'une route nommée par exemple 'livres.toggle_favorite' --}}
                {{-- {{ route('livres.toggle_favorite', $livre->id) }} --}}
                <form action="{{ route('livres.toggle_favorite', $livre->id) }}" method="POST">
                    @csrf
                    <button 
                        type="submit" 
                        title="{{ $livre->is_favorited ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                        class="p-2 rounded-full shadow-md transition-colors duration-200 
                               {{ $livre->is_favorited 
                                   ? 'bg-red-500 text-white hover:bg-red-600' 
                                   : 'bg-white text-gray-500 hover:text-red-500' }}"
                    >
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            {{-- Icône de cœur (plein si favori, vide sinon) --}}
                            @if($livre->is_favorited)
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                            @else
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" stroke="currentColor" stroke-width="2" fill="none"/>
                            @endif
                        </svg>
                    </button>
                </form>

                {{-- 2. Bouton Enregistrer (Lecture) --}}
                {{-- Vous aurez besoin d'une route nommée par exemple 'livres.toggle_reading_list' --}}
                {{-- {{ route('livres.toggle_save_book', $livre->id) }} --}}
                <form action="{{ route('livres.toggle_save_book', $livre->id) }}" method="POST">
                    @csrf
                    <button 
                        type="submit" 
                        title="{{ $livre->is_in_reading_list ? 'Retirer de ma liste' : 'Enregistrer pour plus tard' }}"
                        class="p-2 rounded-full shadow-md transition-colors duration-200 
                               {{ $livre->is_in_save_book 
                                   ? 'bg-amber-600 text-white hover:bg-amber-700' 
                                   : 'bg-white text-gray-500 hover:text-amber-600' }}"
                    >
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                            {{-- Icône de marque-page (bookmark) --}}
                            @if($livre->is_in_reading_list)
                                <path d="M19 21l-7-5-7 5V5a2 2 0 012-2h10a2 2 0 012 2v16z"/>
                            @else
                                <path d="M17 3H7c-1.1 0-2 .9-2 2v16l7-3 7 3V5c0-1.1-.9-2-2-2zm0 15l-5-2.18-5 2.18V5h10v13z" stroke="currentColor" stroke-width="2" fill="none"/>
                            @endif
                        </svg>
                    </button>
                </form>

            </div>
            @endif
        @endauth

    </div>
    
    {{-- Contenu de la carte --}}
    <div class="p-4 space-y-3">
        <div class="flex items-start justify-between gap-2">
            <h3 class="text-lg font-semibold text-gray-900 truncate" style="max-width: 65%;">{{ $livre->title }}</h3>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-black">
                {{ $livre->categorie ? $livre->categorie->name : 'N/A' }}
            </span>
        </div>
        <p class="text-gray-600">{{ $livre->author }}</p>
        <p class="text-sm text-gray-700 line-clamp-2">{{ Str::limit($livre->description, 100) }}</p>
        <div class="flex gap-4 text-sm text-gray-500">
            <span>{{ $livre->pages ?? 0 }} pages</span>
            <span>{{ $livre->publication_date ?? 'N/A' }}</span>
        </div>
    </div>
    
    {{-- Actions Administrateur/Lecteur --}}
    <div class="p-4 pt-2 flex gap-2">
        @auth
            @if(auth()->user()->is_admin)
                {{-- Boutons Admin --}}
                {{-- (Conservé votre logique existante) --}}
                <a 
                    {{-- {{route('livres.edit', $livre->id)}} --}}
                    href=""
                    class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500"
                >
                    ... Modifier
                </a>
                <form action="{{ route('livres.delete', $livre->id) }}" method="POST">
                    @csrf
                    @method('DELETE') {{-- Assurez-vous d'utiliser la méthode DELETE --}}
                    <button 
                        type="submit"
                        class="inline-flex items-center justify-center px-3 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                    >
                        ... Supprimer
                    </button>
                </form>
            @else
                {{-- Bouton "Lire" pour les lecteurs --}}
                <a 
                    {{-- {{ route('livres.read', $livre->id) }} --}}
                    href="{{ route('livres.read', $livre->id) }}"
                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500"
                >
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Lire ce livre
                </a>
            @endif
        @else
            {{-- Bouton pour utilisateurs non connectés --}}
            <a 
                href="{{ route('login') }}"
                class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500"
            >
                ... Se connecter pour lire
            </a>
        @endauth
    </div>
</div>