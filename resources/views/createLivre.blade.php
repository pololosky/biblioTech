<!DOCTYPE html>
<html lang="fr">
    <head>
        @include('partials.head')
        <!-- Tailwind CSS si non inclus dans partials.head -->
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            /* Styles personnalisés pour les éléments de formulaire */
            textarea {
                resize: vertical;
                min-height: 100px;
            }
        </style>
    </head>
    <body class="bg-gray-50 py-30 mt-20 mb-20">
        <div class="flex justify-center w-full h-screen items-center">
            <div class="bg-white shadow-2xl p-8 w-full max-w-2xl rounded-xl">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-black mb-2">Ajouter un nouveau livre</h2>
                    <p class="text-gray-600">Remplissez les informations du livre ci-dessous</p>
                </div>
                
                <form action="" method="POST" class="space-y-6" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- Titre --}}
                    <div class="space-y-2">
                        <label for="title" class="block text-sm font-semibold text-gray-800">Titre *</label>
                        <input 
                            type="text"
                            id="title"
                            name="title"
                            value="{{old('title',$livre->title)}}"
                            required
                            class="w-full px-4 py-3 text-gray-700 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                            placeholder="Entrez le titre du livre"
                        />
                        @error('title')
                            <p class="error-text text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Auteur --}}
                    <div class="space-y-2">
                        <label for="author" class="block text-sm font-semibold text-gray-800">Auteur *</label>
                        <input 
                            type="text"
                            id="author"
                            name="author"
                            value="{{old('author',$livre->author)}}"
                            required
                            class="w-full px-4 py-3 text-gray-700 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                            placeholder="Nom de l'auteur"
                        />
                        @error('author')
                            <p class="error-text text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Description --}}
                    <div class="space-y-2">
                        <label for="description" class="block text-sm font-semibold text-gray-800">Description *</label>
                        <textarea
                            id="description"
                            name="description"
                            value="{{old('description',$livre->description)}}"
                            required
                            rows="4"
                            class="w-full px-4 py-3 text-gray-700 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                            placeholder="Description du livre..."
                        ></textarea>
                        @error('description')
                            <p class="error-text text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Catégorie et Pages --}}
                    <div class="grid md:grid-cols-2 gap-6">
                        {{-- @php
                            $livreCat = $livre->categorie->id
                        @endphp --}}
                        <div class="space-y-2">
                            <label for="category_id" class="block text-sm font-semibold text-gray-800">Catégorie *</label>
                            <select
                                id="category_id"
                                name="category_id"
                                required
                                class="w-full px-4 py-3 text-gray-700 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                            >
                                <option value="" disabled selected>Sélectionner une catégorie</option>
                                @foreach($categories as $categorie)
                                    <option  @selected(old('category_id', $livre->category_id) == $categorie->id) value="{{ $categorie->id }}">{{$categorie->name}}</option>
                                @endforeach
                            </select>
                            @error('categories')
                                <p class="error-text text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label for="pages" class="block text-sm font-semibold text-gray-800">Nombre de pages *</label>
                            <input 
                                type="number"
                                id="pages"
                                name="pages"
                                value="{{old('pages',$livre->pages)}}"
                                required
                                min="1"
                                class="w-full px-4 py-3 text-gray-700 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                                placeholder="Ex: 350"
                            />
                            @error('pages')
                                <p class="error-text text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    {{-- Année et Couverture --}}
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="publication_date" class="block text-sm font-semibold text-gray-800">Année de publication *</label>
                            <input 
                                type="date"
                                id="publication_date"
                                name="publication_date"
                                value="{{old('publication_date',$livre->publication_date)}}"
                                required
                                max="{{ date('Y-m-d') }}"
                                class="w-full px-4 py-3 text-gray-700 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                                placeholder="Ex: {{ date('Y-m-d') }}"
                            />
                            @error('publication_date')
                                <p class="error-text text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="space-y-2">
                            <label for="image" class="block text-sm font-semibold text-gray-800">Image de couverture</label>
                            <input 
                                type="text"
                                id="image"
                                name="image"
                                value="{{old('image',$livre->image)}}"
                                accept="image/*"
                                class="w-full px-4 py-3 text-gray-700 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100"
                            />
                            @error('image')
                                <p class="error-text text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    {{-- Fichier PDF --}}
                    <div class="space-y-2">
                        <label for="file_path" class="block text-sm font-semibold text-gray-800">Fichier PDF *</label>
                        <input 
                            type="file"
                            id="file_path"
                            name="file_path"
                            required
                            accept=".pdf"
                            class="w-full px-4 py-3 text-gray-700 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100"
                        />
                        @error('file_path')
                            <p class="error-text text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Boutons --}}
                    <div class="pt-6 flex justify-end gap-4">
                        <a href="{{ url()->previous() }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium">
                            Annuler
                        </a>
                        <button type="submit" class="px-6 py-3 bg-amber-600 text-white rounded-xl hover:bg-amber-700 transition font-medium">
                            Ajouter le livre
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </body>
</html>