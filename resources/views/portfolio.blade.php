@extends('layouts.app')

@section('content')

{{-- Hero Section --}}
<section class="hero" id="hero">
    <div class="hero-bg">
        <div class="hero-dots"></div>
    </div>
    <div class="container hero-content">
        <div class="hero-text">
            <p class="hero-greeting">Halo, saya</p>
            <h1 class="hero-name">Yayan Mugi<br><span class="highlight">Sugiyarto</span></h1>
            <p class="hero-role">
                <span class="typed-prefix">// </span>
                <span class="typed-text" id="typedText"></span>
            </p>
            <p class="hero-tagline">
                Mahasiswa D4 Teknologi Rekayasa Perangkat Lunak di Politeknik Negeri Banyuwangi.
                Passionate dalam membangun solusi web yang berdampak nyata.
            </p>
            <div class="hero-cta">
                <a href="#projects" class="btn btn-primary">Lihat Proyek</a>
                <a href="#contact" class="btn btn-outline">Hubungi Saya</a>
            </div>
            <div class="hero-social">
                <a href="mailto:yayanms25@gmail.com" title="Email"><i class="fa fa-envelope"></i></a>
                <a href="https://github.com/" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                <a href="https://linkedin.com/" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </div>
    <a href="#about" class="scroll-down">
        <i class="fa fa-chevron-down"></i>
    </a>
</section>

{{-- About Section --}}
<section class="section" id="about">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">01. tentang saya</span>
            <h2 class="section-title">Siapa Saya?</h2>
        </div>
        <div class="about-grid">
            <div class="about-avatar">
                <div class="avatar-placeholder">
                    <span>YMS</span>
                    <div class="avatar-ring"></div>
                </div>
                <div class="about-info-cards">
                    <div class="info-card">
                        <i class="fa fa-map-marker-alt"></i>
                        <span>Banyuwangi, Jawa Timur</span>
                    </div>
                    <div class="info-card">
                        <i class="fa fa-graduation-cap"></i>
                        <span>Poliwangi — TRPL D4</span>
                    </div>
                    <div class="info-card">
                        <i class="fa fa-star"></i>
                        <span>IPK 3.42 / 4.00</span>
                    </div>
                </div>
            </div>
            <div class="about-text">
                <p>
                    Saya adalah mahasiswa aktif <strong>Politeknik Negeri Banyuwangi</strong> program studi
                    <strong>D4 Teknologi Rekayasa Perangkat Lunak</strong>. Pengembangan perangkat lunak bukan sekadar
                    bagian dari perkuliahan — ini adalah minat yang mendorong saya untuk terus belajar dan menerapkan
                    teknologi terbaru dalam menciptakan solusi yang bermanfaat.
                </p>
                <p>
                    Saya telah membangun pengalaman praktis dalam pengembangan website menggunakan <strong>Laravel</strong>,
                    <strong>CodeIgniter 4</strong>, dan <strong>JavaScript</strong>, mencakup sisi logika sistem hingga
                    tampilan yang dapat digunakan pengguna secara langsung.
                </p>
                <p>
                    Selain coding, saya juga memiliki kemampuan desain antarmuka menggunakan <strong>Figma</strong> dan
                    <strong>Canva</strong> untuk merancang tampilan aplikasi yang bersih, intuitif, dan ramah pengguna.
                </p>
                <a href="#contact" class="btn btn-primary mt-2">Hubungi Saya <i class="fa fa-arrow-right ml-1"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- Skills Section --}}
<section class="section section-alt" id="skills">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">02. keahlian</span>
            <h2 class="section-title">Tech Stack & Skills</h2>
        </div>
        <div class="skills-grid">
            @foreach($skills as $category => $items)
            <div class="skill-group">
                <h3 class="skill-group-title">{{ $category }}</h3>
                <div class="skill-items">
                    @foreach($items as $skill)
                    <div class="skill-badge">
                        <i class="{{ $skill['icon'] }}"></i>
                        <span>{{ $skill['name'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        <div class="softskills-row">
            <h3 class="skill-group-title">Soft Skills</h3>
            <div class="softskill-tags">
                @foreach($softSkills as $s)
                <span class="tag">{{ $s }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Experience Section --}}
<section class="section" id="experience">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">03. pengalaman</span>
            <h2 class="section-title">Perjalanan Karier</h2>
        </div>
        <div class="timeline">
            @foreach($experiences as $i => $exp)
            <div class="timeline-item {{ $i % 2 == 0 ? 'left' : 'right' }}">
                <div class="timeline-dot"></div>
                <div class="timeline-card">
                    <div class="timeline-card-header">
                        <span class="timeline-date">{{ $exp['year'] }}</span>
                        <span class="timeline-role">{{ $exp['role'] }}</span>
                    </div>
                    <h3 class="timeline-company">{{ $exp['company'] }}</h3>
                    <p class="timeline-project">{{ $exp['project'] }}</p>
                    <ul class="timeline-bullets">
                        @foreach($exp['points'] as $point)
                        <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Education --}}
        <div class="education-card">
            <div class="edu-icon"><i class="fa fa-university"></i></div>
            <div class="edu-body">
                <h3>Politeknik Negeri Banyuwangi</h3>
                <p class="edu-prodi">D4 Teknologi Rekayasa Perangkat Lunak</p>
                <p class="edu-year">2023 – Sekarang &nbsp;|&nbsp; IPK: <strong>3.42 / 4.00</strong></p>
            </div>
        </div>
    </div>
</section>

{{-- Projects Section --}}
<section class="section section-alt" id="projects">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">04. proyek</span>
            <h2 class="section-title">Proyek Pilihan</h2>
        </div>
        <div class="projects-grid">
            @foreach($projects as $project)
            <div class="project-card">
                <div class="project-card-header">
                    <img src="{{ asset('images/' . $project['image']) }}" alt="{{ $project['title'] }}" class="project-img">
                </div>
                <div class="project-body">
                    <h3 class="project-title">{{ $project['title'] }}</h3>
                    <p class="project-desc">{{ $project['description'] }}</p>
                    <div class="project-tech">
                        @foreach($project['tech'] as $t)
                        <span class="tech-badge">{{ $t }}</span>
                        @endforeach
                    </div>
                    <ul class="project-features">
                        @foreach($project['features'] as $f)
                        <li><i class="fa fa-check-circle"></i> {{ $f }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Contact Section --}}
<section class="section" id="contact">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">05. kontak</span>
            <h2 class="section-title">Mari Terhubung</h2>
            <p class="section-sub">Saya terbuka untuk peluang magang, freelance, maupun kolaborasi proyek.<br>Jangan ragu untuk menghubungi saya!</p>
        </div>
        <div class="contact-grid">
            <div class="contact-card">
                <div class="contact-icon"><i class="fa fa-envelope"></i></div>
                <h4>Email</h4>
                <a href="mailto:yayanms25@gmail.com">yayanms25@gmail.com</a>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="fa fa-phone"></i></div>
                <h4>WhatsApp</h4>
                <a href="https://wa.me/6285607251475">+62 856-0725-1475</a>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="fab fa-github"></i></div>
                <h4>GitHub</h4>
                <a href="https://github.com/" target="_blank">github.com/yayan</a>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="fab fa-linkedin"></i></div>
                <h4>LinkedIn</h4>
                <a href="https://linkedin.com/" target="_blank">linkedin.com/in/yayan</a>
            </div>
        </div>
    </div>
</section>

@endsection