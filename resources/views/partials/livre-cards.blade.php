{{-- partials/livre-cards.blade.php --}}

@forelse ($livres as $livre)
    {{-- Assurez-vous que le composant 'components.livreCard' utilise la variable $livre --}}
    @include('components.livreCard', ['livre' => $livre])
@empty
    <div class="col-span-full text-center py-10">
        <p class="text-xl text-gray-500">
            Aucun livre trouvé correspondant aux critères de recherche.
        </p>
    </div>
@endforelse