<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - Puldapii App</title>

    <style>
        :root {
            --primary: #186450;
            --primary-light: #2f8f76;
            --soft: #f2fbfa;
            --border: #d6efeb;
            --text: #2b2b2b;
            --muted: #6b7280;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background:
                linear-gradient(180deg, #e9f8f6 0%, #ffffff 280px);
            color: var(--text);
            line-height: 1.8;
        }

        .page-header {
            padding: 34px 18px 24px;
            text-align: center;
        }

        .logo-wrap {
            width: 82px;
            height: 82px;
            margin: 0 auto 14px;
            background: #ffffff;
            border-radius: 50%;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(24, 100, 80, 0.12);
        }

        .logo-wrap img {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }

        .page-header h1 {
            margin: 0;
            font-size: 32px;
            color: var(--primary);
            font-weight: 800;
        }

        .page-header p {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 15px;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 0 18px 40px;
        }

        .card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.06);
        }

        .effective-date {
            display: inline-block;
            background: var(--soft);
            border: 1px solid var(--border);
            color: var(--primary);
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        h2 {
            margin-top: 32px;
            margin-bottom: 10px;
            font-size: 22px;
            color: var(--primary);
        }

        h3 {
            margin-top: 18px;
            margin-bottom: 6px;
            font-size: 17px;
            color: #1f2937;
        }

        p {
            margin: 8px 0;
            font-size: 15.5px;
        }

        ul {
            margin-top: 8px;
            padding-left: 22px;
        }

        li {
            margin-bottom: 6px;
            font-size: 15.5px;
        }

        .contact-box {
            margin-top: 14px;
            padding: 18px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        .contact-box p {
            margin: 4px 0;
        }

        a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            padding: 24px 12px 34px;
        }

        .back-login {
            display: inline-flex;
            margin-top: 18px;
            padding: 10px 18px;
            border-radius: 999px;
            background: var(--primary);
            color: #ffffff;
            font-size: 14px;
            text-decoration: none;
        }

        .back-login:hover {
            background: var(--primary-light);
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .page-header {
                padding-top: 26px;
            }

            .page-header h1 {
                font-size: 26px;
            }

            .card {
                padding: 22px;
                border-radius: 14px;
            }

            h2 {
                font-size: 19px;
            }

            p, li {
                font-size: 14.5px;
            }
        }
    </style>
</head>
<body>

    <header class="page-header">
        <div class="logo-wrap">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Puldapii App">
        </div>

        <h1>Kebijakan Privasi</h1>
        <p>Puldapii App - Platform Dakwah dan Pendidikan Islam Terpadu</p>

       
    </header>

    <main class="container">
        <section class="card">
            <div class="effective-date">
                Tanggal berlaku: 2 Juni 2026
            </div>

            <p>
                Puldapii App adalah aplikasi platform dakwah dan pendidikan Islam terpadu yang
                menyediakan layanan Al-Qur’an, Hadist, Dzikir & Doa, Jadwal Sholat, Data Khatib,
                Pemateri Kajian, Imam & Muadzin, Relawan, Konsultasi, Lokasi Kajian, Poster Dakwah,
                Tebar Buku, Produk, dan layanan terkait dakwah lainnya.
            </p>

            <p>
                Kami menghargai privasi pengguna dan berkomitmen untuk menjaga keamanan data yang
                digunakan di dalam aplikasi.
            </p>

            <h2>1. Informasi yang Kami Kumpulkan</h2>

            <p>
                Aplikasi Puldapii App dapat mengumpulkan beberapa jenis informasi sesuai fitur yang
                digunakan oleh pengguna, antara lain:
            </p>

            <h3>a. Informasi Akun</h3>
            <p>
                Jika pengguna membuat akun atau masuk ke aplikasi, kami dapat mengumpulkan informasi
                seperti nama, alamat email, nomor telepon, foto profil, atau informasi lain yang
                diberikan oleh pengguna.
            </p>

            <h3>b. Informasi Lokasi</h3>
            <p>
                Aplikasi dapat meminta akses lokasi untuk menampilkan jadwal sholat berdasarkan
                wilayah pengguna dan membantu menampilkan lokasi kajian atau layanan terdekat.
                Pengguna dapat menolak izin lokasi dan menggunakan lokasi secara manual jika fitur
                tersebut tersedia.
            </p>

            <h3>c. Informasi Konsultasi</h3>
            <p>
                Jika pengguna menggunakan fitur konsultasi, kami dapat mengumpulkan isi pesan,
                pertanyaan, atau informasi yang dikirimkan oleh pengguna untuk keperluan memberikan
                jawaban atau layanan konsultasi.
            </p>

            <h3>d. Informasi Relawan, Khatib, Pemateri, Imam, dan Muadzin</h3>
            <p>
                Jika pengguna mendaftar sebagai relawan, khatib, pemateri kajian, imam, atau muadzin,
                kami dapat mengumpulkan data yang diperlukan seperti nama, kontak, domisili, keahlian,
                pengalaman, dan informasi pendukung lainnya.
            </p>

            <h3>e. Informasi Transaksi atau Produk</h3>
            <p>
                Jika pengguna menggunakan fitur produk atau layanan terkait pembelian, kami dapat
                mengumpulkan informasi yang diperlukan untuk memproses pesanan, seperti nama, alamat,
                nomor kontak, detail pesanan, dan status transaksi.
            </p>

            <h3>f. Informasi Teknis</h3>
            <p>
                Aplikasi dapat mengumpulkan informasi teknis seperti jenis perangkat, sistem operasi,
                versi aplikasi, alamat IP, aktivitas penggunaan aplikasi, laporan error, dan data
                performa aplikasi untuk meningkatkan kualitas layanan.
            </p>

            <h2>2. Penggunaan Informasi</h2>

            <p>Informasi yang dikumpulkan digunakan untuk:</p>

            <ul>
                <li>Menyediakan dan menjalankan fitur aplikasi;</li>
                <li>Menampilkan jadwal sholat sesuai lokasi pengguna;</li>
                <li>Menampilkan lokasi kajian dan layanan dakwah;</li>
                <li>Memproses konsultasi pengguna;</li>
                <li>Mengelola data relawan, khatib, pemateri, imam, dan muadzin;</li>
                <li>Memproses layanan produk, pesanan, atau transaksi jika tersedia;</li>
                <li>Mengirim notifikasi terkait jadwal, informasi dakwah, kajian, atau pembaruan layanan;</li>
                <li>Meningkatkan keamanan, stabilitas, dan performa aplikasi;</li>
                <li>Mengembangkan fitur dan layanan aplikasi agar lebih baik.</li>
            </ul>

            <h2>3. Izin Aplikasi</h2>

            <p>Aplikasi Puldapii App dapat meminta beberapa izin perangkat, seperti:</p>

            <ul>
                <li>Lokasi: untuk jadwal sholat dan lokasi kajian;</li>
                <li>Notifikasi: untuk mengirim pengingat atau informasi penting;</li>
                <li>Penyimpanan atau media: jika pengguna mengunggah gambar, poster, dokumen, atau file tertentu;</li>
                <li>Kamera: jika diperlukan untuk mengunggah foto profil, bukti, atau dokumen pendukung.</li>
            </ul>

            <p>Izin hanya digunakan sesuai kebutuhan fitur aplikasi.</p>

            <h2>4. Pembagian Data kepada Pihak Ketiga</h2>

            <p>Kami tidak menjual data pribadi pengguna kepada pihak lain.</p>

            <p>
                Data pengguna dapat dibagikan kepada pihak ketiga hanya jika diperlukan untuk
                menjalankan layanan aplikasi, seperti layanan hosting, analitik, notifikasi,
                autentikasi, pembayaran, atau layanan teknis lainnya.
            </p>

            <p>
                Pihak ketiga tersebut hanya memproses data sesuai kebutuhan layanan dan kebijakan
                privasi masing-masing.
            </p>

            <h2>5. Keamanan Data</h2>

            <p>
                Kami berupaya melindungi data pengguna dari akses, penggunaan, perubahan, atau
                pengungkapan yang tidak sah. Namun, tidak ada sistem penyimpanan atau transmisi data
                melalui internet yang sepenuhnya aman.
            </p>

            <h2>6. Penyimpanan Data</h2>

            <p>
                Data pengguna disimpan selama masih diperlukan untuk menyediakan layanan aplikasi,
                memenuhi kewajiban hukum, menyelesaikan masalah, mencegah penyalahgunaan, atau
                meningkatkan layanan.
            </p>

            <p>
                Pengguna dapat meminta penghapusan data pribadi dengan menghubungi kami melalui
                kontak yang tersedia.
            </p>

            <h2>7. Privasi Anak-Anak</h2>

            <p>
                Puldapii App dapat digunakan oleh berbagai kalangan. Kami tidak secara sengaja
                mengumpulkan data pribadi anak-anak tanpa izin orang tua atau wali. Jika orang tua
                atau wali mengetahui bahwa anak memberikan data pribadi melalui aplikasi ini,
                silakan hubungi kami agar data tersebut dapat ditinjau atau dihapus.
            </p>

            <h2>8. Tautan dan Konten Pihak Ketiga</h2>

            <p>
                Aplikasi dapat menampilkan tautan, konten, atau layanan dari pihak ketiga. Kami tidak
                bertanggung jawab atas isi, keamanan, atau kebijakan privasi dari layanan pihak ketiga tersebut.
            </p>

            <h2>9. Perubahan Kebijakan Privasi</h2>

            <p>
                Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu. Perubahan akan
                ditampilkan pada halaman ini dengan memperbarui tanggal berlaku.
            </p>

            <h2>10. Kontak</h2>

            <p>
                Jika Anda memiliki pertanyaan, permintaan penghapusan data, atau keluhan terkait
                privasi, silakan hubungi kami melalui:
            </p>

            <div class="contact-box">
                <p><strong>Email:</strong> <a href="mailto:binabbastv@gmail.com">binabbastv@gmail.com</a></p>
                <p><strong>Nama Aplikasi:</strong> Puldapii App</p>
                <p><strong>Pengembang:</strong> PULDAPII</p>
            </div>
        </section>
    </main>

    <footer class="footer">
    <a href="#"
       onclick="event.preventDefault(); if (document.referrer) { window.history.back(); } else { window.location.href='{{ Auth::check() ? url('/admin') : route('login') }}'; }"
       style="font-size: 13px; font-weight: 500; color: #6b7280;">
        Kembali
    </a>

    <div style="margin-top: 8px;">
        © {{ date('Y') }} Puldapii App. Seluruh hak cipta dilindungi.
    </div>
</footer>

</body>
</html>