<footer class="bg-[#003366] text-white mt-12">
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-lg font-bold mb-4">SMA NEGERI 3 BABELAN</h3>
                <p class="text-gray-300">Jl. Raya Perjuangan No. 1, Babelan, Kabupaten Bekasi, Jawa Barat 17610.</p>
            </div>
            <div>
                <h3 class="text-lg font-bold mb-4">Tautan Cepat</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('vision') }}" class="hover:text-yellow-400">Profil Sekolah</a></li>
                    <li><a href="{{ route('activities') }}" class="hover:text-yellow-400">Kegiatan</a></li>
                    <li><a href="{{ route('news') }}" class="hover:text-yellow-400">Berita Sekolah</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-bold mb-4">Hubungi Kami</h3>
                <p class="text-gray-300">Email: info@sman3babelan.sch.id</p>
                <p class="text-gray-300">Telepon: (021) 123-4567</p>
            </div>
        </div>
        <div class="mt-8 border-t border-gray-700 pt-4 text-center text-gray-400">
            &copy; {{ date('Y') }} SMA Negeri 3 Babelan. 2025 All rights reserved for JIDA Project.
        </div>
    </div>
</footer>
