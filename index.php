<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Daily Journal by kelvin</title>
    <link rel="icon" href="img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .article-img {
            height: 200px;
        }

        .gallery-img {
            max-height: 520px;
        }

        .profile-img {
            width: 200px;
            height: 200px;
        }

        #scrollTop {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 99;
            width: 45px;
            height: 45px;
        }
    </style>
</head>
<body id="body" class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold text-dark fs-5" href="#">My Daily Journal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link text-secondary" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary" href="#article">Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary" href="#schedule">schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary" href="#aboutme">About me</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary" href="login.php" target="_blank">Login</a>
                    </li>
                    <li class="nav-item d-flex gap-1">
                        <button id="darkBtn" type="button" class="btn btn-dark" title="Dark">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                        <button id="lightBtn" type="button" class="btn btn-danger" title="Light">
                            <i class="bi bi-brightness-high-fill"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="hero" class="bg-info-subtle py-5">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-md-7 mb-4 mb-md-0">
                    <h1 class="fw-bold display-5 mb-3 text-dark theme-title">Welcome Explore wonders, capture paradise, everyday</h1>
                    <p class="fs-4 text-secondary theme-text">Menikmati dan mengagumi seluruh pesona keindahan alam Indonesia dari Sabang sampai Merauke</p>
                    <h6 class="fw-normal text-dark theme-title mt-3">
                        <span id="tanggal"></span>
                        <span id="jam"></span>
                    </h6>
                </div>
                <div class="col-md-5 text-center">
                    <img src="img/wisatabali.jpg" class="img-fluid shadow-sm rounded object-fit-cover" alt="Polaroid photo">
                </div>
            </div>
        </div>
    </section>

    <section id="article" class="py-5">
        <div class="container">
            <h1 class="text-center fw-bold mb-5 display-5 text-dark theme-title">Article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
                <div class="col">
                    <div class="card h-100 shadow-sm border-light-subtle theme-card">
                        <img src="img/pantaituai.jpg" class="card-img-top object-fit-cover article-img" alt="Tual">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-center mb-3">Tual</h5>
                            <p class="card-text text-secondary small theme-text">
                                Tual adalah sebuah kota kecil yang terletak di Maluku Tenggara, tepatnya di Pulau Kei Kecil. Tual menyimpan pesona alam bawah laut yang luar biasa, dengan keindahan terumbu karang dan keanekaragaman hayati laut yang memukau. Destinasi ini cocok untuk para pecinta diving dan snorkeling karena kejernihan airnya yang luar biasa.
                            </p>
                        </div>
                        <div class="card-footer bg-light text-muted text-center py-2 border-0 theme-footer">
                            <small>Last updated 3 mins ago</small>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm border-light-subtle theme-card">
                        <img src="img/monasjakarta.jpg" class="card-img-top object-fit-cover article-img" alt="Monas Jakarta">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-center mb-3">Monas Jakarta</h5>
                            <p class="card-text text-secondary small theme-text">
                                Monumen Nasional yang disingkat dengan Monas atau Tugu Monas adalah monumen peringatan setinggi 132 meter (433 kaki), terletak tepat di tengah Lapangan Medan Merdeka, Jakarta Pusat.
                            </p>
                        </div>
                        <div class="card-footer bg-light text-muted text-center py-2 border-0 theme-footer">
                            <small>Last updated 3 mins ago</small>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm border-light-subtle theme-card">
                        <img src="img/pantairajaempat.jpeg" class="card-img-top object-fit-cover article-img" alt="Pantai Raja Ampat">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-center mb-3">Pantai Raja Ampat</h5>
                            <p class="card-text text-secondary small theme-text">
                                Kepulauan Raja Ampat adalah gugusan kepulauan yang berlokasi di barat bagian Semenanjung Kepala Burung (Vogelkoop) Pulau Papua.
                            </p>
                        </div>
                        <div class="card-footer bg-light text-muted text-center py-2 border-0 theme-footer">
                            <small>Last updated 3 mins ago</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                <div class="col">
                    <div class="card h-100 shadow-sm border-light-subtle theme-card">
                        <img src="img/wisatabali.jpg" class="card-img-top object-fit-cover article-img" alt="Wisata Bali">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-center mb-3">Wisata Bali</h5>
                            <p class="card-text text-secondary small theme-text">
                                Pantai Kuta adalah salah satu pantai yang terletak di Kecamatan Kuta Selatan, Kabupaten Badung, Provinsi Bali, Indonesia.
                            </p>
                        </div>
                        <div class="card-footer bg-light text-muted text-center py-2 border-0 theme-footer">
                            <small>Last updated 5 mins ago</small>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm border-light-subtle theme-card">
                        <img src="img/wisataborobudur.jpg" class="card-img-top object-fit-cover article-img" alt="Wisata Borobudur">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-center mb-3">Wisata Borobudur</h5>
                            <p class="card-text text-secondary small theme-text">
                                Candi Borobudur adalah sebuah candi Buddha yang terletak di Borobudur, Magelang, Jawa Tengah, Indonesia. Candi ini terletak kurang lebih 100 km di sebelah barat daya Semarang.
                            </p>
                        </div>
                        <div class="card-footer bg-light text-muted text-center py-2 border-0 theme-footer">
                            <small>Last updated 5 mins ago</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="bg-primary-subtle py-5">
        <div class="container py-3">
            <h1 class="text-center fw-bold mb-5 display-5 text-dark theme-title">Gallery</h1>
            <div id="carouselGallery" class="carousel slide shadow-sm rounded overflow-hidden">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/wisatabali.jpg" class="d-block w-100 object-fit-cover gallery-img" alt="Gallery Image 1">
                    </div>
                    <div class="carousel-item">
                        <img src="img/pantairajaempat.jpeg" class="d-block w-100 object-fit-cover gallery-img" alt="Gallery Image 2">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselGallery" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselGallery" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <section id="schedule" class="py-5">
        <div class="container py-3">
            <h1 class="text-center fw-bold mb-5 display-5 text-dark theme-title">schedule</h1>
            <div class="row g-4 justify-content-center">
                <div class="col-6 col-sm-4">
                    <div class="card h-100 border-0 shadow-sm text-center p-2 theme-card">
                        <div class="card-body">
                            <h5 class="card-title text-primary fw-bold mb-3 schedule-day">Senin</h5>
                            <p class="card-text text-secondary small theme-text">
                                hari senin aku mau ke jakarta, melihat kota jakarta yang sangat luas dan bisa melihat monas ikonik nya jakarta, setelah itu mau makan kerak telor.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-sm-4">
                    <div class="card h-100 border-0 shadow-sm text-center p-2 theme-card">
                        <div class="card-body">
                            <h5 class="card-title text-danger fw-bold mb-3 schedule-day">Selasa</h5>
                            <p class="card-text text-secondary small theme-text">
                                hari selasa aku mau ke tuai dimana wisata yang bagus dan ke kota Tual di Kepulauan Kei hanya akan menemukan tempat wisata seperti pantai atau titik penyelaman cocok untuk renang
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-sm-4">
                    <div class="card h-100 border-0 shadow-sm text-center p-2 theme-card">
                        <div class="card-body">
                            <h5 class="card-title text-primary fw-bold mb-3 schedule-day">Rabu</h5>
                            <p class="card-text text-secondary small theme-text">
                                hari rabu aku mau ke pantai raja empat, Kepulauan Raja empat kepulauan yang berlokasi di barat bagian Semenanjung Kepala Burung (Vogelkoop) Pulau Papua, disana melihat pemandangan ciptaan tuhan yang bagus
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-sm-8">
                    <div class="card h-100 border-0 shadow-sm text-center p-2 theme-card">
                        <div class="card-body">
                            <h5 class="card-title text-danger fw-bold mb-3 schedule-day">Kamis-Jumat</h5>
                            <p class="card-text text-secondary small theme-text">
                                hari kamis dan jumat mau ke bali, mencoba wisata pantai bali yang dimana banyak wisata yang menyejukan mata, karena banyak pantai nya dan bisa kita menikmati tempat tempat lainnya apalagi saat ada tradisional ogah ogaha makin seru.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-sm-4">
                    <div class="card h-100 border-0 shadow-sm text-center p-2 theme-card">
                        <div class="card-body">
                            <h5 class="card-title text-primary fw-bold mb-3 schedule-day">Sabtu</h5>
                            <p class="card-text text-secondary small theme-text">
                                hari sabtu tidak lupa ke magelang untuk ke candi borobudur, dan ke jogja mencoba kuliner dan wisata pantai kidul, yang sangat bagus untuk dinikmatin sore hari.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="aboutme" class="bg-info-subtle py-5">
        <div class="container py-4">
            <h1 class="text-center fw-bold mb-5 display-5 text-dark theme-title">About me</h1>
            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4 text-center text-sm-start">
                <img src="img/wisataborobudur.jpg" class="rounded-circle shadow-sm object-fit-cover profile-img" alt="Foto Profil">

                <div class="col-sm-8">
                    <p class="fs-6 text-secondary lh-lg mb-0 theme-text">
                        Saya Kelvin Dwi Agusta 16559 mahasiswa semester 3 Teknik Informatika yang lebih banyak menemukan inspirasi di lapangan olahraga dan rute perjalanan bersama sepeda motor.
                        Memiliki ketertarikan kuat pada aktivitas fisik dan dunia roda dua, saya selalu menikmati proses yang menguji stamina serta mengasah fokus.
                        Baik saat menjaga kebugaran lewat olahraga maupun menjelajahi rute baru dengan motor kesayangan, saya selalu menyukai tantangan. Karakter ini
                        menjadikan saya pribadi yang terbuka, komunikatif, sportif, dan selalu bersemangat dalam membangun relasi maupun mencoba pengalaman baru.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <footer id="footer" class="text-center py-4 bg-white border-top">
        <div class="container">
            <div class="d-flex justify-content-center gap-3 fs-5 mb-2">
                <a href="https://www.instagram.com/kelvinagst_?vrfl=MXh5Y2EzZmprcGVoZQ==" class="text-dark social-icon"><i class="bi bi-instagram"></i></a>
                <a href="#" class="text-dark social-icon"><i class="bi bi-twitter"></i></a>
                <a href="#" class="text-dark social-icon"><i class="bi bi-whatsapp"></i></a>
            </div>
            <p class="text-secondary small mb-0 theme-text">Kelvin Dwi Agusta 2025</p>
        </div>
    </footer>

    <button id="scrollTop" type="button" class="btn btn-danger rounded-circle shadow" title="Scroll to Top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript">
        function tampilWaktu() {
            const waktu = new Date();
            const tanggal = String(waktu.getDate()).padStart(2, "0");
            const bulan = String(waktu.getMonth() + 1).padStart(2, "0");
            const tahun = waktu.getFullYear();
            const jam = String(waktu.getHours()).padStart(2, "0");
            const menit = String(waktu.getMinutes()).padStart(2, "0");
            const detik = String(waktu.getSeconds()).padStart(2, "0");

            document.getElementById("tanggal").innerHTML = tanggal + "/" + bulan + "/" + tahun + " ";
            document.getElementById("jam").innerHTML = jam + ":" + menit + ":" + detik;
        }

        tampilWaktu();
        setInterval(tampilWaktu, 1000);

        const scrollTop = document.getElementById("scrollTop");

        window.onscroll = function () {
            if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
                scrollTop.style.display = "block";
            } else {
                scrollTop.style.display = "none";
            }
        };

        scrollTop.onclick = function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        };

        document.getElementById("darkBtn").onclick = function () {
            document.getElementById("body").classList.remove("bg-light");
            document.getElementById("body").classList.add("bg-dark", "text-white");

            document.getElementById("hero").classList.remove("bg-info-subtle");
            document.getElementById("hero").classList.add("bg-secondary", "text-white");

            document.getElementById("article").classList.add("bg-dark", "text-white");

            document.getElementById("gallery").classList.remove("bg-primary-subtle");
            document.getElementById("gallery").classList.add("bg-secondary", "text-white");

            document.getElementById("schedule").classList.add("bg-dark", "text-white");

            document.getElementById("aboutme").classList.remove("bg-info-subtle");
            document.getElementById("aboutme").classList.add("bg-secondary", "text-white");

            document.getElementById("footer").classList.remove("bg-white", "border-top");
            document.getElementById("footer").classList.add("bg-dark", "text-white");

            const titles = document.getElementsByClassName("theme-title");
            for (let i = 0; i < titles.length; i++) {
                titles[i].classList.remove("text-dark");
                titles[i].classList.add("text-white");
            }

            const texts = document.getElementsByClassName("theme-text");
            for (let i = 0; i < texts.length; i++) {
                texts[i].classList.remove("text-secondary");
                texts[i].classList.add("text-white");
            }

            const cards = document.getElementsByClassName("theme-card");
            for (let i = 0; i < cards.length; i++) {
                cards[i].classList.remove("border-light-subtle");
                cards[i].classList.add("bg-secondary", "text-white", "border-secondary");
            }

            const footers = document.getElementsByClassName("theme-footer");
            for (let i = 0; i < footers.length; i++) {
                footers[i].classList.remove("bg-light", "text-muted");
                footers[i].classList.add("bg-secondary", "text-white");
            }

            const days = document.getElementsByClassName("schedule-day");
            for (let i = 0; i < days.length; i++) {
                days[i].classList.add("bg-white", "rounded", "py-1");
            }

            const icons = document.getElementsByClassName("social-icon");
            for (let i = 0; i < icons.length; i++) {
                icons[i].classList.remove("text-dark");
                icons[i].classList.add("text-white");
            }
        };

        document.getElementById("lightBtn").onclick = function () {
            document.getElementById("body").classList.remove("bg-dark", "text-white");
            document.getElementById("body").classList.add("bg-light");

            document.getElementById("hero").classList.remove("bg-secondary", "text-white");
            document.getElementById("hero").classList.add("bg-info-subtle");

            document.getElementById("article").classList.remove("bg-dark", "text-white");

            document.getElementById("gallery").classList.remove("bg-secondary", "text-white");
            document.getElementById("gallery").classList.add("bg-primary-subtle");

            document.getElementById("schedule").classList.remove("bg-dark", "text-white");

            document.getElementById("aboutme").classList.remove("bg-secondary", "text-white");
            document.getElementById("aboutme").classList.add("bg-info-subtle");

            document.getElementById("footer").classList.remove("bg-dark", "text-white");
            document.getElementById("footer").classList.add("bg-white", "border-top");

            const titles = document.getElementsByClassName("theme-title");
            for (let i = 0; i < titles.length; i++) {
                titles[i].classList.remove("text-white");
                titles[i].classList.add("text-dark");
            }

            const texts = document.getElementsByClassName("theme-text");
            for (let i = 0; i < texts.length; i++) {
                texts[i].classList.remove("text-white");
                texts[i].classList.add("text-secondary");
            }

            const cards = document.getElementsByClassName("theme-card");
            for (let i = 0; i < cards.length; i++) {
                cards[i].classList.remove("bg-secondary", "text-white", "border-secondary");
                cards[i].classList.add("border-light-subtle");
            }

            const footers = document.getElementsByClassName("theme-footer");
            for (let i = 0; i < footers.length; i++) {
                footers[i].classList.remove("bg-secondary", "text-white");
                footers[i].classList.add("bg-light", "text-muted");
            }

            const days = document.getElementsByClassName("schedule-day");
            for (let i = 0; i < days.length; i++) {
                days[i].classList.remove("bg-white", "rounded", "py-1");
            }

            const icons = document.getElementsByClassName("social-icon");
            for (let i = 0; i < icons.length; i++) {
                icons[i].classList.remove("text-white");
                icons[i].classList.add("text-dark");
            }
        };
    </script>
</body>
</html>