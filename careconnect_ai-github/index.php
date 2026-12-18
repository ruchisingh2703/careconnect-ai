<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareConnect AI | Voice-First Elder Care</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/app.css">

    <style>
        .public-navbar {
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .hero-section {
            position: relative;
            overflow: hidden;
            padding: 100px 0 135px;
            background:
                radial-gradient(circle at 88% 20%, rgba(76, 123, 239, 0.2), transparent 28%),
                radial-gradient(circle at 10% 85%, rgba(51, 182, 199, 0.12), transparent 28%),
                linear-gradient(135deg, #f8faff, #ffffff);
        }

        .hero-section::before {
            position: absolute;
            top: -150px;
            right: -120px;
            width: 510px;
            height: 510px;
            border: 1px solid rgba(66, 109, 229, 0.12);
            border-radius: 50%;
            content: "";
        }

        .hero-badge {
            display: inline-flex;
            gap: 8px;
            align-items: center;
            padding: 9px 14px;
            color: var(--primary);
            background: var(--primary-light);
            border-radius: 30px;
            font-size: 0.77rem;
            font-weight: 800;
            letter-spacing: 0.8px;
        }

        .hero-badge span {
            width: 8px;
            height: 8px;
            background: var(--green);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--green);
        }

        .hero-title {
            max-width: 750px;
            margin: 22px 0;
            color: var(--navy);
            font-family: "Manrope", Arial, sans-serif;
            font-size: clamp(2.9rem, 5vw, 5.3rem);
            font-weight: 800;
            line-height: 1.04;
            letter-spacing: -2.8px;
        }

        .hero-title strong {
            color: var(--primary);
        }

        .hero-description {
            max-width: 620px;
            color: var(--muted);
            font-size: 1.08rem;
            line-height: 1.85;
        }

        .hero-trust {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 30px;
            color: #53627b;
            font-size: 0.87rem;
            font-weight: 700;
        }

        .hero-trust span::before {
            margin-right: 6px;
            color: var(--green);
            content: "✓";
        }

        .assistant-panel {
            position: relative;
            padding: 34px;
            overflow: hidden;
            color: white;
            background: linear-gradient(145deg, #183a83, #315fd1);
            border-radius: 28px;
            box-shadow: 0 25px 55px rgba(37, 74, 160, 0.26);
        }

        .assistant-panel::before {
            position: absolute;
            top: -55px;
            right: -50px;
            width: 210px;
            height: 210px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 50%;
            content: "";
        }

        .assistant-panel::after {
            position: absolute;
            right: 25px;
            bottom: -70px;
            width: 160px;
            height: 160px;
            background: rgba(49, 182, 199, 0.22);
            border-radius: 50%;
            content: "";
        }

        .mic-circle {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 105px;
            height: 105px;
            margin-bottom: 28px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            font-size: 3rem;
        }

        .assistant-panel h2,
        .assistant-panel p,
        .assistant-status {
            position: relative;
            z-index: 1;
        }

        .assistant-panel h2 {
            font-family: "Manrope", Arial, sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
        }

        .assistant-panel p {
            color: #d7e3ff;
            line-height: 1.75;
        }

        .assistant-status {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 14px;
            margin-top: 24px;
            color: var(--text);
            background: white;
            border-radius: 14px;
        }

        .assistant-status .status-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            color: var(--green);
            background: var(--green-light);
            border-radius: 10px;
            font-size: 1.1rem;
        }

        .assistant-status strong,
        .assistant-status small {
            display: block;
        }

        .assistant-status small {
            color: var(--muted);
        }

        .homepage-stats {
            position: relative;
            z-index: 2;
            margin-top: -46px;
        }

        .homepage-stat {
            height: 100%;
            padding: 25px;
            text-align: center;
            background: white;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .homepage-stat h3 {
            margin-bottom: 5px;
            color: var(--primary);
            font-family: "Manrope", Arial, sans-serif;
            font-size: 1.45rem;
            font-weight: 800;
        }

        .homepage-stat p {
            margin: 0;
            color: var(--muted);
            font-size: 0.86rem;
        }

        .public-section {
            padding: 100px 0;
        }

        .section-label {
            color: var(--primary);
            font-size: 0.77rem;
            font-weight: 800;
            letter-spacing: 1.4px;
        }

        .section-heading {
            max-width: 740px;
            margin: 10px auto;
            color: var(--navy);
            font-family: "Manrope", Arial, sans-serif;
            font-size: clamp(2.1rem, 3.5vw, 3.3rem);
            font-weight: 800;
            letter-spacing: -1.4px;
        }

        .section-description {
            max-width: 660px;
            margin: auto;
            color: var(--muted);
            line-height: 1.8;
        }

        .info-card,
        .feature-card {
            height: 100%;
            padding: 29px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            transition: 0.2s ease;
        }

        .feature-card:hover {
            border-color: #bfd0ff;
            box-shadow: var(--shadow);
            transform: translateY(-5px);
        }

        .card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            margin-bottom: 20px;
            border-radius: 15px;
            font-size: 1.55rem;
        }

        .blue-icon { color: #315fd1; background: #eaf0ff; }
        .red-icon { color: #d53d59; background: #ffebef; }
        .green-icon { color: #1c915d; background: #e7f9ef; }
        .yellow-icon { color: #b97d0d; background: #fff4dc; }
        .purple-icon { color: #7443c2; background: #f0e9ff; }
        .cyan-icon { color: #168ba0; background: #e2f8fb; }

        .info-card h3,
        .feature-card h3 {
            color: var(--navy);
            font-family: "Manrope", Arial, sans-serif;
            font-size: 1.13rem;
            font-weight: 800;
        }

        .info-card p,
        .feature-card p {
            margin-bottom: 0;
            color: var(--muted);
            line-height: 1.75;
        }

        .how-section {
            color: white;
            background:
                radial-gradient(circle at 20% 20%, rgba(78, 129, 239, 0.27), transparent 28%),
                linear-gradient(135deg, #0c1d3c, #173f88);
        }

        .how-section .section-heading {
            color: white;
        }

        .how-section .section-description {
            color: #c9d7ee;
        }

        .how-step {
            display: flex;
            gap: 16px;
            align-items: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.13);
            border-radius: 15px;
        }

        .step-number {
            display: flex;
            flex: 0 0 48px;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            color: white;
            background: rgba(255, 255, 255, 0.16);
            border-radius: 50%;
            font-weight: 800;
        }

        .how-step h3 {
            margin: 0 0 4px;
            font-size: 1.06rem;
            font-weight: 800;
        }

        .how-step p {
            margin: 0;
            color: #cbd9f1;
            font-size: 0.9rem;
        }

        .contact-section {
            background: #edf3ff;
        }

        .contact-card {
            padding: 34px;
            height: 100%;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow);
        }

        .contact-item {
            display: flex;
            gap: 13px;
            align-items: flex-start;
            margin-top: 22px;
        }

        .contact-item-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            color: var(--primary);
            background: var(--primary-light);
            border-radius: 11px;
            font-size: 1.05rem;
        }

        .contact-item strong,
        .contact-item span {
            display: block;
        }

        .contact-item span {
            margin-top: 3px;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .cta-section {
            padding: 90px 0;
            color: white;
            text-align: center;
            background: linear-gradient(135deg, #315fd1, #193b84);
        }

        .cta-section h2 {
            max-width: 700px;
            margin: auto;
            font-family: "Manrope", Arial, sans-serif;
            font-size: clamp(2.2rem, 3.5vw, 3.4rem);
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .cta-section p {
            color: #dce7ff;
        }

        .public-footer {
            padding: 64px 0 25px;
            color: #b7c1d2;
            background: #0b1220;
        }

        .footer-brand {
            color: white;
            font-family: "Manrope", Arial, sans-serif;
            font-size: 1.25rem;
            font-weight: 800;
            text-decoration: none;
        }

        .footer-brand span {
            color: #8baeff;
        }

        .footer-description {
            max-width: 330px;
            margin-top: 15px;
            color: #aab5c6;
            line-height: 1.7;
        }

        .public-footer h3 {
            margin-bottom: 15px;
            color: white;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .footer-links {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 9px;
        }

        .footer-links a {
            color: #aeb9c9;
            font-size: 0.84rem;
            text-decoration: none;
        }

        .footer-links a:hover {
            color: #8baeff;
        }

        .footer-line {
            height: 1px;
            margin: 32px 0 20px;
            background: rgba(255, 255, 255, 0.13);
        }

        .footer-bottom {
            color: #8290a6;
            font-size: 0.79rem;
        }

        @media (max-width: 991px) {
            .hero-section {
                padding-top: 70px;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                letter-spacing: -1.5px;
            }

            .homepage-stats {
                margin-top: 0;
            }

            .public-section {
                padding: 65px 0;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg public-navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            CareConnect AI
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainMenu"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>

                <li class="nav-item">
                    <a href="family/login.php" class="btn btn-outline-primary px-4">
                        Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section id="home" class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge">
                    <span></span>
                    VOICE-FIRST ELDER CARE PLATFORM
                </div>

                <h1 class="hero-title">
                    Care that listens.<br>
                    Support that <strong>responds.</strong>
                </h1>

                <p class="hero-description">
                    CareConnect AI makes everyday digital support simpler for senior citizens.
                    Users can request emergency help, maintain health records, manage trusted
                    contacts, and stay connected with family.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="elder/login.php" class="btn btn-primary btn-lg px-4">
                        Elder Login
                    </a>

                    <a href="family/login.php" class="btn btn-outline-primary btn-lg px-4">
                        Family Login
                    </a>
                </div>

                <div class="hero-trust">
                    <span>Hindi & English</span>
                    <span>Emergency SOS</span>
                    <span>Family Monitoring</span>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="assistant-panel">
                    <div class="mic-circle">🎙</div>

                    <h2>“How can I help you today?”</h2>

                    <p>
                        A simple, voice-led interface designed around support,
                        safety, and everyday independence.
                    </p>

                    <div class="assistant-status">
                        <div class="status-icon">✓</div>

                        <div>
                            <strong>CareConnect is ready</strong>
                            <small>Voice support • SOS • Health logs</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="homepage-stats">
            <div class="row g-0">
                <div class="col-md-4">
                    <div class="homepage-stat">
                        <h3>Voice</h3>
                        <p>Easy Hindi and English interaction</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="homepage-stat">
                        <h3>SOS</h3>
                        <p>Emergency alert and location workflow</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="homepage-stat">
                        <h3>Family</h3>
                        <p>Connected health and activity monitoring</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="public-section">
    <div class="container">
        <div class="text-center">
            <p class="section-label">ABOUT CARECONNECT AI</p>

            <h2 class="section-heading">
                Technology that makes elderly care simpler, safer, and more connected.
            </h2>

            <p class="section-description">
                Elderly users often struggle with complex menus, small text, and separate
                applications. CareConnect AI combines essential support in one accessible platform.
            </p>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-4">
                <div class="info-card">
                    <div class="card-icon blue-icon">◎</div>
                    <h3>Our Mission</h3>
                    <p>Help elderly users access essential digital support with confidence.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="card-icon green-icon">◉</div>
                    <h3>Our Vision</h3>
                    <p>Create a better connection between seniors, technology, and family care.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="card-icon purple-icon">✓</div>
                    <h3>Our Focus</h3>
                    <p>Voice accessibility, emergency support, health awareness, and family monitoring.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="services" class="public-section" style="background:#f7f9fd;">
    <div class="container">
        <div class="text-center">
            <p class="section-label">OUR SERVICES</p>

            <h2 class="section-heading">
                Designed for support, safety, and everyday independence.
            </h2>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="card-icon red-icon">🚨</div>
                    <h3>Emergency SOS</h3>
                    <p>Send an emergency alert with available location details to connected family members.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="card-icon blue-icon">🎙</div>
                    <h3>Voice Commands</h3>
                    <p>Use browser-based English and Hindi voice commands for important actions.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="card-icon green-icon">♥</div>
                    <h3>Health Records</h3>
                    <p>Record blood pressure, blood sugar, health notes, and health history.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="card-icon yellow-icon">☎</div>
                    <h3>Trusted Contacts</h3>
                    <p>Save family and emergency contacts for quick access on mobile devices.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="card-icon purple-icon">👥</div>
                    <h3>Family Dashboard</h3>
                    <p>Family members can view linked profiles, alerts, activity, and health records.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="card-icon cyan-icon">◷</div>
                    <h3>Activity History</h3>
                    <p>Maintain a clear history of voice activity, SOS events, and health updates.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="how-section public-section">
    <div class="container">
        <div class="text-center">
            <p class="section-label" style="color:#9dbbff;">HOW IT WORKS</p>

            <h2 class="section-heading">
                Simple for elders. Connected for families.
            </h2>

            <p class="section-description">
                The system follows a simple flow from request to support.
            </p>
        </div>

        <div class="row g-3 mt-4">
            <div class="col-md-4">
                <div class="how-step">
                    <div class="step-number">01</div>

                    <div>
                        <h3>Speak or Tap</h3>
                        <p>The elder uses a simple screen option or gives a voice command.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="how-step">
                    <div class="step-number">02</div>

                    <div>
                        <h3>System Records</h3>
                        <p>PHP processes the request and MySQL securely stores the required data.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="how-step">
                    <div class="step-number">03</div>

                    <div>
                        <h3>Family Responds</h3>
                        <p>Important alerts and health records become visible in the Family Dashboard.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="contact-section public-section">
    <div class="container">
        <div class="text-center mb-5">
            <p class="section-label">CONTACT US</p>

            <h2 class="section-heading">
                Let’s make elder care more connected.
            </h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="contact-card">
                    <h3 class="fw-bold">Get in touch</h3>

                    <p class="text-secondary">
                        For project questions, suggestions, or support,
                        contact the CareConnect AI team.
                    </p>

                    <div class="contact-item">
                        <div class="contact-item-icon">✉</div>
                        <div>
                            <strong>Email</strong>
                            <span>careconnectai@example.com</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-item-icon">☎</div>
                        <div>
                            <strong>Phone</strong>
                            <span>+91 98765 43210</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-item-icon">⌖</div>
                        <div>
                            <strong>Location</strong>
                            <span>India</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-card">
                    <h3 class="fw-bold mb-4">Send a message</h3>

                    <?php if (isset($_GET["contact"]) && $_GET["contact"] === "success"): ?>
                        <div class="alert alert-success">
                            Thank you. Your message has been sent successfully.
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET["contact"]) && $_GET["contact"] === "error"): ?>
                        <div class="alert alert-danger">
                            Message could not be sent. Please try again.
                        </div>
                    <?php endif; ?>

                    <form action="contact_submit.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Your Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary px-4">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Support independence. Stay connected. Respond when it matters.</h2>

        <p class="mt-3">
            Start using CareConnect AI with an Elder or Family account.
        </p>

        <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">
            <a href="elder/register.php" class="btn btn-light btn-lg px-4 text-primary">
                Create Elder Account
            </a>

            <a href="family/register.php" class="btn btn-outline-light btn-lg px-4">
                Create Family Account
            </a>
        </div>
    </div>
</section>

<footer class="public-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <a class="footer-brand" href="index.php">
                    CARECONNECT <span>AI</span>
                </a>

                <p class="footer-description">
                    Voice-first elder care management designed to connect seniors and families.
                </p>
            </div>

            <div class="col-6 col-md-2">
                <h3>COMPANY</h3>

                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#services">Services</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-2">
                <h3>ACCOUNT</h3>

                <ul class="footer-links">
                    <li><a href="elder/login.php">Elder Login</a></li>
                    <li><a href="family/login.php">Family Login</a></li>
                    <li><a href="family/register.php">Register</a></li>
                </ul>
            </div>

            <div class="col-12 col-md-3">
                <h3>CONTACT</h3>

                <ul class="footer-links">
                    <li><a href="#contact">Contact Us</a></li>
                    <li><a href="mailto:careconnectai@example.com">careconnectai@example.com</a></li>
                    <li><a href="tel:+919876543210">+91 98765 43210</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-line"></div>

        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 footer-bottom">
            <span>© <?php echo date("Y"); ?> CareConnect AI. All rights reserved.</span>
            <span>Voice-first elder care management system.</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/theme.js"></script>
<style>
    #themeToggle {
        position: fixed;
        right: 22px;
        bottom: 22px;
        z-index: 9999;
        padding: 12px 17px;
        color: #ffffff;
        background: linear-gradient(135deg, #315fd1, #183a83);
        border: none;
        border-radius: 30px;
        box-shadow: 0 10px 25px rgba(20, 50, 110, 0.3);
        font-family: Arial, sans-serif;
        font-size: 0.85rem;
        font-weight: bold;
        cursor: pointer;
    }

    #themeToggle:hover {
        transform: translateY(-2px);
    }

    html[data-theme="dark"] body {
        color: #eef4ff !important;
        background: #091426 !important;
    }

    html[data-theme="dark"] .navbar {
        background: #0d1c33 !important;
        border-color: #263b5c !important;
    }

    html[data-theme="dark"] .navbar-brand,
    html[data-theme="dark"] .nav-link {
        color: #ffffff !important;
    }

    html[data-theme="dark"] .hero-section {
        background:
            radial-gradient(circle at 88% 20%, rgba(76, 123, 239, 0.2), transparent 28%),
            linear-gradient(135deg, #091426, #102447) !important;
    }

    html[data-theme="dark"] .hero-title,
    html[data-theme="dark"] .section-heading {
        color: #f4f7ff !important;
    }

    html[data-theme="dark"] .hero-description,
    html[data-theme="dark"] .section-description,
    html[data-theme="dark"] .text-secondary {
        color: #b7c6da !important;
    }

    html[data-theme="dark"] .about-section,
    html[data-theme="dark"] .contact-section,
    html[data-theme="dark"] section[style] {
        background: #0c1b31 !important;
    }

    html[data-theme="dark"] .info-card,
    html[data-theme="dark"] .feature-card,
    html[data-theme="dark"] .contact-card,
    html[data-theme="dark"] .homepage-stat {
        color: #edf4ff !important;
        background: #11223d !important;
        border-color: #2b4265 !important;
    }

    html[data-theme="dark"] .info-card h3,
    html[data-theme="dark"] .feature-card h3,
    html[data-theme="dark"] .contact-card h3 {
        color: #ffffff !important;
    }

    html[data-theme="dark"] .info-card p,
    html[data-theme="dark"] .feature-card p,
    html[data-theme="dark"] .homepage-stat p {
        color: #b7c6da !important;
    }

    html[data-theme="dark"] .form-control,
    html[data-theme="dark"] textarea.form-control {
        color: #ffffff !important;
        background: #09172b !important;
        border-color: #324968 !important;
    }

    html[data-theme="dark"] .form-label {
        color: #d9e6f8 !important;
    }

    html[data-theme="dark"] #themeToggle {
        color: #14213a;
        background: linear-gradient(135deg, #ffffff, #dbe7ff);
    }
</style>

<script>
    (function () {
        const savedTheme = localStorage.getItem("careconnectTheme");

        if (savedTheme === "dark") {
            document.documentElement.setAttribute("data-theme", "dark");
        }

        const themeButton = document.createElement("button");

        themeButton.id = "themeToggle";

        function updateButtonText() {
            const isDark =
                document.documentElement.getAttribute("data-theme") === "dark";

            themeButton.innerHTML = isDark
                ? "☀ Light Mode"
                : "☾ Dark Mode";
        }

        updateButtonText();

        themeButton.addEventListener("click", function () {
            const isDark =
                document.documentElement.getAttribute("data-theme") === "dark";

            if (isDark) {
                document.documentElement.removeAttribute("data-theme");
                localStorage.setItem("careconnectTheme", "light");
            } else {
                document.documentElement.setAttribute("data-theme", "dark");
                localStorage.setItem("careconnectTheme", "dark");
            }

            updateButtonText();
        });

        document.body.appendChild(themeButton);
    })();
</script>
</body>
</html>