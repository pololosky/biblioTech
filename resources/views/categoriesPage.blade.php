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
        <section>

        </section>
        {{-- pour les categories populaires --}}
        <section>

        </section>
        {{-- pour le CTA --}}
        <section class="py-16 px-4">
            <div class="container mx-auto">
                <div class="bg-amber-600 text-white rounded-2xl p-12 text-center space-y-6">
                    <h2 class="text-3xl font-bold mb-4">Vous ne trouvez pas votre catégorie ?</h2>
                    <p class="text-xl text-white/90 max-w-2xl mx-auto">
                        Notre catalogue s'enrichit régulièrement avec de nouvelles catégories et de nouveaux titres
                    </p>
                    <a href="" class="w-1/4 mt-6 bg-white text-amber-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold flex items-center justify-center mx-auto cursor-pointer">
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