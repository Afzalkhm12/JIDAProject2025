<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <img src="{{ asset($newsItem['image']) }}" alt="{{ $newsItem['title'] }}" class="w-full h-96 object-cover">
                <div class="p-6 md:p-10">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        {{ $newsItem['title'] }}
                    </h1>
                    <div class="text-gray-700 leading-relaxed space-y-4 whitespace-pre-wrap">
                        {{ $newsItem['content'] }}
                    </div>
                    <div class="mt-8 pt-4 border-t">
                        <a href="{{ route('news') }}" class="text-blue-600 hover:underline">
                            &larr; Kembali ke Daftar Berita
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
