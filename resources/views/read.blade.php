<x-layouts.app.navBar :title="'Lecture de : ' . $livre->title">
    <div class="p-8 h-screen flex flex-col">
        
        <div class="mb-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">{{ $livre->title }}</h1>
            <a href="{{ url()->previous() }}" class="text-sm font-medium text-amber-600 hover:text-amber-800">
                &larr; Retour à la bibliothèque
            </a>
        </div>

        <div class="p-8 h-screen flex flex-col">
        
        <div class="flex-grow w-full border border-gray-300 rounded-lg overflow-hidden shadow-lg">
            
            <iframe 
                {{-- AJOUT DES PARAMÈTRES POUR MASQUER LA BARRE D'OUTILS ET LE TÉLÉCHARGEMENT --}}
                src="{{ route('livres.pdf', $livre->id) }}#toolbar=0&navpanes=0&scrollbar=0" 
                style="width: 100%; height: 100%; border: none;"
                title="Lecteur de Livre PDF: {{ $livre->title }}"
            >
                Ce navigateur ne supporte pas l'affichage de PDF.
                <a href="{{ route('livres.pdf', $livre->id) }}" class="text-amber-600 underline">Télécharger le PDF</a> à la place.
            </iframe>
        </div>
        
    </div>
</x-layouts.app.navBar>