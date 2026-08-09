<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Support\Str;

class CandidateSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Calon Ketua Wilayah GenBI Sulsel
        $wilayahCandidates = [
            [
                'name' => 'Muhammad Rifqi Ramadhan',
                'type' => 'wilayah',
                'campus' => null,
                'nomor_urut' => 1,
                'nim' => '60200121045',
                'faculty' => 'Teknik Informatika - UNM',
                'vision' => 'Mewujudkan GenBI Sulsel yang progresif, inklusif, berdaya saing global, serta menjadi katalisator edukasi Kebanksentralan & Rupiah di Sulawesi Selatan.',
                'mission' => "1. Meningkatkan sinergi antar komisariat (UINAM, UNM, UNHAS).\n2. Memperkuat program kerja pengabdian masyarakat berbasis UMKM Digital.\n3. Optimalisasi leadership & personal growth anggota GenBI.",
                'slogan' => 'Bersama GenBI, Beraksi untuk Negeri!',
                'photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=500&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Andi Nurul Annisa',
                'type' => 'wilayah',
                'campus' => null,
                'nomor_urut' => 2,
                'nim' => '09120210088',
                'faculty' => 'Manajemen Ekonomi - UNHAS',
                'vision' => 'Membangun GenBI Sulsel sebagai wadah kepemimpinan muda berintegritas tinggi, inovatif, dan berdedikasi untuk kemajuan ekonomi digital Sulawesi Selatan.',
                'mission' => "1. Mendorong akselerasi literasi Keuangan Digital & QRIS di masyarakat.\n2. Mengembangkan program kolaborasi riset & pengabdian lintas kampus.\n3. Mempererat asas kekeluargaan & profesionalisme seluruh energi muda GenBI.",
                'slogan' => 'Energi Muda, Karya Nyata!',
                'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Fathurrahman Al-Ghazali',
                'type' => 'wilayah',
                'campus' => null,
                'nomor_urut' => 3,
                'nim' => '105721110521',
                'faculty' => 'Hukum Ekonomi Syariah - UINAM',
                'vision' => 'Transformasi GenBI Sulsel yang adaptif, kolaboratif, dan berdampak nyata bagi penguatan ekonomi rakyat dan Bank Indonesia.',
                'mission' => "1. Digitalisasi sistem administrasi & komunikasi GenBI Sulsel.\n2. Gerakan Sosial Berkelanjutan GenBI Peduli Ummat & Lingkungan.\n3. Peningkatan kualitas capacity building bagi awardee Bank Indonesia.",
                'slogan' => 'Inovasi Tanpa Batas, Solusi untuk Sulsel!',
                'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&auto=format&fit=crop&q=80',
            ],
        ];

        // 2. Calon Ketua Komisariat UINAM
        $uinamCandidates = [
            [
                'name' => 'Ahmad Syahrul Mubaraq',
                'type' => 'komisariat',
                'campus' => 'uinam',
                'nomor_urut' => 1,
                'nim' => '40300122019',
                'faculty' => 'Komunikasi & Penyiaran Islam',
                'vision' => 'Menjadikan GenBI Komisariat UINAM sebagai pilar pengabdian berlandaskan nilai-nilai keislaman dan keunggulan akademis.',
                'mission' => "1. Menggagas GenBI Mengajar ke pesantren dan sekolah pelosok.\n2. Branding media sosial komisariat yang kreatif & edukatif.",
                'slogan' => 'Santun Berkarya, Unggul Memimpin!',
                'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=500&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Siti Mawaddah Azzahra',
                'type' => 'komisariat',
                'campus' => 'uinam',
                'nomor_urut' => 2,
                'nim' => '50100122044',
                'faculty' => 'Perbankan Syariah',
                'vision' => 'Mewujudkan GenBI UINAM yang solid, produktif, dan menjadi pelopor sosial-ekonomi syariah di Makassar.',
                'mission' => "1. Pelatihan kewirausahaan muda mahasiswa UINAM.\n2. Sosialisasi Kebank-sentralan & Cinta Bangga Paham Rupiah.",
                'slogan' => 'Mandiri, Relevan, & Berdampak!',
                'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=500&auto=format&fit=crop&q=80',
            ],
        ];

        // 3. Calon Ketua Komisariat UNM
        $unmCandidates = [
            [
                'name' => 'Bintang Putra Perdana',
                'type' => 'komisariat',
                'campus' => 'unm',
                'nomor_urut' => 1,
                'nim' => '210209501012',
                'faculty' => 'Pendidikan Teknik Elektro',
                'vision' => 'GenBI UNM Terdepan dalam Inovasi Pendidikan dan Pengabdian Berbasis Teknologi.',
                'mission' => "1. Program GenBI Tech & Edukasi Digital Kampus UNM.\n2. Membangun ruang apresiasi seni & kreativitas anggota.",
                'slogan' => 'Cerdas, Kreatif, & Berkarakter!',
                'photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=500&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Dian Sastro Wardani',
                'type' => 'komisariat',
                'campus' => 'unm',
                'nomor_urut' => 2,
                'nim' => '210204502088',
                'faculty' => 'Pendidikan Bahasa Inggris',
                'vision' => 'Membangun GenBI UNM yang responsif, kekeluargaan, dan berprestasi hingga tingkat internasional.',
                'mission' => "1. GenBI Global Talk & English Public Speaking Workshop.\n2. Pemberdayaan komunitas desa binaan GenBI UNM.",
                'slogan' => 'Karakter Utama, Prestasi Mendunia!',
                'photo' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=500&auto=format&fit=crop&q=80',
            ],
        ];

        // 4. Calon Ketua Komisariat UNHAS
        $unhasCandidates = [
            [
                'name' => 'Reza Fahlevi Alamsyah',
                'type' => 'komisariat',
                'campus' => 'unhas',
                'nomor_urut' => 1,
                'nim' => 'D021201045',
                'faculty' => 'Teknik Mesin UNHAS',
                'vision' => 'GenBI UNHAS Sinergis: Mengabdi dengan Sains, Memimpin dengan Hati.',
                'mission' => "1. Inovasi teknologi tepat guna untuk desa pesisir Sulsel.\n2. Kolaborasi dengan lembaga riset & BI Institute.",
                'slogan' => 'Maritim Tangguh, GenBI Hebat!',
                'photo' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=500&auto=format&fit=crop&q=80',
            ],
            [
                'name' => 'Nabila Putri Melati',
                'type' => 'komisariat',
                'campus' => 'unhas',
                'nomor_urut' => 2,
                'nim' => 'A011211099',
                'faculty' => 'Kedokteran Umum UNHAS',
                'vision' => 'Menjadikan GenBI UNHAS pelopor kesehatan masyarakat & edukasi kebanksentralan di Maros-Makassar.',
                'mission' => "1. GenBI Sehat: Bakti Sosial & Edukasi Gizi Anak Desa.\n2. Penguatan sinergitas antar awardee beasiswa BI.",
                'slogan' => 'Sehatkan Negeri, Bangkitkan Ekonomi!',
                'photo' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=500&auto=format&fit=crop&q=80',
            ],
        ];

        // Insert all candidate data
        $all = array_merge($wilayahCandidates, $uinamCandidates, $unmCandidates, $unhasCandidates);
        foreach ($all as $c) {
            Candidate::create($c);
        }

        // Generate initial realistic sample votes for quick polling demo
        $wilayahDB = Candidate::where('type', 'wilayah')->get();
        $uinamDB = Candidate::where('type', 'komisariat')->where('campus', 'uinam')->get();
        $unmDB = Candidate::where('type', 'komisariat')->where('campus', 'unm')->get();
        $unhasDB = Candidate::where('type', 'komisariat')->where('campus', 'unhas')->get();

        // Sample voters simulation
        for ($i = 1; $i <= 45; $i++) {
            $token = 'DEMO-VOTER-' . Str::upper(Str::random(6));
            
            // Random vote for Wilayah
            $wChosen = $wilayahDB->random();
            Vote::create([
                'voter_token' => $token,
                'candidate_id' => $wChosen->id,
                'category' => 'wilayah',
                'campus' => null,
                'ip_address' => '127.0.0.1'
            ]);

            // Random campus
            $campus = ['uinam', 'unm', 'unhas'][rand(0, 2)];
            $kCandidates = match($campus) {
                'uinam' => $uinamDB,
                'unm' => $unmDB,
                'unhas' => $unhasDB,
            };

            $kChosen = $kCandidates->random();
            Vote::create([
                'voter_token' => $token,
                'candidate_id' => $kChosen->id,
                'category' => 'komisariat',
                'campus' => $campus,
                'ip_address' => '127.0.0.1'
            ]);
        }
    }
}
