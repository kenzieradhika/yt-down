# Saku

Web Laravel 13 untuk mengunduh satu video publik YouTube atau Shorts yang kamu miliki atau yang diizinkan untuk kamu unduh. Gunakan sesuai ketentuan layanan. Antarmuka Blade berbahasa Indonesia, tanpa build frontend atau database.

- MP3 dengan bitrate 128, 192, atau 320 kbps.
- MP4 H.264/AAC dengan tinggi maksimum 360p, 720p, atau 1080p. Sumber dengan resolusi lebih rendah tetap pada resolusi asal.
- Durasi maksimal 60 menit. yt-dlp menerima batas 500 MiB per aliran masukan, bukan batas total penggunaan disk. Siapkan beberapa GB ruang kosong.
- Hanya ID video yang diteruskan ke yt-dlp. Playlist, siaran yang sedang berlangsung, dan akses dengan akun tidak didukung.

## Menjalankan di Linux

Siapkan PHP CLI 8.4.1 atau lebih baru dalam seri 8.x dengan ekstensi Laravel termasuk mbstring dan XML, Composer 2, Node.js 24, Python 3.11+ dengan pipx, FFmpeg dan FFprobe. FFmpeg harus mendukung libmp3lame dan libx264.

```bash
git clone https://github.com/kenzieradhika/yt-down.git
cd yt-down
pipx install 'yt-dlp[default]'
export PATH="$HOME/.local/bin:$PATH"
yt-dlp --version
ffmpeg -version
node -v
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8000
```

Buka http://127.0.0.1:8000 dan tempel tautan. Untuk menjalankan ulang cukup pastikan PATH sudah benar dan jalankan perintah artisan serve. Simpan APP_KEY untuk instalasi yang sama.

## Pengujian dan batasan

Coba tautan di luar YouTube untuk memeriksa penolakan. Lalu gunakan video publik milik sendiri yang memiliki audio, unduh kedua format dan periksa codec dengan `ffprobe nama-file`. Uji lokal pengembangan memakai sumber sintetis sebagai pengganti pengambilan YouTube.

Jika gagal, lihat storage/logs/laravel.log dan periksa `pipx upgrade yt-dlp`. YouTube dapat membatasi akses dari jaringan tertentu. Kualitas audio mengikuti sumber.

Aplikasi dirancang untuk pemakaian lokal. Satu permintaan menunggu proses selesai dan browser menampung file sebelum menyimpan. Batas permintaan 6 per menit per IP. File sementara berada di storage/app/private dan dibersihkan setelah respons. Jika proses mati mendadak, cek sisa file saat server berhenti. Untuk layanan publik diperlukan pengaturan antrean, kuota disk, kontrol akses dan batas waktu yang sesuai. Jangan mengekspos server pengembangan ke internet.

Jika YouTube mengembalikan HTTP 429, Saku menjeda permintaan baru selama 5 menit di seluruh instalasi lokal. Jeda tetap berlaku setelah halaman dimuat ulang. Durasi ini ditentukan aplikasi dan tidak menjamin pembatasan YouTube selesai. Saku tidak mencoba ulang secara otomatis atau meminta cookie akun.
