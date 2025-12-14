<!DOCTYPE html>
<html lang="en">
<head>
    {{-- dans le dossier partial pour les configs de base --}}
    @include('partials.head')
</head>
<body class="bg-white">
    {{-- not-has-[nav]:hidden --}}
    <header class="flex items-center justify-between w-full px-8 py-6 text-sm bg-white/90 sticky top-0 z-1000 border border-b-2 border-gray-300">
            <div class="">
                <a href="{{ url('/') }}" class="flex gap-2 items-center">
                    <i class="ri-book-open-fill text-4xl text-amber-600"></i>
                    <h1 class="flex text-amber-600 text-4xl font-bold">BiblioTech</h1>
                </a>
            </div>
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a
                            href="{{ url('/') }}"
                            class="flex px-5 py-1.5 rounded-sm text-sm cursor-pointer
                            {{ request()->is('/') ? 'bg-amber-600 text-white' : 'hover:bg-amber-600 hover:text-white text-[#1b1b18]' }}"
                        >
                            Acceuil
                        </a>
                        <a
                            href="{{ url('/categories') }}"
                            class="flex px-5 py-1.5 rounded-sm text-sm cursor-pointer
                            {{ request()->is('categories') ? 'bg-amber-600 text-white' : 'hover:bg-amber-600 hover:text-white text-[#1b1b18]' }}"
                        >
                            Catégories
                        </a>
                        <a
                            href="{{ url('/livres') }}"
                            class="flex px-5 py-1.5 rounded-sm text-sm cursor-pointer
                            {{ request()->is('livres') ? 'bg-amber-600 text-white' : 'hover:bg-amber-600 hover:text-white text-[#1b1b18]' }}"
                        >
                            Livres
                        </a>
                        {{-- si et seulement si on est un admin --}}
                        @if (auth()->user()->is_admin)
                            <a
                                href="{{ url('/AdminDashboard') }}"
                                class="flex px-5 py-1.5 rounded-sm text-sm cursor-pointer
                                {{ request()->is('AdminDashboard') ? 'bg-amber-600 text-white' : 'hover:bg-amber-600 hover:text-white text-[#1b1b18]' }}"
                            >
                                Administrateur
                            </a>
                        @else
                            <a href="{{ url('/dashboard') }}"
                                class="flex px-5 py-1.5 rounded-sm text-sm cursor-pointer
                                {{ request()->is('dashboard') ? 'bg-amber-600 text-white' : 'hover:bg-amber-600 hover:text-white text-[#1b1b18]' }}"
                            >
                                Dashboard
                            </a>
                        @endif
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="flex px-5 py-1.5 border-gray-500 hover:border-[#1915014a] hover:bg-amber-600 hover:text-white cursor-pointer border text-[#1b1b18] rounded-sm text-sm"
                        >
                            Se connecter
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="flex px-5 py-1.5 border-gray-500 hover:border-[#1915014a] hover:bg-amber-600 hover:text-white cursor-pointer border text-[#1b1b18] rounded-sm text-sm">
                                S'inscrire
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>
        <main>
            {{ $slot }}
        </main>
    </body>
</html>