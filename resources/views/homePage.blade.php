<x-layouts.app.navBar :title="$title ?? null">
    <main class="">
        {{-- la presentation --}}
        <section class="w-full px-8 py-8 flex justify-between items-center bg-amber-600 text-white">
            <div class="w-1/2 flex flex-col gap-4">
                <h1 class="text-5xl">
                    Découvrez le plaisir de lire en ligne
                </h1>
                <p class="text-xl">
                    Accédez à des milliers de livres numériques, où que vous soyez. Lisez sur tous vos appareils avec une expérience de lecture optimale.
                </p>
                <div class="flex gap-4">
                    <a
                        href="{{ url('/livres') }}"
                        class="flex px-5 py-3 bg-white hover:bg-white/70 cursor-pointer border text-[#1b1b18] rounded-xl text-xl font-semibold"
                    >
                        Commencer a lire 
                    </a>
                    <a
                        href="{{ url('/categories') }}"
                        class="flex px-5 py-3 border-white hover:bg-amber-500/50 text-white hover:text-[#1b1b18] cursor-pointer border rounded-xl text-xl font-semibold"
                    >
                        Explorer les catégories
                    </a>
                </div>
            </div>
            <div class="flex">
                <img class="rounded-2xl" width="500" src="{{asset('images/biblio01.jpeg')}}" alt="font01">
            </div>
        </section>

        {{-- La section du pourquoi --}}
        <section class="w-full px-8 py-8 flex flex-col justify-between items-center bg-gray-50 text-black">
            <h2 class="w-full justify-center text-center mb-12">Pourquoi choisir LireEnLigne ?</h2>
            <div class="w-full flex items-center justify-between">
                <div class="text-center space-y-4">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-amber-600/30">
                        <i class="ri-book-shelf-line text-3xl text-amber-600 p-4"></i>
                    </div>
                    <h3>Vaste bibliothèque</h3>
                    <p class="text-muted-foreground text-gray-500 font-semibold">
                        Des milliers de livres dans tous les genres littéraires
                    </p>
                </div>
                <div class="text-center space-y-4">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-amber-600/30">
                        <i class="ri-flashlight-line text-3xl text-amber-600 p-4"></i>
                    </div>
                    <h3>Lecture instantanée</h3>
                    <p class="text-muted-foreground text-gray-500 font-semibold">
                        Commencez à lire immédiatement, sans téléchargement
                    </p>
                </div>
                <div class="text-center space-y-4">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-amber-600/30">
                        <i class="ri-group-line text-3xl text-amber-600 p-4"></i>
                    </div>
                    <h3>Multi-appareils</h3>
                    <p class="text-muted-foreground text-gray-500 font-semibold">
                        Synchronisez votre lecture sur tous vos appareils
                    </p>
                </div>
            </div>
        </section>

        {{-- Categories Preview Section --}}
        <section class="w-full px-8 py-16 flex flex-col justify-between items-center">
            <div class="container mx-auto text-black">
                <div class="text-center space-y-4 mb-12">
                    <h2 class="text-2xl font-bold text-black">Explorez nos catégories</h2>
                    <p class="text-muted-foreground text-gray-500 font-semibold max-w-2xl mx-auto">
                        Des romans classiques aux dernières nouveautés en science-fiction, trouvez votre prochaine lecture
                    </p>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($categories as $categorie)
                        <div class="group relative overflow-hidden rounded-lg border border-gray-200 bg-white hover:shadow-lg transition-all cursor-pointer">
                            <div class="p-6 space-y-2">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold">{{$categorie->name}}</h3>
                                    <svg class="h-5 w-5 text-amber-600 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-600">
                                    Découvrez notre sélection
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>         
                <div class="w-full flex justify-center text-center mt-8">
                    <a href="/categories" class="w-1/4 border border-gray-300 hover:bg-amber-600 duration-200 px-4 py-2 rounded-md flex items-center justify-center mx-auto gap-4">
                        <p>Voir toutes les catégories</p>
                        <i class="ri-arrow-right-line"></i>
                    <a>
                </div>
            </div>
        </section>

        {{-- Stats Section  --}}
       <section class="px-8 py-16 bg-gray-50">
            <div class="container mx-auto text-black">
                <div class="flex justify-between text-center">
                    <div>
                        <div class="text-4xl text-amber-600 mb-2">10,000+</div>
                        <p class="text-gray-600">Livres disponibles</p>
                    </div>
                    <div>
                        <div class="text-4xl text-amber-600 mb-2">50+</div>
                        <p class="text-gray-600">Catégories</p>
                    </div>
                    <div>
                        <div class="text-4xl text-amber-600 mb-2">100,000+</div>
                        <p class="text-gray-600">Lecteurs actifs</p>
                    </div>
                    <div>
                        <div class="text-4xl text-amber-600 mb-2">4.8/5</div>
                        <p class="text-gray-600">Note moyenne</p>
                    </div>
                </div>
            </div>
        </section>
       
        {{-- CTA Section --}}
        <section class="py-16 px-4 bg-amber-600 text-white">
            <div class="container mx-auto text-center space-y-6">
                <h2 class="text-3xl font-bold mb-4">Prêt à commencer votre aventure littéraire ?</h2>
                <p class="text-xl opacity-90 max-w-2xl mx-auto">
                    Rejoignez des milliers de lecteurs passionnés et découvrez votre prochain livre préféré
                </p>
                <a href="/livres" class="flex gap-2 w-1/4 mt-6 bg-white text-amber-600 hover:bg-amber-50/90 px-6 py-3 rounded-lg font-medium items-center justify-center mx-auto cursor-pointer">
                    Découvrir nos livres
                    <i class="ri-book-open-line" class="ml-2 text-xl"></i>
                </a>
            </div>
        </section>
    </main>
</x-layouts.app.navBar>