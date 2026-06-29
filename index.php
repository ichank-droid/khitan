<?php
// Data undangan
$nama_anak = "Rafi Alghifari Putra Daulay";
$nama_ayah = "M. Ihsan Daulay, S. Ag";
$nama_ibu = "Sri Ramadhani, S. Ag";
$tanggal_acara = "7 Mei 2026";
$waktu_acara = "Jam 10.00 WIB s.d selesai";
$tempat_acara = "Dusun Abadi, GP Pondok Kemuning, Langsa";
$koordinat_maps = "4.462837920790401, 97.93926709727793";
$link_maps = "https://www.google.com/maps?q=4.462837920790401,97.93926709727793";
$ucapan_pembuka = "Assalamu'alaikum Warahmatullahi Wabarakatuh";
$ucapan_isi = "Dengan rahmat dan karunia Allah SWT, kami sekeluarga bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara syukuran Walimatul Khitan putra kami tercinta. Semoga kehadiran Bapak/Ibu/Saudara/i menjadi berkah dan menambah kebahagiaan kami sekeluarga. Khitanan adalah bagian dari sunnah yang kami laksanakan agar putra kami tumbuh menjadi pribadi yang bersih, beriman, dan berakhlak mulia.";
$ucapan_penutup = "Merupakan kehormatan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dalam acara tersebut. Atas perhatian dan kehadirannya kami ucapkan terima kasih.\nWassalamu'alaikum Warahmatullahi Wabarakatuh";

// Lokasi file
$foto_anak = "foto_rafi.jpg"; 
$file_musik = "Huwannur.mp3"; // Nama file musik Anda
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Walimatul Khitan - <?php echo $nama_anak; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#166534',
                        secondary: '#fef3c7',
                        accent: '#92400e',
                        soft: '#f8fafc'
                    },
                    fontFamily: {
                        arabic: ['"Amiri"', 'serif'],
                        utama: ['"Playfair Display"', 'serif'],
                        teks: ['"Poppins"', 'sans-serif']
                    },
                    animation: {
                        'fade-in': 'fadeIn 1.2s ease-in-out both',
                        'fade-in-up': 'fadeInUp 1.5s ease-in-out both',
                        'scale-in': 'scaleIn 1.3s ease-in-out both',
                        'bounce-slow': 'bounce 2s infinite',
                        'spin-slow': 'spin 5s linear infinite'
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        scaleIn: {
                            '0%': { opacity: '0', transform: 'scale(0.9)' },
                            '100%': { opacity: '1', transform: 'scale(1)' }
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri&family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        @layer utilities {
            .bg-gradasi-utama { background: linear-gradient(135deg, rgba(74, 242, 170, 0.3) 0%, rgba(255, 255, 255, 0.4) 50%, rgba(62, 212, 232, 0.3) 100%); }
            .bg-gradasi-pembuka { background: linear-gradient(135deg, rgba(74, 242, 170, 0.3) 0%, rgba(255, 255, 255, 0.4) 50%, rgba(62, 212, 232, 0.3) 100%); }
            .pattern-ornamen { background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23166534' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v 4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
            .border-ornamen { background: linear-gradient(white, white) padding-box, linear-gradient(135deg, #166534, #92400e) border-box; border: 3px solid transparent; }
            .frame-foto { @apply w-40 h-40 sm:w-48 sm:h-48 md:w-56 md:h-56; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 8px solid white; object-fit: cover; object-position: center top; }
            .text-responsive-title { @apply text-[clamp(1.6rem,4vw,2.8rem)]; }
            .text-responsive-subtitle { @apply text-[clamp(1.3rem,3vw,2.2rem)]; }
            .text-responsive-body { @apply text-[clamp(0.95rem,2vw,1.1rem)]; }
            .text-arabic-pembuka { @apply text-[clamp(1.4rem,4.5vw,2.5rem)]; }
            
            /* Musik Button Styling */
            .music-control { position: fixed; bottom: 20px; right: 20px; z-index: 100; }
        }
    </style>
</head>
<body class="bg-gradasi-utama min-h-screen pattern-ornamen">

    <!-- Audio Element -->
    <audio id="backsound" loop>
        <source src="<?php echo $file_musik; ?>" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>

    <!-- Tombol Musik (Floating) - Muncul setelah undangan dibuka -->
    <div id="btnMusik" class="music-control hidden">
        <button onclick="toggleMusic()" class="bg-primary text-white w-12 h-12 rounded-full shadow-lg flex items-center justify-center animate-spin-slow">
            <i id="musicIcon" class="fa fa-music"></i>
        </button>
    </div>

    <!-- Halaman Pembuka -->
    <div id="halamanPembuka" class="fixed inset-0 z-50 bg-gradasi-pembuka flex flex-col items-center justify-center p-4 sm:p-6 animate-fade-in">
        <div class="text-center w-full max-w-md px-3">
            <h2 class="font-arabic text-arabic-pembuka text-primary mb-3 sm:mb-4">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</h2>
            <p class="font-teks text-gray-600 text-responsive-body mb-6 sm:mb-8">Dengan menyebut nama Allah Yang Maha Pengasih lagi Maha Penyayang</p>
            
            <h1 class="font-utama text-[clamp(1.8rem,5vw,3.5rem)] font-bold text-primary mb-3 sm:mb-4">WALIMATUL KHITAN</h1>
            <div class="w-24 sm:w-32 h-1 bg-gradient-to-r from-primary to-accent mx-auto rounded-full mb-6 sm:mb-8"></div>
            
            <p class="font-teks text-gray-700 text-responsive-body mb-8 sm:mb-10 px-2">Kami mengundang Anda untuk menghadiri acara syukuran kami</p>
            
            <button onclick="bukaUndangan()" class="bg-primary hover:bg-primary/90 text-white font-teks font-semibold py-2.5 px-6 sm:py-3 sm:px-8 rounded-lg shadow-lg transition-all duration-300 animate-bounce-slow w-full max-w-xs">
                <i class="fa fa-envelope-open-o mr-2"></i> BUKA UNDANGAN
            </button>
        </div>
    </div>

    <!-- Halaman Isi Undangan -->
    <div id="halamanIsi" class="container mx-auto px-3 sm:px-4 py-5 sm:py-8 md:py-12 max-w-3xl opacity-0 invisible transition-all duration-700">
        <div class="bg-white/90 rounded-xl sm:rounded-2xl shadow-xl overflow-hidden border-ornamen backdrop-blur-sm">
            <div class="bg-primary/5 py-6 sm:py-8 px-4 sm:px-6 text-center">
                <h2 class="font-arabic text-[clamp(1.6rem,5vw,3rem)] text-primary mb-2">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</h2>
                <p class="font-teks text-gray-600 text-responsive-body">Dengan menyebut nama Allah Yang Maha Pengasih lagi Maha Penyayang</p>
            </div>

            <div class="px-4 sm:px-6 py-5 sm:py-6 text-center animate-fade-in-up" style="animation-delay: 0.3s">
                <h1 class="font-utama text-responsive-title font-bold text-primary mb-2 sm:mb-3">WALIMATUL KHITAN</h1>
                <div class="w-20 sm:w-24 h-1 bg-gradient-to-r from-primary to-accent mx-auto rounded-full mb-4 sm:mb-6"></div>
                <p class="font-teks text-gray-700 text-responsive-body mb-3 sm:mb-4">Putra Tercinta Kami</p>
                
                <div class="flex justify-center mb-5 sm:mb-6 animate-scale-in" style="animation-delay: 0.5s">
                    <div class="relative">
                        <div class="absolute -inset-1.5 sm:-inset-2 bg-gradient-to-r from-primary/30 to-accent/30 rounded-full blur-sm"></div>
                        <img 
                            src="<?php echo $foto_anak; ?>" 
                            alt="Foto <?php echo $nama_anak; ?>" 
                            class="relative rounded-full frame-foto"
                            onerror="this.src='https://via.placeholder.com/400?text=Foto+Rafi+Alghifari'"
                        >
                    </div>
                </div>

                <h2 class="font-utama text-responsive-subtitle font-semibold text-accent mb-2 sm:mb-2"><?php echo $nama_anak; ?></h2>
                <p class="font-teks text-gray-600 text-responsive-body">Putra dari Bapak <?php echo $nama_ayah; ?> dan Ibu <?php echo $nama_ibu; ?></p>
            </div>

            <div class="px-4 sm:px-6 py-5 sm:py-6 bg-secondary/20 animate-fade-in-up" style="animation-delay: 0.8s">
                <p class="font-teks text-gray-700 text-center text-responsive-body mb-4 sm:mb-5 italic"><?php echo $ucapan_pembuka; ?></p>
                <p class="font-teks text-gray-700 text-center leading-relaxed mb-5 sm:mb-6 text-responsive-body px-1 sm:px-0">
                    <?php echo $ucapan_isi; ?>
                </p>

                <div class="bg-white/80 rounded-lg sm:rounded-xl shadow-sm p-4 sm:p-6 my-6 sm:my-8 border border-primary/10 backdrop-blur-sm">
                    <h3 class="font-utama text-lg sm:text-xl font-semibold text-center text-primary mb-5 sm:mb-6">Waktu & Tempat Acara</h3>
                    <div class="flex items-center justify-center gap-2 sm:gap-3 mb-2 flex-wrap">
                        <i class="fa fa-calendar text-primary text-lg sm:text-xl"></i>
                        <p class="font-teks text-gray-800 text-responsive-body font-medium">Tanggal: <?php echo $tanggal_acara; ?></p>
                    </div>
                    <div class="flex items-center justify-center gap-2 sm:gap-3 mb-3 sm:mb-4 flex-wrap">
                        <i class="fa fa-clock-o text-primary text-lg sm:text-xl"></i>
                        <p class="font-teks text-gray-800 text-responsive-body font-medium"><?php echo $waktu_acara; ?></p>
                    </div>
                    <div class="flex items-start justify-center gap-2 sm:gap-3 mb-4 flex-wrap">
                        <i class="fa fa-map-marker text-primary text-lg sm:text-xl mt-1"></i>
                        <p class="font-teks text-gray-800 text-responsive-body text-center max-w-md">Tempat: <?php echo $tempat_acara; ?></p>
                    </div>
                    <div class="flex justify-center">
                        <a href="<?php echo $link_maps; ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 bg-primary/10 hover:bg-primary/20 text-primary font-medium py-2 px-4 rounded-lg transition-all duration-300 text-responsive-body">
                            <i class="fa fa-map-signs text-lg"></i>
                            <span>Lihat Lokasi di Google Maps</span>
                        </a>
                    </div>
                </div>

                <p class="font-teks text-gray-700 text-center leading-relaxed whitespace-pre-line text-responsive-body px-1 sm:px-0">
                    <?php echo $ucapan_penutup; ?>
                </p>
            </div>

            <div class="bg-primary/5 py-5 sm:py-6 px-4 sm:px-6 text-center animate-fade-in-up" style="animation-delay: 1.1s">
                <p class="font-teks text-gray-600 text-xs sm:text-sm">Keluarga Besar<br>Bapak <?php echo $nama_ayah; ?> & Ibu <?php echo $nama_ibu; ?></p>
            </div>
        </div>
    </div>

    <script>
        const audio = document.getElementById('backsound');
        const btnMusik = document.getElementById('btnMusik');
        const musicIcon = document.getElementById('musicIcon');

        // Fungsi untuk membuka isi undangan dan memutar musik
        function bukaUndangan() {
            // Putar musik
            audio.play().catch(error => {
                console.log("Autoplay dicegah oleh browser, musik akan diputar setelah interaksi.");
            });

            // Tampilkan tombol kontrol musik
            btnMusik.classList.remove('hidden');

            // Transisi halaman
            document.getElementById('halamanPembuka').style.opacity = '0';
            setTimeout(() => {
                document.getElementById('halamanPembuka').style.display = 'none';
                document.getElementById('halamanIsi').style.opacity = '1';
                document.getElementById('halamanIsi').style.visibility = 'visible';
                window.scrollTo(0, 0);
            }, 500);
        }

        // Fungsi Play/Pause Musik
        function toggleMusic() {
            if (audio.paused) {
                audio.play();
                musicIcon.classList.remove('fa-pause');
                musicIcon.classList.add('fa-music');
                btnMusik.firstElementChild.classList.add('animate-spin-slow');
            } else {
                audio.pause();
                musicIcon.classList.remove('fa-music');
                musicIcon.classList.add('fa-pause');
                btnMusik.firstElementChild.classList.remove('animate-spin-slow');
            }
        }
    </script>
</body>
</html>