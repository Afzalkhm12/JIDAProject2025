<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Galeri Kegiatan Sekolah</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8">
                @forelse ($activities as $activity)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                        <img src="{{ $activity['image'] }}" alt="{{ $activity['title'] }}" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <p class="text-sm text-gray-500 mb-2">{{ $activity['date'] }}</p>
                            <h3 class="text-2xl font-bold mb-2">{{ $activity['title'] }}</h3>
                            <p class="text-gray-700">{{ $activity['description'] }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 col-span-full">Belum ada kegiatan untuk ditampilkan.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
