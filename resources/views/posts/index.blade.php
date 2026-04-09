<x-layout>
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Najnowsze Posty</h2>
            <p class="mt-2 text-gray-600">Odkryj najnowsze artykuły z świata programowania</p>
        </div>
        <!-- Filters/Search Bar -->
        <form method="GET" action="{{ route('posts.index') }}" class="mb-6 flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Szukaj postów..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
            >
            </div>

            <select
            name="category"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
            >
            <option value="">Wszystkie kategorie</option>
            <option value="Laravel" {{ request('category') === 'Laravel' ? 'selected' : '' }}>Laravel</option>
            <option value="React" {{ request('category') === 'React' ? 'selected' : '' }}>React</option>
            <option value="AI & Copilot" {{ request('category') === 'AI & Copilot' ? 'selected' : '' }}>AI & Copilot</option>
            </select>

            <button
            type="submit"
            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700"
            >
            Filtruj
            </button>
        </form>

        <!-- Posts Grid -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            @forelse ($posts as $post)
                <article
                    class="group bg-white rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col hover:-translate-y-1">
                    <div class="h-56 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center relative overflow-hidden">
                        @if ($post->photo && !in_array($post->photo, ['✨', '📝', '🚀', '🔥', '🎵']))
                            <img src="{{ route('image.show', ['path' => $post->photo]) }}" alt="{{ $post->title }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors duration-300"></div>
                            <span class="text-7xl transform group-hover:scale-110 transition-transform duration-300 relative z-10">{{ $post->photo ?? '✨' }}</span>
                        @endif
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex gap-2">
                                @if ($post->is_published)
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold tracking-wide rounded-full">
                                        Opublikowany
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-amber-100 text-amber-800 text-xs font-bold tracking-wide rounded-full">
                                        Szkic
                                    </span>
                                @endif
                                @if($post->category)
                                    <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold tracking-wide rounded-full">
                                        {{ $post->category }}
                                    </span>
                                @endif
                            </div>
                            <span class="text-xs text-gray-400 font-medium whitespace-nowrap">{{ $post->created_at->format('d M Y') }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors line-clamp-2">
                            <a href="{{ route('posts.show', $post->slug) }}" class="focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm mb-6 line-clamp-3 leading-relaxed flex-1">
                            {{ $post->lead ?? Str::limit(strip_tags($post->content), 120) }}
                        </p>
                        <div class="flex items-center justify-between pt-5 border-t border-gray-50 mt-auto">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-gradient-to-tr from-gray-100 to-gray-200 border border-gray-200 rounded-full flex items-center justify-center text-sm font-bold text-gray-600">
                                    {{ strtoupper(substr($post->author, 0, 2)) }}
                                </div>
                                <span class="text-sm text-gray-800 font-semibold">{{ $post->author }}</span>
                            </div>
                        </div>
                        <div class="flex gap-3 mt-5 pt-5 border-t border-gray-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <a href="{{ route('posts.edit', $post->id) }}" class="flex-1 text-center px-3 py-2 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-lg hover:bg-indigo-100 hover:text-indigo-700 transition-colors">
                                ✍🏻 Edytuj
                            </a>
                            <form method="POST" action="{{ route('posts.destroy', $post->id) }}" class="flex-1" onsubmit="return confirm('Czy na pewno chcesz usunąć na zawsze?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-3 py-2 bg-rose-50 text-rose-600 text-xs font-bold rounded-lg hover:bg-rose-100 hover:text-rose-700 transition-colors">
                                    🧨 Usuń
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Brak postów do wyświetlenia.</p>
                    <a href="/posts/create" class="text-indigo-600 hover:text-indigo-700 font-medium mt-2 inline-block">
                        Dodaj pierwszy post
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            @if ($posts->hasPages())
                {{ $posts->links('pagination::tailwind') }}
            @endif
        </div>
    </main>
</x-layout>