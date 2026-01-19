<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #1e3a5f 0%, #2e4a7d 50%, #344953 100%);
            color: #e0e7ff;
            position: relative;
            overflow-x: hidden;
        }
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s infinite ease-in-out;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        .hero-bg {
            background: url('https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/839d14a0-ad86-46d2-aa5e-f78bcb7267f2.png') center/cover no-repeat;
            position: relative;
            z-index: 1;
        }
        .section-bg {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .project-card {
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            background: linear-gradient(145deg, #374151, #4b5563);
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }
        .project-card:hover {
            transform: translateY(-15px) scale(1.05);
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
            background: linear-gradient(145deg, #4b5563, #6b7280);
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #3b82f6, #1e40af);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .typing-demo {
            width: 100%;
            animation: typing 3.5s steps(30, end), blink-caret 0.75s step-end infinite;
            border-right: 2px solid;
            white-space: nowrap;
            overflow: hidden;
        }
        @keyframes typing {
            from { width: 0; }
            to { width: 100%; }
        }
        @keyframes blink-caret {
            from, to { border-color: transparent; }
            50% { border-color: #e0e7ff; }
        }
    </style>
</head>
<body class="font-sans">
    <!-- Particles Background -->
    <div class="particles" id="particles"></div>

    <!-- Navigation Bar -->
    <nav class="fixed top-0 w-full z-50 bg-black bg-opacity-80 backdrop-blur-md border-b border-gray-700">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-xl font-bold">Fikri Akbar</div>
            <div class="space-x-8">
                <a href="#home" class="nav-link text-blue-400 hover:text-blue-300">Home</a>
                <a href="#about" class="nav-link text-blue-400 hover:text-blue-300">About </a>
                <a href="#projects" class="nav-link text-blue-400 hover:text-blue-300">Portofolio</a>
                <a href="#contact" class="nav-link text-blue-400 hover:text-blue-300">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-bg min-h-screen flex items-center justify-center px-6 pt-20">
        <div class="text-center">
            <div class="mb-6 relative">
                <img src="images/foto11.jpg" alt="Professional headshot of a confident young man with short dark hair, clean-shaven, wearing a navy blue blazer, white shirt, smiling broadly in a modern office setting with city skyline in background" class="w-48 h-48 rounded-full mx-auto border-4 border-white shadow-2xl animate-pulse" />
            </div>
            <h1 class="text-6xl font-extrabold mb-4 bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Fikri Akbar</h1>
            <p class="text-2xl mb-6">
                <span class="typing-demo" id="typing-text">SISWA | XII | SMK TELKOM</span>
            </p>
            <div class="flex justify-center space-x-4">
                <a href="#about" class="bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 px-8 py-3 rounded-full font-semibold transition-all duration-300 transform hover:scale-105">Learn More</a>
                <a href="#contact" class="border-2 border-white hover:bg-white hover:text-gray-900 px-8 py-3 rounded-full font-semibold transition-all duration-300 transform hover:scale-105">Get In Touch</a>
            </div>
        </div>
    </section>

    <!-- About Me Section -->
    <section id="about" class="section-bg py-20 px-6">
        <div class="max-w-6xl mx-auto flex flex-col lg:flex-row items-center gap-12">
            <div class="flex-shrink-0">
                <img src="images/foto2.jpg" class="rounded-2xl shadow-2xl w-80 h-80 object-cover transform hover:scale-105 transition-transform duration-500" />
            </div>
            <div class="text-center lg:text-left">
                <h2 class="text-5xl font-bold mb-8 bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">About Me</h2>
                <p class="text-lg leading-relaxed mb-6">
                    Halo! Nama saya Fikri Akbar, seorang pelajar berusia 17 tahun dari SMK Telkom 1 Medan dengan jurusan Rekayasa Perangkat Lunak (RPL).
                    Saya adalah pribadi yang antusias dalam dunia petualangan dan visual. Saya sangat menyukai kegiatan berpetualang, terutama karena bisa mengabadikan momen melalui fotografi. Selain itu, saya juga memiliki ketertarikan besar dalam mengedit dan mendesain gambar, sebagai cara untuk mengekspresikan kreativitas saya.
                    Di waktu luang, saya suka membaca — mulai dari komik untuk hiburan hingga pengetahuan umum yang memperluas wawasan saya. Saya percaya bahwa belajar bisa datang dari mana saja, termasuk dari hal-hal yang kita sukai.
                    Saya terus berkembang dan terbuka terhadap pengalaman baru, terutama yang bisa mendukung cita-cita saya di dunia teknologi dan desain kreatif.
                </p>
                <p class="text-lg leading-relaxed">
                    Mulaila untuk mencoba.
                </p>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="section-bg py-20 px-6">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-5xl font-bold mb-12 text-center bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Portofolio Saya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10">
                <!-- Project Card 1 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto8.png" alt="DESIGN APLIKASI" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">DESIGN APLIKASI</h3>
                    <p class="text-base mb-6">Proyek aplikasi belajar ini dirancang untuk membantu siswa dalam proses pembelajaran dengan antarmuka yang intuitif dan fitur interaktif. </p>
                </div>
                <!-- Project Card 2 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto9.jpg" alt="GAME ZOMBIE" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">GAME ZOMBIE</h3>
                    <p class="text-base mb-6">Proyek ini adalah pengembangan game mobile bertema zombie menggunakan</p>
                </div>
                <!-- Project Card 3 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto10.png" alt="DESIGN WEBSITE" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">DESIGN WEBSITE</h3>
                    <p class="text-base mb-6">Proyek desain website ini fokus pada pembuatan tampilan interaktif dan responsif </p>
                </div>
                <!-- Project Card 4 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto12.jpg" alt="SERTIFIKAT" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">SERTIFIKAT</h3>
                    <p class="text-base mb-6">Sertifikat ini diberikan sebagai pengakuan atas prestasi luar biasa dalam kompetisi Matematika tingkat nasional.</p>
                </div>
                <!-- Project Card 5 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto17.jpg" alt="SERTIFIKAT" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">SERTIFIKAT</h3>
                    <p class="text-base mb-6">Penghargaan ini menandai keberhasilan dalam lomba IPA yang menguji pemahaman konsep dan eksperimen ilmiah.</p>
                </div>
                <!-- Project Card 6 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto16.jpg" alt="SERTIFIKAT" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">SERTIFIKAT</h3>
                    <p class="text-base mb-6">Sertifikat kelulusan kursus Bahasa Inggris intensif yang meningkatkan kemampuan komunikasi dan penulisan akademik.</p>
                </div>
                <!-- Project Card 7 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto15.jpg" alt="SERTIFIKAT" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">SERTIFIKAT</h3>
                    <p class="text-base mb-6">Penghargaan atas partisipasi aktif dalam seminar sejarah kemerdekaan yang memperkuat rasa nasionalisme.</p>
                </div>
                <!-- Project Card 8 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto14.jpg" alt="SERTIFIKAT" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">SERTIFIKAT</h3>
                    <p class="text-base mb-6">Sertifikat penghargaan untuk kontribusi dalam kegiatan dakwah dan pengembangan nilai-nilai Islami di lingkungan sekolah.</p>
                </div>
                <!-- Project Card 9 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto13.jpg" alt="SERTIFIKAT" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">SERTIFIKAT</h3>
                    <p class="text-base mb-6">Sertifikat ini diberikan sebagai bukti keikutsertaan dalam lomba debat Bahasa Inggris tingkat provinsi.</p>
                </div>
                <!-- Project Card 10 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/FOTO18.jpg" alt="Project 10" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">SERTIFIKAT</h3>
                    <p class="text-base mb-6">Penghargaan atas prestasi dalam olimpiade fisika yang menantang kemampuan analisis dan pemecahan masalah..</p>
                </div>
                <!-- Project Card 11 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto19.jpg" alt="Project 11" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">SERTIFIKAT</h3>
                    <p class="text-base mb-6">Sertifikat penghargaan untuk dedikasi dalam kegiatan sosial dan pengabdian masyarakat berbasis nilai kemanusiaan..</p>
                </div>
                <!-- Project Card 12 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto20.jpg" alt="Project 12" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">SERTIFIKAT</h3>
                    <p class="text-base mb-6">Sertifikat ini menandai partisipasi aktif dalam lomba karya tulis ilmiah bertema lingkungan hidup dan keberlanjutan.</p>
                </div>
                <!-- Project Card 13 -->
                <div class="project-card rounded-2xl p-8 cursor-pointer">
                    <img src="images/foto21.jpg" alt="Project 13" class="w-full h-48 object-cover rounded-xl mb-6" />
                    <h3 class="text-2xl font-bold mb-4">SERTIFIKAT</h3>
                    <p class="text-base mb-6">Sertifikat ini menandai partisipasi aktif dalam lomba karya tulis ilmiah bertema lingkungan hidup dan keberlanjutan..</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-5xl font-bold mb-12 bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Get In Touch</h2>
            <p class="text-xl mb-8">Ready to collaborate or discuss your next project? I'd love to hear from you!</p>
            <div class="flex flex-col md:flex-row items-center justify-center space-y-8 md:space-y-0 md:space-x-12">
                <div class="flex items-center space-x-4">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/703b7fd8-6f7d-4457-a092-f0a517e4f6c6.png" alt="Instagram icon with camera lens and gradient background in blue tones" class="w-12 h-12 rounded-full" />
                    <div>
                        <p class="text-lg font-semibold">Instagram</p>
                        <a href="https://instagram.com/yourhandle" class="text-blue-400 hover:text-blue-300 transition-colors">@fkri_pillay</a>
                    </div>
                </div>
                <div class="flex