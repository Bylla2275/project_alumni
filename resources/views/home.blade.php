<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Home - SMA Lughatul Quran</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 340px;
            background: rgba(0, 100, 0, 0.85);
            color: white;
            padding: 30px;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.25);
            border-radius: 0;
            backdrop-filter: blur(6px);
        }

        .user-profile {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .user-avatar {
            width: 100px;
            height: 100px;
            min-width: 90px;
            min-height: 90px;
            border-radius: 50%;
            background-color: #ccc;
            margin-right: 15px;
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .user-info h3 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .user-info p {
            font-size: 14px;
            opacity: 0.9;
            line-height: 1.3;
        }

        .menu {
            list-style: none;
            flex-grow: 1;
            margin-top: 10px;
        }

        .menu li {
            margin-bottom: 15px;
            padding: 12px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: flex;
            align-items: center;
        }

        .menu li:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }

        .menu li i {
            margin-right: 15px;
            font-size: 20px;
        }

        .menu li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            flex-grow: 1;
        }

        .logout {
            margin-top: 40px;
            align-self: center;
            width: 100%;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.1);
            padding: 10px 0;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s ease;
        }

        .logout:hover {
            background-color: rgba(255, 255, 255, 0.25);
        }

        .logout i {
            margin-right: 8px;
            font-size: 20px;
        }

        .logout a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
        }

        .main-content {
            flex-grow: 1;
            background-color: rgba(255, 255, 255, 0.6);
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-y: auto;
            backdrop-filter: blur(4px);
        }

        .header {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin-bottom: 30px;
            text-align: center;
        }

        .school-logo {
            width: 220px;
            height: auto;
            margin-right: 30px;

        }

        .welcome-text {
            font-size: 28px;
            font-weight: bold;
            color: #000;
            text-align: center;
            line-height: 1.4;

        }

        .buttons-container {
            display: flex;
            gap: 20px;
            margin: 30px 0;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn {
            padding: 15px 30px;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            min-width: 200px;
            text-align: center;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background: linear-gradient(to right, #00aa00, #00cc00);
            color: white;
        }

        .btn-primary i {
            margin-right: 10px;
            font-size: 25px;
        }

        .info-section,
        .history-section {
            width: 80%;
            max-width: 900px;
            margin: 20px auto;
            text-align: center;
        }

        .section-title {
            font-size: 22px;
            font-weight: bold;
            color: white;
            background: linear-gradient(to right, #006400, #00a000);
            border-radius: 8px;
            padding: 10px;
            margin-top: 20px;
        }

        .info-box {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 20px;
            margin-top: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            font-size: 16px;
            line-height: 1.6;
            color: #000;
        }

        .history-text {
            text-align: justify;
        }

        footer {
            background: #006400;
            color: white;
            text-align: center;
            padding: 10px;
            font-size: 14px;
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 999;
        }

        footer p {
            margin: 0 auto;
            text-align: center;
            width: fit-content;
        }
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="user-profile">
            <div class="user-avatar">
                <img id="userAvatar" src="https://via.placeholder.com/70" alt="User Avatar">
            </div>
            <div class="user-info">
                <h3 id="userRole">Role</h3>
                <p id="userName">Username</p>
                <p id="userEmail">email@example.com</p>
            </div>
        </div>

        <ul class="menu">
            <li><i class="fas fa-user"></i><a href="{{ route('my-profile') }}">Profile</a></li>
            <li><i class="fas fa-home"></i><a href="#">Home</a></li>
            <li><i class="fas fa-graduation-cap"></i><a id="activityLink" href="#">Alumni Activity</a></li>
            <li><i class="fas fa-lock"></i><a href="{{ route('change-password') }}">Change Password</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="header">
            <img src="SMALQ.png" alt="Logo SMA Lughatul Quran" class="school-logo">
            <div class="welcome-text">WELCOME TO<br>SMA LUGHATUL QURAN</div>
        </div>

        <div class="buttons-container">
            <button id="kaunselingBtn" class="btn btn-primary">
                <i class="fas fa-brain"></i> COUNSELING UNIT
            </button>

            <button class="btn btn-primary" onclick="window.location.href='{{ route('kaunseling.senarai') }}'">
                <i class="fas fa-users"></i> LIST OF ALUMNI NAMES
            </button>
        </div>

        <div class="info-section">
            <marquee class="section-title">VISI</marquee>
            <div class="info-box">“PENDIDIKAN BERKUALITI INSAN TERDIDIK NEGARA SEJAHTERA”</div>

            <marquee class="section-title" direction="right">MISI</marquee>
            <div class="info-box">“MELESTARIKAN SISTEM PENDIDIKAN YANG BERKUALITI UNTUK MEMBANGUNKAN POTENSI INDIVIDU
                BAGI MEMENUHI ASPIRASI NEGARA”</div>

            <marquee class="section-title">MOTTO</marquee>
            <div class="info-box">“DENGAN ILMU TERCAPAI CITA-CITA”</div>

            <marquee class="section-title" direction="right">SLOGAN</marquee>
            <div class="info-box">“PIOUS & WISE”</div>
        </div>

        <div class="history-section">
            <marquee class="section-title">SCHOOL HISTORY</marquee>
            <div class="info-box history-text">
                Sejarah penubuhan Sekolah Menengah Agama Lughatul Quran ( SMALQ ), yang dulunya dikenali sebagai
                Madrasah Lughatul Quran menyimpan memori yang tersendiri. Segala pengorbanan dan perjuangan pengasasnya
                menjadi titik tolak kewujudan sekolah yang tersohor di negeri Johor sehingga kini.

                Dalam kajian soal selidik yang dilakukan oleh Ahli Jawatankuasa Sejarah Sekolah, Madrasah Loghatul Quran
                diasaskan oleh Allahyarham Syed Idrus Bin Syed Abdullah Al-Habsyee atau panggilan ringkasnya Syed Idrus
                Al Habsyee (1910 -1973). Panggilan mesranya pula ialah Habib Idrus. Allahyarham dilahirkan di Johor
                Baharu pada tahun 1910 dalam keluarga Arab yang berasal dari Hadramaut. Ayahnya Syed Abdullah Bin Jaafar
                Al-Habsyee berhijrah ke Johor dari Hadramaut pada penghujung kurun ke-18 semasa pemerintahan Sultan Abu
                Bakar kerana menjalankan perniagaan.

                Allahyarham adalah individu yang bertanggungjawab dalam membina dan mengasaskan Madrasah Lughatul Quran
                dengan sokongan Pejabat Agama Islam Johor di bawah kelolaan Syed Othman Bin Ali Al-Idrus iaitu Pemeriksa
                Sekolah-Sekolah Arab Johor dan Tuan Haji Salleh Bin Othman iaitu Pengelola Pelajaran Agama Islam (
                Bahagian perhubungan Sekolah-sekolah Agama Rakyat Persekutuan Tanah Melayu).

                Pada awal pembukaannya, Madrasah Lughatul Quran hanya mempunyai satu kelas sahaja. Kelas ini beroperasi
                apabila Allahyarham Syed Idrus menumpang satu bilik di madrasah milik Allahyarham Cikgu Mohd. Yassin
                (bapa Tan Sri Muhyddin Bin Yassin) iaitu Madrasah Saadiah. Namun begitu, keadaan tidak mengizinkan.
                Allahyarham Syed Idrus telah memindahkan Madrasah Lughatul Quran ke rumahnya sendiri iaitu di nombor 18,
                Jalan Ibrahim, Muar. Allahyarham telah mengadakan kelas di tingkat bawah rumahnya manakala di tingkat
                atas, beliau dan keluarganya menetap.

                Pertambahan pelajar semakin meningkat, lantaran itu Ahli Jawatankuasa Lajnah telah membincangkan
                pembinaan sekolah untuk pelajar-pelajar. Ahli Jawatankuasa pada ketika itu lebih kurang seramai 15
                orang. Ketika itu isteri Allahyarham Syed Idrus amat bermulia hati untuk mewakafkan sebahagian tanahnya
                untuk dijadikan tapak bangunan Madrasah Lughatul Quran dan sebahagian lagi disewakan.

                Keluasan tanah itu dari Jalan Ibrahim hingga ke Jalan Meriam. Tanah itu telah diwakafkan pada 13
                Rabiulawal 1378 H. Oleh itu, tapak asal pembinaan Madrasah Lughatul Quran yang pertama adalah di Jalan
                Meriam (bersebelahan dengan Sek. Men. Keb. Sri Muar).

                Madrasah Lughatul Quran telah dibuka secara rasmi pada 16 September 1959 bersamaan 13 Rabiul Awal 1379
                H. Tanah yang telah diwakafkan oleh keluarga isteri Syed Idrus iaitu Sharifah Syifa’ bte Syed Hassan
                Al-Jufri telah didirikan bangunan yang mengandungi dua kelas iaitu satu kelas untuk pelajar lelaki dan
                satu kelas untuk pelajar perempuan. Pada ketika itu, rumah Syed Idrus di Jalan Ibrahim telah dijadikan
                asrama perempuan, manakala rumah Allahyarham Syed Ahmad Bin Syed Idrus Al-Habsyi telah dijadikan asrama
                sementara untuk pelajar lelaki. Apabila madrasah telah siap dibina, asrama pelajar lelaki telah
                dipindahkan ke sebuah bilik di bangunan masrasah di Jalan Meriam.

                Untuk membina bangunan sekolah, Allahyarham bersama-sama dengan beberapa orang rakannya, iaitu
                Allahyarham Tuan Haji Naim bin Haji Yahya, Allahyarham Dato, Haji Sairan Bin Sabtu’, Allahyarham Hj.
                Jaafar Bin Ishak, Allahyarham Haji Abd.Rahman Bin Baba (Bapa mertua Haji Abdullah Bin Ibrahim), telah
                berusaha mengumpulkan derma dengan menjelajah seluruh negeri di Tanah Melayu. Manakala Tuan Haji
                Abdullah Bin Ibrahim banyak menyumbangkan derma berbentuk wang ringgit, memandangkan beliau menjawat
                jawatan sebagai Pengarah Kebajikan Masyarakat di Melaka ketika itu.

                Pernah satu ketika, Allahyarham Syed Idrus bersama rakan-rakannya mengadakan ceramah sehingga ke negeri
                Kedah. Selesai sahaja ceramah, beliau mengambil serbannya dan membentangkannya di tengah masjid sambil
                berkata “ Belilah saham akhirat”. Selesai sahaja beliau mengungkapkan kata-kata itu, jemaah masjid terus
                menghulurkan derma masing-masing dengan rela hati. Ini semua dilakukan adalah untuk memperoleh jariah
                yang berpanjangan bagi menyediakan tempat untuk masyarakat menuntut ilmu, terutamanya ilmu agama. Hasil
                kutipan derma ikhlas itu, membolehkan beliau mengumpul duit untuk membina Madrasah Lughatul Quran.

                Pada masa yang sama, seorang alim iaitu Haji Mohd. Salleh Bin Haji Ahmad (Penolong Pemeriksa
                Sekolah-sekolah Agama Johor Utara) sudi mewakafkan tanahnya di Parit Buah Keras, Parit Peropok Jalan
                Temenggong Ahmad, Muar pada 18 Januari 1961 bersamaan 1 Sha’ban 1380 H. Hal ini disebabkan kerana
                berlaku pertambahan pelajar di Madrasah Lughatul Quran. Oleh itu, pewasiat telah mencadangkan agar
                ditubuhkan cawangan Madrasah Lughatul Quran untuk pelajar perempuan di Parit Peropok. Namun, hasrat
                beliau tidak dapat ditunaikan kerana pengasingan madrasah lelaki dan perempuan menyukarkan pihak
                pentadbiran madrasah untuk mengendalikan urusan pemantauan dan kawalan terhadap pelajar. Kini, tanah
                wakaf itu berada di bawah pengawasan Majlis Agama Islam Johor (MAIJ) sepenuhnya.

                Allahyarham Syed Idrus Al-Habsyee berasal dari keturunan Rasullulah S.A.W di Hadramaut merupakan
                penasihat madrasah, mudir dan tenaga pengajar utama ketika itu. Kumpulan Lajnah pertama bersama-sama
                dengan Allahyarham Dato’ Sairan Bin Sabtu, Allahyarham Haji Naim Bin Haji Yahya, Allahyarham Haji Jaafar
                Bin Ishak, Allahyarham Abd.Rahman Bin Baba ( Hj. Dol ) dan beberapa tokoh lagi merupakan rakan dan Ahli
                Jawatankuasa madrasah yang memperjuangkan penubuhan Madrasah Lughatul Quran sejak awal lagi. Guru-guru
                yang ada pada ketika itu ialah Syed Alwi, Syed Adam Al-Habsyee, Syed Mustafa Bin Hamzah, Syed Zain,
                Syarifah Hendon, Syarifah Zaiton dan seorang kerani iaitu Syed Ahmad bin Syed Idrus Al-Habsyee.
                Satu-satunya guru yang berbangsa Melayu yang berjaya melepasi temuduga ketika itu ialah Ustaz Mokhtar
                Lopi bin Mohd. Lahum pada bulan Januari 1962. Namun begitu, Ustaz Mokhtar hanya mengajar sehingga tahun
                1964. Keadaan ini disebabkan beliau ditawarkan mengajar di Madrasah Saadiah untuk menggantikan seorang
                guru yang sedang sakit iaitu Ustaz Ikhwan bin Jufri (Ahmad bin Jupre).

                Kemajuan madrasah terus di pantau oleh Kementerian Pelajaran Kuala Lumpur. Sehingga tahun 1963, pihak
                kementerian telah melakukan pemantauan sebanyak dua kali. Berikut adalah butiran cacatan yang ditulis
                dalam BUKU PELAWAT ketika lawatan kali kedua oleh pihak Kementerian Pelajaran.
            </div>
        </div>
    </main>

    <footer>
        Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
    </footer>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <script>
        window.onload = function() {
            const kaunselingBtn = document.getElementById("kaunselingBtn");

            fetch('/api/user') // 🔁 DIUBAH
                .then(response => response.json())
                .then(data => {
                    if (data.status !== 'success') {
                        window.location.href = '/login';
                        return;
                    }

                    const loggedInUser = data.user;

                    document.getElementById("userName").textContent = loggedInUser.fullname ||
                        "Nama Tidak Dikenali";
                    document.getElementById("userEmail").textContent = loggedInUser.email || "Tiada Emel";
                    document.getElementById("userRole").textContent = loggedInUser.role ? loggedInUser.role
                        .toUpperCase() : "USER";
                    document.getElementById("userAvatar").src = loggedInUser.image ? loggedInUser.image :
                        "https://via.placeholder.com/70";

                    const activityLink = document.getElementById("activityLink");
                    if (loggedInUser.role === "admin") activityLink.href = "/admin/aktiviti";
                    else if (loggedInUser.role === "alumni") activityLink.href = "/alumni/aktiviti";
                    else activityLink.href = "/student/aktiviti";

                    const menu = document.querySelector('.menu');
                    const viewMaterialLink =
                        `<li><i class="fas fa-book"></i><a href="/unit_kaunseling/material_list">Material List</a></li>`;
                    menu.insertAdjacentHTML('beforeend', viewMaterialLink);

                    // Tambah butang admin (jika admin)
                    if (loggedInUser.role === "admin") {
                        const adminLinks =
                            `<li><i class="fas fa-file-upload"></i><a href="/unit_kaunseling/bahan/upload">Upload Materials</a></li>`;
                        menu.insertAdjacentHTML('beforeend', adminLinks);
                    }

                    // 🔑 Tambah butang Logout untuk SEMUA role
                    const logoutLink =
                        `<li style="margin-top: 30px; padding: 0;">
        <div class="logout" onclick="logoutUser()" style="margin-top: 0; width: 100%; padding: 10px 0;">
            <i class="fas fa-sign-out-alt"></i>
            <a href="#" style="color: white; text-decoration: none; font-size: 16px; font-weight: 500;">Logout</a>
        </div>
    </li>`;
                    menu.insertAdjacentHTML('beforeend', logoutLink);

                    if (kaunselingBtn) {
                        kaunselingBtn.onclick = () => window.location.href = "/unit_kaunseling";
                    }
                })
                .catch(() => window.location.href = '/login');
        };

        function logoutUser() {
            fetch('/logout') // 🔁 DIUBAH
                .then(() => window.location.href = '/login')
                .catch(() => window.location.href = '/login');
        }
    </script>

    <!-- Chatbase Embed Script -->
    <script>
        (function() {
            if (!window.chatbase || window.chatbase("getState") !== "initialized") {
                window.chatbase = (...arguments) => {
                    if (!window.chatbase.q) {
                        window.chatbase.q = []
                    }
                    window.chatbase.q.push(arguments)
                };
                window.chatbase = new Proxy(window.chatbase, {
                    get(target, prop) {
                        if (prop === "q") {
                            return target.q
                        }
                        return (...args) => target(prop, ...args)
                    }
                })
            }
            const onLoad = function() {
                const script = document.createElement("script");
                script.src = "https://www.chatbase.co/embed.min.js";
                script.id = "l7vwUtP1NoJNQaF-XMfdb";
                script.domain = "www.chatbase.co";
                document.body.appendChild(script)
            };
            if (document.readyState === "complete") {
                onLoad()
            } else {
                window.addEventListener("load", onLoad)
            }
        })();
    </script>

</body>

</html>
