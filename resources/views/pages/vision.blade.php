<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 md:p-10 mb-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Sambutan Kepala Sekolah</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
                    <div class="md:col-span-1 flex justify-center">
                        <img src="{{ asset($kepsek['foto']) }}" alt="Foto Kepala Sekolah" class="w-48 h-48 md:w-64 md:h-64 rounded-full object-cover shadow-lg">
                    </div>
                    <div class="md:col-span-2">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $kepsek['nama'] }}</h3>
                        <p class="text-md text-gray-500 mb-4">Kepala SMA Negeri 3 Babelan</p>
                        <p class="text-gray-700 leading-relaxed italic">"{{ $kepsek['sambutan'] }}"</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 md:p-10">
                <div class="space-y-4 text-gray-700 leading-relaxed">
                    <h3 class="text-2xl font-bold text-center pt-4 mb-4">Visi & Misi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h4 class="text-xl font-bold mb-2 text-[#003366]">Visi</h4>
                            <p class="font-bold">"Terdepan Untuk Masadepan"</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2 text-[#003366]">Misi</h4>
                            <ul class=" list-inside space-y-1">
                                <li>1. Memberikan layanan pendidikan yang prima sesuai dengan 8 standar Nasional Pendidikan.</li>
                                <li>2. Berperilaku sesuai 18 nilai karakter Bangsa.</li>
                                <li>3. Menumbuhkembangkan semangat keunggulan dalam berkompetisi</li>
                                <li>4. Melaksanakan kurikulum berbasis kompetensi sesuai dengan kurikulum nasional, kepentingan daerah, dan kearifan lokal.</li>
                                <li>5. Melaksanakan program pembelajaran modern berbasis teknologi informasi dan komunikasi.</li>
                                <li>6. Mengembangkan karakter peserta didik yang beriman, berakhlak mulia, dan peduli lingkungan</li>
                                <li>7. Meningkatkan kompetensi pendidik dan tenaga kependidikan.</li>
                                <li>8. Melaksanakan layanan pendidikan ramah sosial dan ramah lingkungan.</li>
                                <li>9. Melaksanakan pengelolaan pendidikan secara demokratis, akuntabel,transparan, efektif, dan efisien.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
