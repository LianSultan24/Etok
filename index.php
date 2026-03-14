<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETOK - Car Air Conditioning Services</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --orange: #F5A623;
            --orange2: #e8870a;
            --dark: #0d0a04;
            --darker: #080602;
            --card-bg: #161009;
            --white: #f5f0e8;
            --gray: #8a8070;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Barlow', sans-serif;
            background: var(--darker);
            color: var(--white);
            overflow-x: hidden;
        }

        /* dot grid */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: radial-gradient(rgba(245,166,35,.055) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
            z-index: 0;
        }

        /* ═══════════════════════════
           HERO
        ═══════════════════════════ */
        .hero-section {
            min-height: 100vh;
            padding-top: 70px;
            padding-bottom: 0;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-bg-layer {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(to right, rgba(8,6,2,0.97) 38%, rgba(8,6,2,0.5) 75%, rgba(8,6,2,0.2) 100%),
                url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1600&q=80') center/cover no-repeat;
            z-index: 0;
        }

        .hero-section .container { position: relative; z-index: 1; }
        .hero-content { max-width: 620px; padding: 4rem 0 6rem; }

        .text-reliable {
            font-size: 1rem;
            color: var(--gray);
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-bottom: 0.75rem;
        }
        .hero-content h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(4rem, 9vw, 8rem);
            line-height: 0.9;
            letter-spacing: 2px;
            margin-bottom: 1.5rem;
        }

        
      
        /* Stats bar */
        .hero-stats {
            background: rgba(245,166,35,0.07);
            border-top: 1px solid rgba(245,166,35,0.18);
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1.5rem 4rem;
            padding: 1.4rem 2rem;
            position: relative;
            z-index: 1;
        }
        .stat { text-align: center; }
        .stat-num {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.2rem;
            color: var(--orange);
            line-height: 1;
        }
        .stat-label {
            font-size: 0.68rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        /* ═══════════════════════════
           SECTION SHARED
        ═══════════════════════════ */
        .section-eyebrow {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--orange);
            margin-bottom: 0.6rem;
        }
        .section-heading {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(2.4rem, 5vw, 4rem);
            line-height: 1;
            margin-bottom: 0.9rem;
            color: var(--white);
        }
        .section-sub {
            color: var(--gray);
            font-size: 1rem;
            line-height: 1.7;
            max-width: 500px;
        }

        /* ═══════════════════════════
           SERVICES
        ═══════════════════════════ */
        #services {
            padding: 6rem 0;
            background: var(--darker);
            position: relative; z-index: 1;
        }

        .service-card {
            background: var(--card-bg);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 18px;
            overflow: hidden;
            transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        .service-card:hover {
            transform: translateY(-8px);
            border-color: rgba(245,166,35,0.45);
            box-shadow: 0 16px 48px rgba(245,166,35,0.08);
        }

        .service-img-wrap {
            width: 100%;
            height: 200px;
            overflow: hidden;
            position: relative;
        }
        .service-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .service-card:hover .service-img-wrap img { transform: scale(1.06); }

        .service-img-wrap::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(8,6,2,0.75) 0%, transparent 60%);
        }

        .service-body { padding: 1.5rem; }
        .service-icon-badge {
            width: 44px; height: 44px;
            background: rgba(245,166,35,0.12);
            border: 1px solid rgba(245,166,35,0.3);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }
        .service-card h4 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.45rem;
            letter-spacing: 1px;
            color: var(--white);
            margin-bottom: 0.4rem;
        }
        .service-card p {
            font-size: 0.88rem;
            color: var(--gray);
            line-height: 1.65;
            margin-bottom: 1.1rem;
        }
        .service-tag {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--orange);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ═══════════════════════════
           HOW IT WORKS
        ═══════════════════════════ */
        #how-it-works {
            padding: 6rem 0;
            background: rgba(245,166,35,0.04);
            border-top: 1px solid rgba(245,166,35,0.1);
            border-bottom: 1px solid rgba(245,166,35,0.1);
            position: relative; z-index: 1;
        }

        .step-card { text-align: center; padding: 1rem; }
        .step-num {
            width: 54px; height: 54px;
            background: var(--orange);
            color: var(--dark);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.6rem;
            margin: 0 auto 1.2rem;
        }
        .step-card h5 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem;
            letter-spacing: 1px;
            margin-bottom: 0.4rem;
        }
        .step-card p { font-size: 0.85rem; color: var(--gray); line-height: 1.6; }

        .steps-connector { position: relative; }
        .steps-connector::before {
            content: '';
            position: absolute;
            top: 27px;
            left: calc(50% + 40px);
            right: calc(-50% + 40px);
            height: 2px;
            background: linear-gradient(to right, rgba(245,166,35,0.4), rgba(245,166,35,0.05));
        }

        /* ═══════════════════════════
           CONTACT / FOOTER
        ═══════════════════════════ */
        #contact {
            padding: 6rem 0;
            background: #0a0803;
            border-top: 1px solid rgba(245,166,35,0.1);
            position: relative; z-index: 1;
        }

        .contact-card {
            background: var(--card-bg);
            border: 1px solid rgba(245,166,35,0.18);
            border-radius: 18px;
            padding: 2rem;
            text-align: center;
            transition: transform 0.3s, border-color 0.3s;
        }
        .contact-card:hover { transform: translateY(-5px); border-color: rgba(245,166,35,0.45); }
        .contact-card .ci {
            font-size: 2rem;
            color: var(--orange);
            margin-bottom: 0.75rem;
            display: block;
        }
        .contact-card h6 { font-weight: 700; margin-bottom: 0.3rem; }
        .contact-card p { font-size: 0.88rem; color: var(--gray); margin: 0; }

        .cta-strip {
            background: linear-gradient(135deg, var(--orange) 0%, var(--orange2) 100%);
            border-radius: 20px;
            padding: 3.5rem 3rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-top: 4rem;
        }
        .cta-strip h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(2rem, 4vw, 2.8rem);
            color: var(--dark);
            line-height: 1;
            margin: 0;
        }
        .cta-strip p { color: rgba(8,6,2,0.65); margin: 0.4rem 0 0; font-size: 1rem; }
        .btn-cta-dark {
            background: var(--dark);
            color: var(--white);
            border: none;
            padding: 0.9rem 2.2rem;
            font-family: 'Barlow', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            flex-shrink: 0;
            transition: opacity 0.2s, transform 0.2s;
        }
        .btn-cta-dark:hover { opacity: 0.8; transform: translateY(-2px); color: var(--white); }

        footer {
            background: rgba(0,0,0,0.6);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 2rem 1.5rem;
            color: var(--gray);
            font-size: 0.85rem;
            position: relative; z-index: 1;
        }
        footer strong { color: var(--orange); }

        /* ═══════════════════════════
           SCROLL REVEAL
        ═══════════════════════════ */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s ease, transform 0.65s ease;
        }
        .reveal.visible { opacity: 1; transform: none; }
        .reveal-d1 { transition-delay: 0.1s; }
        .reveal-d2 { transition-delay: 0.2s; }
        .reveal-d3 { transition-delay: 0.3s; }
        .reveal-d4 { transition-delay: 0.4s; }

        /* ═══════════════════════════
           ABOUT SECTIONS (from about_us page)
        ═══════════════════════════ */
        /* ── dot grid bg ── */


/* ══════════════════════════════════
   NAVBAR (inherits from style.css)
══════════════════════════════════ */
.about-page > * { position: relative; z-index: 1; }

/* ══════════════════════════════════
   HERO
══════════════════════════════════ */
.about-hero {
  min-height: 62vh;
  padding-top: 80px;
  display: flex;
  align-items: flex-end;
  position: relative;
  overflow: hidden;
}
.about-hero-bg {
  position: absolute; inset: 0;
  background:
    linear-gradient(to bottom, rgba(8,6,2,.55) 0%, rgba(8,6,2,.92) 85%),
    linear-gradient(135deg, rgba(245,166,35,.07) 0%, transparent 60%),
    url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1600&q=80') center/cover no-repeat;
  z-index: 0;
}
/* Diagonal amber slash */
.about-hero-bg::after {
  content: '';
  position: absolute;
  top: -10%; right: -5%;
  width: 55%; height: 130%;
  background: linear-gradient(135deg, transparent 45%, rgba(245,166,35,.04) 45%);
  transform: skewX(-8deg);
}
.about-hero .container { position: relative; z-index: 1; padding-bottom: 5rem; }

.hero-est {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(245,166,35,.1);
  border: 1px solid var(--orange);
  border-radius: 50px;
  padding: 5px 16px;
  font-size: .72rem;
  font-weight: 700;
  letter-spacing: 2.5px;
  text-transform: uppercase;
  color: var(--orange);
  margin-bottom: 1.4rem;
}
.about-hero h1 {
  font-family: 'Bebas Neue', sans-serif;
  font-size: clamp(4.5rem, 11vw, 9rem);
  line-height: .88;
  letter-spacing: 3px;
  margin-bottom: 1.5rem;
}
.about-hero h1 span.w { color: var(--white); }
.about-hero h1 span.o { color: var(--orange); font-style: italic; }

.hero-underline {
  width: 56px; height: 3px;
  background: var(--orange);
  border-radius: 2px;
  margin-bottom: 1.4rem;
}
.about-hero .lead-text {
  max-width: 560px;
  font-size: 1.05rem;
  color: rgba(245,240,232,.65);
  line-height: 1.75;
  font-weight: 300;
}

/* ══════════════════════════════════
   STATS BAR
══════════════════════════════════ */
.stats-bar {
  background: rgba(245,166,35,.06);
  border-top: 1px solid var(--border-hi);
  border-bottom: 1px solid var(--border);
  padding: 1.6rem 0;
  position: relative; z-index: 1;
}
.stat-item { text-align: center; }
.stat-num {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 2.6rem;
  color: var(--orange);
  line-height: 1;
}
.stat-lbl {
  font-size: .68rem;
  font-weight: 600;
  letter-spacing: 1.8px;
  text-transform: uppercase;
  color: var(--gray);
  margin-top: 2px;
}

/* ══════════════════════════════════
   SECTION SHARED
══════════════════════════════════ */
.sec { padding: 5.5rem 0; position: relative; z-index: 1; }
.sec-alt { background: rgba(245,166,35,.025); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }

.eyebrow {
  font-size: .72rem;
  font-weight: 700;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--orange);
  margin-bottom: .5rem;
}
.sec-heading {
  font-family: 'Bebas Neue', sans-serif;
  font-size: clamp(2.4rem, 5vw, 3.8rem);
  line-height: .95;
  letter-spacing: 1.5px;
  color: var(--white);
  margin-bottom: .9rem;
}
.sec-sub {
  color: var(--gray);
  font-size: .98rem;
  line-height: 1.75;
  font-weight: 300;
}

/* Card base */
.etok-card {
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 2rem 2.2rem;
  transition: border-color .25s, transform .25s, box-shadow .25s;
  height: 100%;
}
.etok-card:hover {
  border-color: var(--border-hi);
  transform: translateY(-5px);
  box-shadow: 0 18px 48px rgba(0,0,0,.35);
}

/* ══════════════════════════════════
   OUR STORY
══════════════════════════════════ */
.story-icon {
  width: 52px; height: 52px;
  background: rgba(245,166,35,.15);
  border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.4rem;
  margin-bottom: 1.4rem;
  border: 1px solid rgba(245,166,35,.3);
}
.story-body {
  font-size: .95rem;
  color: rgba(245,240,232,.65);
  line-height: 1.85;
  font-weight: 300;
}
.story-img-wrap {
  border-radius: 20px;
  overflow: hidden;
  border: 1px solid var(--border-hi);
  position: relative;
}
.story-img-wrap img {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
  min-height: 320px;
}
.story-img-wrap::after {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(245,166,35,.12) 0%, transparent 60%);
  pointer-events: none;
}

/* ══════════════════════════════════
   MISSION / VISION / APPROACH
══════════════════════════════════ */
.mvp-icon {
  width: 44px; height: 44px;
  border: 1.5px solid var(--orange);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.1rem;
  background: rgba(245,166,35,.1);
  flex-shrink: 0;
}
.mvp-title {
  font-size: .88rem;
  font-weight: 700;
  color: var(--white);
  letter-spacing: .3px;
  margin-bottom: 3px;
}
.mvp-body {
  font-size: .85rem;
  color: var(--gray);
  line-height: 1.7;
  font-weight: 300;
}

/* ══════════════════════════════════
   TEAM
══════════════════════════════════ */
.team-card {
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 2rem 1.5rem 1.8rem;
  text-align: center;
  transition: border-color .25s, transform .25s, box-shadow .25s;
}
.team-card:hover {
  border-color: var(--border-hi);
  transform: translateY(-6px);
  box-shadow: 0 20px 50px rgba(0,0,0,.4);
}
.team-avatar {
  width: 74px; height: 74px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--orange), #c05700);
  display: flex; align-items: center; justify-content: center;
  font-family: 'Bebas Neue', sans-serif;
  font-size: 2rem;
  color: #fff;
  margin: 0 auto 1.1rem;
  box-shadow: 0 8px 28px rgba(245,166,35,.3);
  border: 3px solid rgba(245,166,35,.3);
}
.team-name {
  font-size: .95rem;
  font-weight: 700;
  color: var(--white);
  margin-bottom: 4px;
}
.team-role {
  font-size: .78rem;
  color: var(--orange);
  font-weight: 600;
  letter-spacing: .5px;
  text-transform: uppercase;
}

/* ══════════════════════════════════
   CORE VALUES
══════════════════════════════════ */
.values-section {
  background: linear-gradient(135deg, rgba(245,166,35,.12) 0%, rgba(224,101,0,.1) 100%);
  border-radius: 24px;
  padding: 3rem 2.5rem;
  border: 1px solid rgba(245,166,35,.25);
}
.value-chip {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  background: rgba(255,255,255,.1);
  border: 1px solid rgba(255,255,255,.2);
  border-radius: 50px;
  padding: 8px 18px;
  font-size: .85rem;
  font-weight: 600;
  color: var(--white);
  transition: background .2s, border-color .2s, transform .2s;
}
.value-chip:hover {
  background: rgba(245,166,35,.2);
  border-color: rgba(245,166,35,.5);
  transform: translateY(-2px);
}

/* ══════════════════════════════════
   QUOTE CARD
══════════════════════════════════ */
.quote-card {
  background: var(--card-bg);
  border: 1px solid var(--border-hi);
  border-radius: 24px;
  padding: 3rem 3.5rem;
  text-align: center;
  position: relative;
  overflow: hidden;
}
.quote-card::before {
  content: '"';
  position: absolute;
  top: -10px; left: 28px;
  font-family: 'Bebas Neue', sans-serif;
  font-size: 10rem;
  color: rgba(245,166,35,.08);
  line-height: 1;
  pointer-events: none;
}
.quote-text {
  font-size: 1.2rem;
  font-style: italic;
  color: var(--white);
  line-height: 1.8;
  font-weight: 300;
  max-width: 680px;
  margin: 0 auto 1.4rem;
  position: relative; z-index: 1;
}
.quote-author {
  font-size: .78rem;
  font-weight: 700;
  letter-spacing: 2.5px;
  text-transform: uppercase;
  color: var(--orange);
}

/* ══════════════════════════════════
   SCROLL REVEAL
══════════════════════════════════ */
.reveal {
  opacity: 0;
  transform: translateY(26px);
  transition: opacity .6s ease, transform .6s ease;
}
.reveal.visible { opacity: 1; transform: none; }
.rd1 { transition-delay: .08s; }
.rd2 { transition-delay: .16s; }
.rd3 { transition-delay: .24s; }
.rd4 { transition-delay: .32s; }

/* ══════════════════════════════════
   RESPONSIVE
══════════════════════════════════ */
@media (max-width: 767px) {
  .about-hero h1 { font-size: clamp(3.5rem, 16vw, 5.5rem); }
  .sec { padding: 3.5rem 0; }
  .quote-card { padding: 2.2rem 1.8rem; }
  .values-section { padding: 2rem 1.5rem; }
}

        /* ═══════════════════════════
           RESPONSIVE
        ═══════════════════════════ */
        @media (max-width: 991px) {
            .hero-content { padding: 3rem 0 5rem; }
            #services, #how-it-works, #contact { padding: 4.5rem 0; }
            .cta-strip { padding: 2.5rem 2rem; }
            .sec { padding: 4rem 0; }
        }

        @media (max-width: 767px) {
            .hero-bg-layer {
                background:
                    linear-gradient(rgba(8,6,2,0.88), rgba(8,6,2,0.78)),
                    url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1200&q=80') center/cover no-repeat;
            }
            .hero-content { padding: 2.5rem 0 5rem; }
            .hero-content h1 { font-size: clamp(3.5rem, 15vw, 5rem); }
            .stat-num { font-size: 1.8rem; }
            .steps-connector::before { display: none; }
            .cta-strip { flex-direction: column; align-items: flex-start; }
            .btn-cta-dark { width: 100%; text-align: center; }
            footer .d-flex { flex-direction: column; gap: 0.5rem; text-align: center; }
            .about-hero h1 { font-size: clamp(3.5rem, 16vw, 5.5rem); }
            .sec { padding: 3.5rem 0; }
            .quote-card { padding: 2.2rem 1.8rem; }
            .values-section { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

   <!-- Navigation -->
   <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/logo.png" alt="ETOK Logo">
              
<span class="nav-title">
    <span class="text-car">Car</span> 
    <span class="text-air">Air</span> 
    <span class="text-conditioning">Conditioning</span> 
    <span class="text-services">Services</span>
</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <li class="nav-item"><a href="login.php" class="btn nav-login-btn ms-2">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ═══ HERO ═══ -->
    <section class="hero-section">
        <div class="hero-bg-layer"></div>
        <div class="container px-4">
            <div class="hero-content">
                <div class="text-reliable">Reliable &amp; Trusted</div>
                <h1>
                    <span class="text-car">Car </span><span class="text-air">Air</span><br>
                    <span class="text-conditioning">Conditioning</span><br>
                    <span class="text-services">Services</span>
                </h1>
                <p>Get your car's AC fixed fast and book your appointment online in just a few clicks. Same-day service available.</p>
                <a href="login.php" class="get-started-btn">
                    Get Started <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="hero-stats">
            <div class="stat"><div class="stat-num">500+</div><div class="stat-label">Cars Serviced</div></div>
            <div class="stat"><div class="stat-num">98%</div><div class="stat-label">Satisfaction Rate</div></div>
            <div class="stat"><div class="stat-num">7+</div><div class="stat-label">Years Experience</div></div>
            <div class="stat"><div class="stat-num">24/7</div><div class="stat-label">Support</div></div>
        </div>
    </section>

    <!-- ═══ SERVICES ═══ -->
    <section id="services">
        <div class="container px-4">
            <div class="reveal mb-5">
                <p class="section-eyebrow">What We Offer</p>
                <h2 class="section-heading">Our AC Services</h2>
                <p class="section-sub">Professional car air conditioning services you can trust — fast, affordable, and done right.</p>
            </div>
            <div class="row g-4">
                <div class="col-12 col-sm-6 col-lg-3 reveal reveal-d1">
                    <div class="service-card">
                        <div class="service-img-wrap">
                            <img src="https://images.unsplash.com/photo-1621905251189-08b45d6a269e?w=600&q=80" alt="AC Cleaning" onerror="this.src='https://placehold.co/600x200/161009/f5a623?text=AC+Cleaning'">
                        </div>
                        <div class="service-body">
                            <div class="service-icon-badge">🧹</div>
                            <h4>AC Cleaning</h4>
                            <p>Deep clean of evaporator coils, cabin filters, and ducts. Eliminates dust, mold, and bad odors for fresher air.</p>
                            <span class="service-tag"><i class="bi bi-clock me-1"></i> ~1 hour</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 reveal reveal-d2">
                    <div class="service-card">
                        <div class="service-img-wrap">
                            <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80" alt="AC Installation" onerror="this.src='https://placehold.co/600x200/161009/f5a623?text=AC+Installation'">
                        </div>
                        <div class="service-body">
                            <div class="service-icon-badge">⚙️</div>
                            <h4>AC Installation</h4>
                            <p>Full AC unit installation for new or replacement systems. We work with all car makes and models.</p><br>
                            <span class="service-tag"><i class="bi bi-clock me-1"></i> ~3–5 hours</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 reveal reveal-d3">
                    <div class="service-card">
                        <div class="service-img-wrap">
                            <img src="https://images.unsplash.com/photo-1530046339160-ce3e530c7d2f?w=600&q=80" alt="Consultation and Repair" onerror="this.src='https://placehold.co/600x200/161009/f5a623?text=Consultation+%26+Repair'">
                        </div>
                        <div class="service-body">
                            <div class="service-icon-badge">🔧</div>
                            <h4>Consultation &amp; Repair</h4>
                            <p>Expert diagnosis of AC issues — compressor, condenser, evaporator. Honest assessment before any repair.</p>
                            <span class="service-tag"><i class="bi bi-clock me-1"></i> ~1–2 hours</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 reveal reveal-d4">
                    <div class="service-card">
                        <div class="service-img-wrap">
                            <img src="assets/freon-refill.jpg" alt="Freon Recharge" onerror="this.src='https://placehold.co/600x200/161009/f5a623?text=Freon+Recharge'">
                        </div>
                        <div class="service-body">
                            <div class="service-icon-badge">❄️</div>
                            <h4>Freon Recharge</h4>
                            <p>Refrigerant top-up to restore full cooling power. Includes leak check to prevent rapid refrigerant loss.</p>
                            <span class="service-tag"><i class="bi bi-clock me-1"></i> ~30–45 mins</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ HOW IT WORKS ═══ -->
    <section id="how-it-works">
        <div class="container px-4">
            <div class="reveal text-center mb-5">
                <p class="section-eyebrow">Simple Process</p>
                <h2 class="section-heading">Book in 4 Easy Steps</h2>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-6 col-md-3 steps-connector reveal reveal-d1">
                    <div class="step-card">
                        <div class="step-num">1</div>
                        <h5>Choose Service</h5>
                        <p>Pick the AC service your car needs from our easy-to-browse menu.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 steps-connector reveal reveal-d2">
                    <div class="step-card">
                        <div class="step-num">2</div>
                        <h5>Pick a Schedule</h5>
                        <p>Select a date and time that works for you — even same day.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 steps-connector reveal reveal-d3">
                    <div class="step-card">
                        <div class="step-num">3</div>
                        <h5>Drop Off Car</h5>
                        <p>Bring your vehicle to our shop or request our mobile service.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 reveal reveal-d4">
                    <div class="step-card">
                        <div class="step-num">4</div>
                        <h5>Drive Cool</h5>
                        <p>Pick up your car, fully serviced and blowing cold air again.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ ABOUT US (full redesign) ═══ -->
    <div id="about">
<!-- ══════════════════════════════════
     OUR STORY
══════════════════════════════════ -->
<section class="sec">
  <div class="container px-4">
    <div class="row g-5 align-items-center">

      <!-- Text -->
      <div class="col-lg-6 reveal">
        <p class="eyebrow">Our Story</p>
        <h2 class="sec-heading">From a Small Garage<br>to CDO's Trusted Shop</h2>
        <div style="width:48px;height:3px;background:var(--orange);border-radius:2px;margin-bottom:1.5rem;"></div>
        <div class="story-icon">🔧</div>
        <p class="story-body">
          Started from a small garage in <strong style="color:var(--white)">Macanhan, Carmen</strong>, ETOK Car AC Services was built on one simple belief — every driver deserves a cool, comfortable ride.
        </p>
        <p class="story-body mt-3">
          What began as a one-man operation has grown into a trusted local shop, serving hundreds of satisfied customers across CDO. From basic freon recharges to full AC installations, we've handled it all — and we're just getting started.
        </p>
        <div class="d-flex gap-3 mt-4 flex-wrap">
          <div style="background:rgba(245,166,35,.09);border:1px solid rgba(245,166,35,.25);border-radius:12px;padding:14px 22px;text-align:center;">
            <div style="font-family:'Bebas Neue',sans-serif;font-size:2rem;color:var(--orange);line-height:1;">2018</div>
            <div style="font-size:.68rem;color:var(--gray);letter-spacing:1.5px;text-transform:uppercase;">Founded</div>
          </div>
          <div style="background:rgba(245,166,35,.09);border:1px solid rgba(245,166,35,.25);border-radius:12px;padding:14px 22px;text-align:center;">
            <div style="font-family:'Bebas Neue',sans-serif;font-size:2rem;color:var(--orange);line-height:1;">CDO</div>
            <div style="font-size:.68rem;color:var(--gray);letter-spacing:1.5px;text-transform:uppercase;">Based In</div>
          </div>
          <div style="background:rgba(245,166,35,.09);border:1px solid rgba(245,166,35,.25);border-radius:12px;padding:14px 22px;text-align:center;">
            <div style="font-family:'Bebas Neue',sans-serif;font-size:2rem;color:var(--orange);line-height:1;">4</div>
            <div style="font-size:.68rem;color:var(--gray);letter-spacing:1.5px;text-transform:uppercase;">Services</div>
          </div>
        </div>
      </div>

      <!-- Image -->
      <div class="col-lg-6 reveal rd2">
        <div class="story-img-wrap">
          <img src="https://images.unsplash.com/photo-1530046339160-ce3e530c7d2f?w=800&q=80"
               alt="ETOK Workshop"
               onerror="this.src='https://placehold.co/800x500/111009/F5A623?text=ETOK+Workshop'">
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════
     MISSION / VISION / APPROACH
══════════════════════════════════ -->
<section class="sec sec-alt">
  <div class="container px-4">
    <div class="text-center reveal mb-5">
      <p class="eyebrow">What We Stand For</p>
      <h2 class="sec-heading">Our Purpose &amp; Direction</h2>
    </div>
    <div class="row g-4">

      <div class="col-md-4 reveal rd1">
        <div class="etok-card">
          <div class="mvp-icon mb-3">🎯</div>
          <div class="mvp-title" style="font-size:1.1rem;margin-bottom:.5rem;">Our Mission</div>
          <p class="mvp-body">
            To provide fast, reliable, and affordable AC services that keep every vehicle running cool — with honesty and craftsmanship at every step.
          </p>
        </div>
      </div>

      <div class="col-md-4 reveal rd2">
        <div class="etok-card" style="border-color:rgba(245,166,35,.3);">
          <div class="mvp-icon mb-3">👁️</div>
          <div class="mvp-title" style="font-size:1.1rem;margin-bottom:.5rem;">Our Vision</div>
          <p class="mvp-body">
            To be the most trusted automotive AC service center in Northern Mindanao — known for quality work and genuine customer care.
          </p>
        </div>
      </div>

      <div class="col-md-4 reveal rd3">
        <div class="etok-card">
          <div class="mvp-icon mb-3">💡</div>
          <div class="mvp-title" style="font-size:1.1rem;margin-bottom:.5rem;">Our Approach</div>
          <p class="mvp-body">
            Honest diagnosis, quality parts, and transparent pricing — every single time. No surprises, no upsells. Just straightforward service.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════
     MEET THE TEAM
══════════════════════════════════ -->
<section class="sec">
  <div class="container px-4">
    <div class="text-center reveal mb-5">
      <p class="eyebrow">The People Behind ETOK</p>
      <h2 class="sec-heading">Meet the Team</h2>
      <p class="sec-sub mx-auto">Skilled hands, honest hearts — every member of our team is dedicated to getting your AC back in top shape.</p>
    </div>
    <div class="row g-4 justify-content-center">

      <div class="col-6 col-md-3 reveal rd1">
        <div class="team-card">
          <div class="team-avatar">A</div>
          <div class="team-name">Arlene Pantallano</div>
          <div class="team-role">Owner &amp; Manager</div>
          <p style="font-size:.78rem;color:var(--gray);margin-top:.75rem;line-height:1.6;font-weight:300;">
            The driving force behind ETOK — leading the shop with passion and integrity since day one.
          </p>
        </div>
      </div>

      <div class="col-6 col-md-3 reveal rd2">
        <div class="team-card">
          <div class="team-avatar">E</div>
          <div class="team-name">Etok Pantallano</div>
          <div class="team-role">Lead Technician</div>
          <p style="font-size:.78rem;color:var(--gray);margin-top:.75rem;line-height:1.6;font-weight:300;">
            Master of the compressor and everything in between. Decades of hands-on AC experience.
          </p>
        </div>
      </div>

      <div class="col-6 col-md-3 reveal rd3">
        <div class="team-card">
          <div class="team-avatar">J</div>
          <div class="team-name">Junior Reyes</div>
          <div class="team-role">AC Specialist</div>
          <p style="font-size:.78rem;color:var(--gray);margin-top:.75rem;line-height:1.6;font-weight:300;">
            Refrigerant expert and leak detection specialist. If it's cold and broken, Junior fixes it.
          </p>
        </div>
      </div>

      <div class="col-6 col-md-3 reveal rd4">
        <div class="team-card">
          <div class="team-avatar">M</div>
          <div class="team-name">Mark Santos</div>
          <div class="team-role">Service Advisor</div>
          <p style="font-size:.78rem;color:var(--gray);margin-top:.75rem;line-height:1.6;font-weight:300;">
            Your first point of contact. Mark ensures every job is understood, quoted fairly, and completed on time.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════
     CORE VALUES
══════════════════════════════════ -->
<section class="sec sec-alt">
  <div class="container px-4">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5 reveal">
        <p class="eyebrow">What Drives Us</p>
        <h2 class="sec-heading">Our Core Values</h2>
        <p class="sec-sub">These aren't just words on a wall — they're the standards we hold ourselves to every single day, with every single customer.</p>
      </div>
      <div class="col-lg-7 reveal rd2">
        <div class="values-section">
          <div class="d-flex flex-wrap gap-2">
            <span class="value-chip">✅ Integrity</span>
            <span class="value-chip">⚡ Quality Work</span>
            <span class="value-chip">🤝 Customer First</span>
            <span class="value-chip">💰 Fair Pricing</span>
            <span class="value-chip">⏱️ On-Time Service</span>
            <span class="value-chip">🌟 Excellence</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════
     QUOTE
══════════════════════════════════ -->
<section class="sec">
  <div class="container px-4">
    <div class="quote-card reveal">
      <p class="quote-text">
        "Your comfort is our priority. We treat every vehicle like our own — with care, honesty, and the expertise it deserves."
      </p>
      <div class="quote-author">— Arlene Pantallano, Owner</div>
    </div>

    <!-- CTA -->
    <div class="text-center mt-5 reveal rd1">
      <p class="eyebrow">Ready to Experience ETOK?</p>
      <h2 class="sec-heading" style="font-size:clamp(2rem,4vw,3rem);">Book Your Appointment Today</h2>
      <p class="sec-sub mx-auto mb-4">Slots fill up fast — secure yours now and ride cool again.</p>
      <a href="login.php" class="get-started-btn">
        Get Started <i class="bi bi-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</section>
    </div>

    <!-- ═══ CONTACT ═══ -->
    <section id="contact">
        <div class="container px-4">
            <div class="reveal text-center mb-5">
                <p class="section-eyebrow">Get In Touch</p>
                <h2 class="section-heading">Contact Us</h2>
                <p class="section-sub mx-auto">Have questions? We're always ready to help you get back on the road — cool and comfortable.</p>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-sm-6 col-md-4 reveal reveal-d1">
                    <div class="contact-card">
                        <i class="bi bi-geo-alt-fill ci"></i>
                        <h6>Our Location</h6>
                        <p>Apitong St. Macanhan, Carmen, CDOC</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4 reveal reveal-d2">
                    <div class="contact-card">
                        <i class="bi bi-telephone-fill ci"></i>
                        <h6>Call / Text</h6>
                        <p>0906-943-6321</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4 reveal reveal-d3">
                    <div class="contact-card">
                        <i class="bi bi-clock-fill ci"></i>
                        <h6>Working Hours</h6>
                        <p>Mon–Sat: 8AM – 6PM</p>
                    </div>
                </div>
            </div>
            <div class="cta-strip reveal">
                <div>
                    <h3>Ready to Ride Cool Again?</h3>
                    <p>Book your appointment today — slots fill up fast!</p>
                </div>
                <a href="login.php" class="btn-cta-dark">Book Now <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </section>

    <!-- ═══ FOOTER ═══ -->
    <footer>
        <div class="container px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>© 2026 <strong>ETOK</strong> Car Air Conditioning Services. All rights reserved.</div>
                <div>📍 Apitong St. Macanhan, Carmen, CDOC &nbsp;|&nbsp; 📞 0906-943-6321</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const reveals = document.querySelectorAll('.reveal');
        const obs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
            });
        }, { threshold: 0.08 });
        reveals.forEach(el => obs.observe(el));
    </script>
</body>
</html>