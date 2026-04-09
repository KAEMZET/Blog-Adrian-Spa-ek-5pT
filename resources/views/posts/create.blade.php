<x-layout>
    <x-slot:title>Dodaj nowy post</x-slot:title>
    
    <div class="max-w-4xl mx-auto py-8">
        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" class="flex flex-col space-y-6 bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
            <h1 class="text-3xl font-bold text-gray-900 border-b pb-4 border-gray-200">Dodaj nowy post</h1>

            @csrf

            @if ($errors->any())
                <ul class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tytuł *</label>
                    <input type="text" name="title" value="{{ old('title') }}" 
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none" 
                           placeholder="Wpisz chwytliwy tytuł..." required />
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Przyjazny adres (Slug) *</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" 
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none" 
                           placeholder="np. moj-nowy-wpis" required />
                    @error('slug')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Autor *</label>
                    <input type="text" name="author" value="{{ old('author') }}" 
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none" 
                           placeholder="Twoje imię i nazwisko" required />
                    @error('author')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Zdjęcie okładkowe (opcjonalne)</label>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" 
                           class="w-full file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none" />
                    @error('photo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Zajawka</label>
                    <textarea name="lead" rows="2" 
                              class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none" 
                              placeholder="Krótki wstęp zachęcający do przeczytania...">{{ old('lead') }}</textarea>
                    @error('lead')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Treść *</label>
                    <textarea name="content" rows="8" 
                              class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all outline-none" 
                              placeholder="Główna treść posta..." required>{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 transform hover:-translate-y-0.5 transition-all duration-200 rounded-xl shadow-lg border border-transparent">
                    Opublikuj post
                </button>
            </div>
        </form>
    </div>
</x-layout>