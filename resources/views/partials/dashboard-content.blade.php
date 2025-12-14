{{-- resources/views/partials/dashboard-content.blade.php --}}

@forelse ($livres as $livre)
    {{-- Réutilisation de la carte de livre existante --}}
    @include('components.livreCard', ['livre' => $livre])
@empty
    <div class="col-span-full text-center py-10">
        <p class="text-xl text-gray-500">
            Aucun livre trouvé dans cette liste.
        </p>
    </div>
@endforelse