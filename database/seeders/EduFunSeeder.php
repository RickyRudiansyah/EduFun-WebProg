<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Writer;
use App\Models\Article;

class EduFunSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori
        $cat1 = Category::create(['name' => 'Data Science', 'slug' => 'data-science']);
        $cat2 = Category::create(['name' => 'Network Security', 'slug' => 'network-security']);
        $cat3 = Category::create(['name' => 'Interactive Multimedia', 'slug' => 'interactive-multimedia']);
        $cat4 = Category::create(['name' => 'Software Engineering', 'slug' => 'software-engineering']);

        // 2. Penulis
        $w1 = Writer::create([
            'name' => 'Ricky Rudiansyah',
            'slug' => 'ricky-rudiansyah',
            'specialty' => 'Spesialis Data Science',
            'image' => '/images/writer_ricky.jpg'
        ]);
        $w2 = Writer::create([
            'name' => 'Putri Fatinah',
            'slug' => 'putri-fatinah',
            'specialty' => 'Spesialis Interactive Multimedia',
            'image' => '/images/writer_putri.jpg'
        ]);
        $w3 = Writer::create([
            'name' => 'Raffael Febbri',
            'slug' => 'raffael-febbri',
            'specialty' => 'Spesialis Network Security',
            'image' => '/images/writer_rafa.jpg'
        ]);

        // 3. Artikel

        // --- Data Science (Ricky) ---
        Article::create([
            'title' => 'Machine Learning untuk Pemula',
            'slug' => 'machine-learning',
            'content' => "Machine Learning adalah cabang dari kecerdasan buatan (AI) yang fokus pada pengembangan sistem yang mampu belajar dari data.
            Alih-alih diprogram secara eksplisit untuk melakukan tugas tertentu, sistem ini menggunakan algoritma dan model statistik untuk menganalisis dan menarik kesimpulan dari pola data.
            \n\nBagi pemula, memahami konsep dasar seperti supervised learning (pembelajaran terarah) dan unsupervised learning (pembelajaran tak terarah) adalah langkah awal yang krusial.
            Dalam supervised learning, model dilatih menggunakan data yang sudah diberi label, sedangkan unsupervised learning membiarkan model menemukan struktur tersembunyi dalam data tanpa label.",
            'image' => '/images/art_ds1.png',
            'post_date' => '2024-10-14',
            'category_id' => $cat1->id,
            'writer_id' => $w1->id,
            'is_popular' => true
        ]);
        Article::create([
            'title' => 'Deep Learning: Tren Masa Depan',
            'slug' => 'deep-learning',
            'content' => "Deep Learning, sebagai subbidang dari Machine Learning, telah merevolusi banyak industri dengan kemampuannya memproses data dalam skala besar menggunakan jaringan saraf tiruan (artificial neural networks).
             Teknologi ini berada di balik kemajuan pesat dalam pengenalan suara, visi komputer, dan pemrosesan bahasa alami.
             \n\nTren masa depan menunjukkan bahwa Deep Learning akan semakin terintegrasi dalam kehidupan sehari-hari, mulai dari kendaraan otonom hingga diagnosis medis yang lebih akurat.
             Namun, tantangan seperti kebutuhan komputasi yang besar dan transparansi model masih menjadi fokus penelitian utama saat ini.",
            'image' => '/images/art_ds2.png',
            'post_date' => '2024-10-15',
            'category_id' => $cat1->id,
            'writer_id' => $w1->id,
            'is_popular' => true
        ]);

        // --- Interactive Multimedia (Putri) ---
        Article::create([
            'title' => 'Human and Computer Interaction (HCI)',
            'slug' => 'hci-intro',
            'content' => "Human-Computer Interaction (HCI) adalah disiplin ilmu yang mempelajari desain dan penggunaan teknologi komputer, dengan fokus pada antarmuka antara manusia (pengguna) dan komputer.
            Tujuan utama HCI adalah membuat interaksi ini seefisien, seefektif, dan semudah mungkin.\n\nPentingnya HCI terletak pada pendekatannya yang berpusat pada pengguna.
            Dengan memahami kebutuhan, keterbatasan, dan preferensi pengguna, pengembang dapat menciptakan produk yang tidak hanya fungsional tetapi juga menyenangkan untuk digunakan. Hal ini mencakup aspek ergonomi, psikologi kognitif, dan desain antarmuka.",
            'image' => '/images/art_im1.png',
            'post_date' => '2024-11-01',
            'category_id' => $cat3->id,
            'writer_id' => $w2->id,
            'is_popular' => true
        ]);
        Article::create([
            'title' => 'Memahami User Experience (UX)',
            'slug' => 'user-experience-basic',
            'content' => "User Experience (UX) mencakup semua aspek interaksi pengguna akhir dengan perusahaan, layanannya, dan produknya.
            UX yang baik tidak hanya tentang desain visual yang menarik, tetapi juga tentang bagaimana produk tersebut 'terasa' saat digunakan.
            Apakah mudah dinavigasi? Apakah menyelesaikan masalah pengguna dengan cepat?\n\nProses desain UX melibatkan riset pengguna yang mendalam, pembuatan wireframe, prototyping, dan pengujian berulang.
            Tujuannya adalah untuk menghilangkan hambatan yang mungkin dialami pengguna dan menciptakan alur pengalaman yang mulus dan memuaskan dari awal hingga akhir.",
            'image' => '/images/art_im2.png',
            'post_date' => '2024-11-05',
            'category_id' => $cat3->id,
            'writer_id' => $w2->id,
            'is_popular' => false
        ]);

        // --- Network Security (Rafa) ---
        Article::create([
            'title' => 'Dasar-Dasar Network Security',
            'slug' => 'basic-network-security',
            'content' => "Keamanan jaringan (Network Security) terdiri dari kebijakan dan praktik yang diterapkan untuk mencegah dan memantau akses yang tidak sah, penyalahgunaan, modifikasi, atau penolakan jaringan komputer dan sumber daya yang dapat diakses jaringan.
            Ini melibatkan otorisasi akses ke data dalam jaringan, yang dikendalikan oleh administrator jaringan.
            \n\nAncaman terhadap keamanan jaringan datang dalam berbagai bentuk, mulai dari virus, worm, dan Trojan horse, hingga serangan yang lebih canggih seperti zero-day attacks dan ransomware. Memahami dasar-dasar firewall, enkripsi, dan VPN adalah langkah pertama yang penting dalam melindungi infrastruktur digital.",
            'image' => '/images/art_ns.png',
            'post_date' => '2024-10-20',
            'category_id' => $cat2->id,
            'writer_id' => $w3->id,
            'is_popular' => true
        ]);

        // --- Software Engineering (Ricky) ---
         Article::create([
            'title' => 'Metode Agile dalam Software Engineering',
            'slug' => 'agile-development',
            'content' => "Metode Agile adalah pendekatan pengembangan perangkat lunak yang menekankan pada fleksibilitas, kolaborasi tim, dan pengiriman produk secara bertahap namun cepat.
            Berbeda dengan metode tradisional 'Waterfall' yang linier, Agile memungkinkan tim untuk beradaptasi dengan perubahan kebutuhan klien di tengah proses pengembangan.
            \n\nKerangka kerja populer seperti Scrum dan Kanban adalah implementasi nyata dari filosofi Agile. Mereka menggunakan siklus pengembangan pendek yang disebut 'sprints' untuk secara teratur menghasilkan fitur yang dapat digunakan, memungkinkan umpan balik yang cepat dan perbaikan berkelanjutan.",
            'image' => '/images/art_se.png',
            'post_date' => '2024-11-08',
            'category_id' => $cat4->id,
            'writer_id' => $w1->id,
            'is_popular' => false
        ]);
    }
}
