<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Training - BPSDMP</title>
    <meta name="description" content="Landing page pendaftaran training dan pelatihan BPSDMP" />
    <style>
        :root{
            --bg:#0f1724; --card:#0b1220; --accent:#06b6d4; --muted:#94a3b8; --glass: rgba(255,255,255,0.04);
            --radius:12px; --maxw:1100px;
            --ff: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }
        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            font-family:var(--ff);
            background:
                radial-gradient(800px 400px at 10% 10%, rgba(6,182,212,0.06), transparent 10%),
                radial-gradient(600px 300px at 90% 90%, rgba(99,102,241,0.05), transparent 10%),
                var(--bg);
            color:#e6eef7;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            line-height:1.5;
            padding:40px 20px;
            display:flex;
            justify-content:center;
        }
        .container{max-width:var(--maxw); width:100%;}
        nav{
            display:flex; justify-content:space-between; align-items:center;
            margin-bottom:28px;
        }
        .brand{display:flex; gap:12px; align-items:center;}
        .logo{
            width:48px; height:48px; border-radius:10px;
            background:linear-gradient(135deg,var(--accent),#7c3aed);
            display:flex; align-items:center; justify-content:center; font-weight:700; color:#052e39;
            box-shadow:0 6px 20px rgba(6,182,212,0.12);
        }
        .brand h1{font-size:1.05rem; margin:0; letter-spacing:0.2px}
        .nav-actions{display:flex; gap:12px; align-items:center;}
        .btn{
            background:transparent; border:1px solid rgba(255,255,255,0.06); color:var(--muted);
            padding:10px 14px; border-radius:10px; cursor:pointer; text-decoration:none; font-weight:600;
        }
        .btn-primary{
            background:linear-gradient(90deg,var(--accent),#7c3aed);
            color:#072026; border:0; box-shadow:0 8px 30px rgba(7,32,38,0.18);
        }

        /* Hero */
        .hero{
            display:grid; grid-template-columns:1fr 420px; gap:28px; align-items:center;
            background:linear-gradient(180deg, rgba(255,255,255,0.02), transparent);
            padding:34px; border-radius:var(--radius); box-shadow:0 10px 40px rgba(2,6,23,0.6);
            backdrop-filter: blur(6px);
        }
        .hero h2{margin:0 0 10px 0; font-size:2rem; line-height:1.05}
        .hero p{margin:0 0 18px 0; color:var(--muted)}
        .features{display:flex; gap:10px; flex-wrap:wrap; margin-top:16px;}
        .tag{background:var(--glass); padding:8px 12px; border-radius:999px; color:var(--muted); font-weight:600; font-size:0.86rem}

        .card{
            background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
            padding:18px; border-radius:14px; color:#eaf6fb;
        }
        .hero-visual{
            display:flex; gap:12px; align-items:center; justify-content:center; flex-direction:column;
        }
        .visual-img{
            width:100%; height:220px; border-radius:12px; background:
                linear-gradient(135deg, rgba(99,102,241,0.12), rgba(6,182,212,0.08));
            display:flex; align-items:center; justify-content:center; color:#cfeff6; font-weight:700;
            font-size:1rem; text-align:center; padding:18px;
        }

        /* Sections */
        .section{margin-top:28px; display:grid; gap:18px;}
        .grid-3{display:grid; grid-template-columns:repeat(3,1fr); gap:14px;}
        .feature-item{padding:16px; background:var(--card); border-radius:12px;}
        .feature-item h4{margin:0 0 8px 0}
        .testimonial{padding:14px; background:linear-gradient(180deg, rgba(255,255,255,0.02), transparent); border-radius:10px}
        .cta{
            display:flex; gap:20px; align-items:center; justify-content:space-between; padding:18px;
            background:linear-gradient(90deg, rgba(7,32,38,0.5), rgba(6,182,212,0.03)); border-radius:12px;
        }

        form{display:flex; gap:8px; align-items:center;}
        input[type="text"], input[type="email"], select{
            padding:10px 12px; border-radius:10px; border:1px solid rgba(255,255,255,0.06);
            background:transparent; color:inherit; outline:none; min-width:180px;
        }
        textarea{min-height:100px; padding:12px; border-radius:12px; border:1px solid rgba(255,255,255,0.06); background:transparent; color:inherit;}
        .small{font-size:0.86rem; color:var(--muted)}

        footer{margin-top:36px; display:flex; justify-content:space-between; color:var(--muted); font-size:0.9rem;}
        @media (max-width:900px){
            .hero{grid-template-columns:1fr; padding:20px}
            .grid-3{grid-template-columns:1fr}
            .nav-actions{display:none}
            footer{flex-direction:column; gap:12px}
        }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <div class="brand">
                <div class="logo">BP</div>
                <div>
                    <h1>BPSDMP Training</h1>
                    <div class="small">Pelatihan profesional & sertifikasi</div>
                </div>
            </div>
            <div class="nav-actions">
                <a class="btn" href="#program">Program</a>
                <a class="btn" href="#testimoni">Testimoni</a>
                <a class="btn btn-primary" href="#daftar">Daftar Sekarang</a>
            </div>
        </nav>

        <main>
            <section class="hero card" aria-labelledby="hero-title">
                <div>
                    <div class="tag">Kurikulum Terbaru • Fasilitator Ahli</div>
                    <h2 id="hero-title">Tingkatkan kompetensi Anda dengan pelatihan profesional</h2>
                    <p>Program intensif, praktik langsung, dan sertifikat resmi. Cocok untuk ASN, profesional, dan pelaku industri yang ingin meningkatkan kinerja dan peluang karier.</p>

                    <div class="features">
                        <div class="tag">Durasi: 3–5 hari</div>
                        <div class="tag">Kelas: Online & Offline</div>
                        <div class="tag">Sertifikat Resmi</div>
                    </div>

                    <div style="margin-top:18px; display:flex; gap:12px;">
                        <a class="btn btn-primary" href="#daftar">Daftar Sekarang</a>
                        <a class="btn" href="#program">Lihat Program</a>
                    </div>

                    <div style="margin-top:20px; display:flex; gap:12px; flex-wrap:wrap;">
                        <div class="small">Mulai dari</div>
                        <div style="background:rgba(255,255,255,0.03); padding:10px 14px; border-radius:10px; font-weight:700;">Rp 350.000</div>
                    </div>
                </div>

                <aside class="hero-visual">
                    <div class="visual-img">
                        Ilustrasi Training & Workshop
                    </div>

                    <div style="display:flex; gap:10px; width:100%;">
                        <div style="flex:1; background:linear-gradient(180deg,#061826, #072034); padding:12px; border-radius:10px; text-align:center;">
                            <div style="font-weight:700; font-size:1.1rem">+2.400</div>
                            <div class="small">Peserta Terlatih</div>
                        </div>
                        <div style="flex:1; background:linear-gradient(180deg,#061826, #072034); padding:12px; border-radius:10px; text-align:center;">
                            <div style="font-weight:700; font-size:1.1rem">+120</div>
                            <div class="small">Program</div>
                        </div>
                    </div>
                </aside>
            </section>

            <section id="program" class="section">
                <h3 style="margin:0 0 8px 0">Program Unggulan</h3>
                <div class="grid-3">
                    <div class="feature-item">
                        <h4>Manajemen Proyek Digital</h4>
                        <p class="small">Pelajari metodologi agile, manajemen risiko, dan tools kolaborasi.</p>
                    </div>
                    <div class="feature-item">
                        <h4>Keamanan Siber</h4>
                        <p class="small">Praktik terbaik untuk mengamankan infrastruktur dan data organisasi.</p>
                    </div>
                    <div class="feature-item">
                        <h4>Pengembangan SDM</h4>
                        <p class="small">Kepemimpinan, komunikasi, dan desain pembelajaran efektif.</p>
                    </div>
                </div>
            </section>

            <section id="testimoni" class="section">
                <h3 style="margin:0 0 8px 0">Testimoni Peserta</h3>
                <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px;">
                    <div class="testimonial">
                        <div style="font-weight:700">Risma, ASN</div>
                        <div class="small">"Materinya praktis, fasilitator responsif. Langsung bisa diterapkan di kantor."</div>
                    </div>
                    <div class="testimonial">
                        <div style="font-weight:700">Arif, Pengusaha</div>
                        <div class="small">"Sangat membantu memperbaiki proses internal. Sertifikatnya nilai tambah."</div>
                    </div>
                    <div class="testimonial">
                        <div style="font-weight:700">Dewi, HR</div>
                        <div class="small">"Pelatihan SDMnya komprehensif dan aplikatif."</div>
                    </div>
                </div>
            </section>

            <section id="daftar" class="section">
                <div class="cta card">
                    <div>
                        <h4 style="margin:0 0 6px 0">Siap meningkatkan kompetensi?</h4>
                        <div class="small">Isi formulir singkat untuk mendapatkan informasi jadwal dan biaya.</div>
                    </div>

                    <form method="POST" action="{{ route('training.register') }}">
                        @csrf
                        <input type="text" name="name" placeholder="Nama lengkap" required />
                        <input type="email" name="email" placeholder="Email" required />
                        <select name="program" required>
                            <option value="">Pilih program</option>
                            <option>Manajemen Proyek Digital</option>
                            <option>Keamanan Siber</option>
                            <option>Pengembangan SDM</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Kirim</button>
                    </form>
                </div>

                <div style="margin-top:12px; display:flex; gap:12px; flex-wrap:wrap;">
                    <div class="small">Atau hubungi: <strong>training@bpsdmp.go.id</strong> • 0812-XXX-XXXX</div>
                </div>
            </section>
        </main>

        <footer>
            <div>BPSDMP © {{ date('Y') }}</div>
            <div class="small">Alamat • Kebijakan Privasi • Syarat & Ketentuan</div>
        </footer>
    </div>
</body>
</html>