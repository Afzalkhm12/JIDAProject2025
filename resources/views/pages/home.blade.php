<x-app-layout>
    <div class="relative bg-cover bg-center text-white" style="background-image: url('{{ asset('images/background.jpg') }}'); height: 60vh;">
        <div class="absolute inset-0 bg-black opacity-50"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-center items-center text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight leading-tight mb-4">{{ $sambutan['judul'] }}</h1>
            <p class="text-lg md:text-xl max-w-3xl">{{ $sambutan['teks'] }}</p>
            <a href="{{ route('vision') }}" class="mt-8 bg-yellow-400 text-gray-900 font-bold py-3 px-8 rounded-full hover:bg-yellow-300 transition duration-300">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
    {{-- Bagian Galeri Sekolah --}}
    <div class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Galeri Sekolah</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div><img class="h-auto max-w-full rounded-lg shadow-md transform hover:scale-105 transition-transform duration-300" src="{{ asset('images/galeri6.jpeg') }}" alt="Galeri Foto 1"></div>
                <div><img class="h-auto max-w-full rounded-lg shadow-md transform hover:scale-105 transition-transform duration-300" src="{{ asset('images/galeri2.jpg') }}" alt="Galeri Foto 2"></div>
                <div><img class="h-auto max-w-full rounded-lg shadow-md transform hover:scale-105 transition-transform duration-300" src="{{ asset('images/galeri3.jpg') }}" alt="Galeri Foto 3"></div>
                <div><img class="h-auto max-w-full rounded-lg shadow-md transform hover:scale-105 transition-transform duration-300" src="{{ asset('images/galeri4.jpg') }}" alt="Galeri Foto 4"></div>
            </div>
        </div>
    </div>
    {{-- Bagian Video Profil --}}
    <div class="py-16 bg-white">
         <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 text-center">
              <h2 class="text-3xl font-bold text-gray-800 mb-8">Video Profil SMAN 3 Babelan</h2>
              <div class="aspect-w-16 aspect-h-9 rounded-lg shadow-xl overflow-hidden">
                  <video class="w-full h-full object-cover" controls poster="{{ asset('images/backgroundvideo.png') }}">
                      <source src="{{ asset('video/background.mp4') }}" type="video/mp4">
                      Browser Anda tidak mendukung tag video.
                  </video>
              </div>
         </div>
    </div>
    {{-- Bagian Berita & Kegiatan Terbaru --}}
    <div class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Berita Terbaru</h3>
                    <div class="space-y-6">
                        @foreach ($latestNews as $item)
                        <div class="flex items-center space-x-4 bg-white p-4 rounded-lg shadow-sm">
                            <img class="h-20 w-20 rounded-md object-cover" src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">
                            <div>
                                <h4 class="font-bold text-gray-900">{{ $item['title'] }}</h4>
                                <a href="{{ route('news.show', ['id' => $item['id']]) }}" class="text-sm text-blue-600 hover:underline">
                                    Baca selengkapnya...
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Kegiatan Mendatang</h3>
                     <div class="space-y-6">
                        @foreach ($latestActivities as $activity)
                        <div class="flex items-center space-x-4 bg-white p-4 rounded-lg shadow-sm">
                            <img class="h-20 w-20 rounded-md object-cover" src="{{ asset($activity['image']) }}" alt="{{ $activity['title'] }}">
                            <div>
                                <h4 class="font-bold text-gray-900">{{ $activity['title'] }}</h4>
                                <p class="text-sm text-gray-500">{{ $activity['date'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
