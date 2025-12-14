<x-layouts.app.navBar :title="$title ?? null">
    <main>
        {{-- le hero section --}}
        <section class="py-16 px-4 bg-amber-600">
            <div class="container mx-auto text-center space-y-4">
                <h1 class="text-5xl font-bold text-white mb-4">Explorez nos catégories</h1>
                <p class="text-xl text-white/90 max-w-2xl mx-auto">
                    Trouvez votre prochaine lecture parmi notre vaste collection organisée par genre
                </p>
            </div>
        </section>

        {{-- pour afficher toutes les categories --}}
        <section class="py-16 px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ( $categories as $categorie)
                {{-- Modification clé ici : Utilisation de la fonction route() de Laravel --}}
                {{-- On passe l'ID de la catégorie en tant que paramètre de requête 'category_id' --}}
                <div 
                    onclick="window.location='{{ route('livres.index', ['category_id' => $categorie->id]) }}'" 
                    class="group relative overflow-hidden rounded-lg border border-gray-200 bg-white hover:shadow-xl transition-all cursor-pointer"
                >
                    <div class="absolute top-0 right-0 w-32 h-32 bg-amber-600/5 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative p-6 space-y-4">
                        <div class="flex items-start justify-between">
                            <div class="space-y-2">
                                <h3 class="text-xl text-black font-semibold group-hover:text-amber-600 transition-colors">
                                    {{$categorie->name}}
                                </h3>
                                {{-- Si vous avez le count, utilisez-le, sinon l'estimation --}}
                                <span class="inline-block bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-sm">
                                    {{$categorie->livres_count ?? $categorie->livres->count()}} livres
                                </span>
                            </div>
                            <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                        </div>
                        <p class="text-gray-600">
                            {{$categorie->description}}
                        </p>
                        <div class="flex items-center gap-2 text-amber-600 pt-2">
                            <span class="font-medium">Explorer</span>
                            <svg class="h-5 w-5 group-hover:translate-x-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-4xl text-black col-span-full text-center">Pas de catégories disponibles pour le moment.</p>
            @endforelse
        </section>

        {{-- pour les categories populaires (vide, gardé pour la structure) --}}
        <section class="py-16 px-4 bg-gray-100">
            <div class="container mx-auto">
                <h2 class="text-center mb-8 text-3xl font-bold text-gray-800">Catégories populaires</h2>

                {{-- Grille d'affichage --}}
                <div class="grid md:grid-cols-4 gap-4">

                    {{-- La variable $popularCategories est supposée contenir les 4 catégories triées et filtrées --}}
                    @foreach ($popularCategories as $category)

                        {{-- Utilisez un lien (<a>) ou un bouton (qui redirige) stylisé comme une "Button" --}}
                        <a 
                            href="{{ route('livres.index', ['category_id' => $category->id]) }}" 
                            class="
                                h-auto py-6 flex flex-col items-start gap-2 text-left 
                                border border-gray-300 rounded-lg 
                                bg-white hover:bg-gray-50 
                                shadow-sm transition-colors 
                                px-4
                            "
                            title="Voir les livres de la catégorie {{ $category->name }}"
                        >
                            {{-- Nom de la catégorie --}}
                            <span class="text-lg font-semibold text-gray-900">{{ $category->name }}</span>

                            {{-- Nombre de livres --}}
                            <span class="text-sm text-gray-500">
                                {{ $category->livres_count ?? 0 }} {{ ($category->livres_count ?? 0) > 1 ? 'livres' : 'livre' }}
                            </span>
                        </a>
                    @endforeach
                    
                    {{-- Optionnel : Message si aucune catégorie populaire n'est trouvée --}}
                    @if (count($popularCategories) === 0)
                         <div class="md:col-span-4 text-center py-4 text-gray-500">
                            Aucune catégorie populaire à afficher pour le moment.
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- pour le CTA --}}
        <section class="py-16 px-4">
            <div class="container mx-auto">
                <div class="bg-amber-600 text-white rounded-2xl p-12 text-center space-y-6">
                    <h2 class="text-3xl font-bold mb-4">Vous ne trouvez pas votre catégorie ?</h2>
                    <p class="text-xl text-white/90 max-w-2xl mx-auto">
                        Notre catalogue s'enrichit régulièrement avec de nouvelles catégories et de nouveaux titres
                    </p>
                    <a href="{{ route('livres.index') }}" class="w-1/4 mt-6 bg-white text-amber-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold flex items-center justify-center mx-auto cursor-pointer">
                        Voir tous les livres
                        <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </main>
</x-layouts.app.navBar>