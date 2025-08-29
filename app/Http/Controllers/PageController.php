<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    private $allNews = [
        [
            'id' => 1,
            'title' => 'SMAN 3 Babelan Meraih Penghargaan Sekolah Adiwiyata',
            'content' => 'Berkat komitmen yang kuat dalam menjaga kebersihan, kelestarian, dan pengelolaan lingkungan sekolah, SMAN 3 Babelan dianugerahi penghargaan Sekolah Adiwiyata tingkat provinsi. Penghargaan ini menjadi motivasi bagi seluruh warga sekolah untuk terus berinovasi dalam program lingkungan hidup.',
            'image' => 'images/galeri3.jpg'
        ],
        [
            'id' => 2,
            'title' => 'Pembukaan Pendaftaran Peserta Didik Baru (PPDB) 2026',
            'content' => 'PPDB tahun ajaran 2026/2027 akan segera dibuka pada bulan Mei mendatang. Informasi lengkap mengenai persyaratan, jadwal, dan jalur pendaftaran akan diumumkan melalui website resmi dan media sosial sekolah. Calon siswa diharapkan mempersiapkan diri sebaik mungkin.',
            'image' => 'images/galeri1.png'
        ],
        [
            'id' => 3,
            'title' => 'Siswa SMAN 3 Babelan Menjuarai Olimpiade Fisika',
            'content' => 'Dengan bangga kami mengumumkan bahwa Ananda Budi Santoso dari kelas XI MIPA 1 berhasil membawa pulang medali emas dalam Olimpiade Fisika tingkat nasional. Prestasi ini membuktikan kualitas pendidikan di SMAN 3 Babelan dalam bidang sains.',
            'image' => 'images/galeri6.jpeg'
        ],
    ];

    public function home()
    {
        $sambutan = [
            'judul' => 'Selamat Datang di SMA Negeri 3 Babelan',
            'teks' => 'Mencetak Generasi Unggul, Berkarakter, dan Berwawasan Global. Kami berkomitmen untuk memberikan pendidikan terbaik yang mengintegrasikan ilmu pengetahuan, teknologi, dan nilai-nilai luhur.'
        ];
        $latestNews = array_slice($this->allNews, 0, 2);

        $activities = [
            [
                'title' => 'Peringatan HUT RI ke-80',
                'date' => '17 Agustus 2025',
                'image' => 'images/hutri80.jpg'],
            [
                'title' => 'Lomba Cerdas Cermat Tingkat Kabupaten',
                'date' => '12 September 2025',
                'image' => 'images/galeri2.jpg'],
        ];
        $latestActivities = array_slice($activities, 0, 2);

        return view('pages.home', compact('sambutan', 'latestNews', 'latestActivities'));
    }

    public function activities()
    {
        $activities = [
            [
                'title' => 'Peringatan HUT RI ke-80',
                'description' => 'Mengadakan berbagai lomba tradisional dan modern',
                'date' => '17 Agustus 2025',
                'image' => 'images/hutri80.jpg'
            ],
            [
                'title' => 'Lomba Cerdas Cermat',
                'description' => 'Tim SMAN 3 Babelan berhasil meraih Juara 2',
                'date' => '12 September 2025',
                'image' => 'images/galeri2.jpg'
            ],
        ];
        return view('pages.activities', compact('activities'));
    }

    public function news()
    {
        $news = $this->allNews;
        return view('pages.news', compact('news'));
    }

    public function vision()
    {
        $kepsek = [
            'nama' => 'Usman, S.Pd.,M.Pd.',
            'foto' => 'images/kepalasekolah.jpg',
            'sambutan' => 'Assalamualaikum Wr. Wb. Selamat datang di website resmi SMA Negeri 3 Babelan, Terdepan Dalam Peningkatan Ilmu Pengetahuan Dan Teknologi Yang Berwawasan Lingkungan, Berwawasan Kebangsaan, Berdasarkan Iman Dan Taqwa'
        ];
        return view('pages.vision', compact('kepsek'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10',
        ]);
        ContactMessage::create($validated);
        Mail::to('royalsquad9@gmail.com')->send(new ContactFormMail($validated));
        return redirect()->route('contact')->with('success', 'Pesan Anda telah berhasil dikirim. Terima kasih!');
    }

    public function showNews($id)
    {
        $newsItem = null;
        foreach ($this->allNews as $item) {
            if ($item['id'] == $id) {
                $newsItem = $item;
                break;
            }
        }
        if (!$newsItem) {
            abort(404);
        }
        return view('pages.news-detail', compact('newsItem'));
    }
}
