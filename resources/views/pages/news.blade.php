<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Arsip Berita Sekolah</h2>

            <div class="space-y-8">
                @forelse ($news as $item)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden md:flex transform hover:shadow-xl transition-shadow duration-300">
                        <div class="md:w-1/3">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 md:w-2/3 flex flex-col justify-between">
                            <div>
                                <h3 class="text-2xl font-bold mb-2 text-gray-900">{{ $item['title'] }}</h3>
                                {{-- Menggunakan helper Str::limit untuk memotong konten agar tidak terlalu panjang --}}
                                <p class="text-gray-700 mb-4">{{ Str::limit($item['content'], 200) }}</p>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('news.show', ['id' => $item['id']]) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold transition duration-300">
                                    Baca Selengkapnya &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow p-8 text-center">
                        <p class="text-gray-500">Belum ada berita untuk ditampilkan saat ini.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
