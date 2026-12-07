<?php
$pageTitle = "Aliezandra Abando | IT Portfolio";
$fullName = "Aliezandra Abando";
$email = "zandraabando27@gmail.com"; // Update if you want to use another public email.
$phone = "09352812023";                  // Update or remove before publishing.
$location = "Batangas, Philippines";      // Edit this to your preferred public location.

$skills = [
    "IT Support & Troubleshooting",
    "Software Installation & Deployment",
    "Web Development",
    "PHP, HTML, CSS & JavaScript",
    "Database Management",
    "Xero & Simpro",
    "Microsoft Office",
    "Technical Documentation"
];

$services = [
    [
        "number" => "01",
        "title" => "IT SUPPORT",
        "description" => "Basic technical support, software installation, troubleshooting, and assistance with day-to-day IT operations."
    ],
    [
        "number" => "02",
        "title" => "WEB DEVELOPMENT",
        "description" => "Building and improving responsive web pages using PHP, HTML, CSS, JavaScript, and database technologies."
    ],
    [
        "number" => "03",
        "title" => "ADMINISTRATIVE SUPPORT",
        "description" => "Organizing digital records, handling data entry, preparing reports, and supporting everyday business operations."
    ]
];

$projects = [
    [
        "category" => "THESIS PROJECT",
        "title" => "SJPCF eVitalsHub",
        "description" => "An IoT-based health kiosk concept for capturing vital signs and supporting appointment scheduling at San Jose Primary Care Facility.",
        "stack" => "PHP · JavaScript · MariaDB · Raspberry Pi · ESP32"
    ],
    [
        "category" => "WEB DEVELOPMENT",
        "title" => "Conti E-commerce Website",
        "description" => "Contributed to the UI/UX design, admin-side styling improvements, documentation, and usability checking for a cake shop e-commerce project.",
        "stack" => "PHP · CSS · Figma · Hostinger"
    ]
];

$experiences = [
    [
        "date" => "JUNE 2026 – DECEMBER 2026",
        "role" => "Marketing Officer / Operator",
        "company" => "Clearbooks Business Consultancy Services",
        "details" => [
            "Created and managed promotional content for marketing campaigns.",
            "Handled client inquiries, follow-ups, and marketing coordination.",
            "Prepared marketing materials and supported brand awareness activities.",
            "Assisted with accounting-related records, timesheets, payroll support, and data entry."
        ]
    ],
    [
        "date" => "SEPTEMBER 2025 – DECEMBER 2025",
        "role" => "Technical Support Intern (IT Department)",
        "company" => "ARC System Solutions, Lipa City",
        "details" => [
            "Assisted in technical support and troubleshooting of computer systems, hardware, and network issues.",
            "Performed software deployment, installation, configuration, and weekly reporting."
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio of Aliezandra Abando, IT graduate with experience in technical support, software development, and administrative operations.">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="site-shell">
    <div class="browser-bar" aria-hidden="true">
        <div class="browser-dots"><span></span><span></span><span></span></div>
        <div class="browser-address"></div>
    </div>

    <header class="site-header">
        <a class="wordmark" href="#home" aria-label="Aliezandra Abando home">AA<span>.</span></a>
        <button class="menu-toggle" id="menuToggle" aria-label="Open navigation" aria-expanded="false">☰</button>
        <nav class="main-nav" id="mainNav">
            <a href="#home">HOME</a>
            <a href="#about">ABOUT</a>
            <a href="#skills">SKILLS</a>
            <a href="#experience">EXPERIENCE</a>
            <a href="#projects">PROJECTS</a>
            <a href="#contact">CONTACT</a>
        </nav>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="hero-image"></div>
            <div class="hero-shade"></div>
            <div class="hero-content">
                <span class="sun-mark">✳</span>
                <p class="eyebrow light">WELCOME TO MY PORTFOLIO</p>
                <h1>ALIEZANDRA<br><span>ABANDO</span></h1>
                <p class="hero-role">IT GRADUATE · IT SUPPORT · SOFTWARE DEVELOPMENT</p>
                <p class="hero-intro">A detail-oriented IT graduate with experience in technical support, software development, and administrative operations. I enjoy learning, solving problems, and creating practical digital solutions.</p>
                <a class="outline-link light-link" href="#about">EXPLORE MY WORK <span>↗</span></a>
            </div>
            <div class="hero-index">PORTFOLIO — 2026</div>
        </section>

        <section class="ticker" id="skills" aria-label="Technical skills">
            <?php foreach (["IT SUPPORT", "WEB DEVELOPMENT", "SOFTWARE", "DATABASE", "TECHNICAL DOCUMENTATION"] as $item): ?>
                <span>✳</span><strong><?= htmlspecialchars($item) ?></strong>
            <?php endforeach; ?>
        </section>

        <section class="intro-grid section-anchor" id="about">
            <div class="intro-visual">
                <div class="portrait-frame portrait-one">
                    <img src="assets/profile.webp" alt="Professional portrait of Aliezandra Abando">
                </div>
                <div class="portrait-note">CURIOUS MIND.<br>CONTINUOUS GROWTH.</div>
                <div class="vertical-caption">A LITTLE ABOUT ME — 01</div>
            </div>
            <div class="intro-copy">
                <p class="eyebrow">GET TO KNOW ME</p>
                <h2>BUILDING MY PATH IN <em>TECHNOLOGY.</em></h2>
                <p class="body-copy">I am an Information Technology graduate with experience in software development, IT support, and daily administrative operations. My background includes technical troubleshooting, web development, documentation, and assisting with system-related tasks.</p>
                <p class="body-copy">I value continuous learning, teamwork, and practical problem-solving. I am eager to contribute my skills while continuing to grow in the field of information technology.</p>
                <div class="intro-actions">
                    <a class="small-button" href="#experience">MY EXPERIENCE</a>
                    <a class="small-button" href="#projects">VIEW PROJECTS</a>
                    <a class="small-button" href="mailto:<?= htmlspecialchars($email) ?>">SAY HELLO ↗</a>
                </div>
                <p class="signature">Aliezandra Abando</p>
            </div>
        </section>

        <section class="services-section section-anchor" id="services">
            <div class="section-heading">
                <p class="eyebrow">WHAT I CAN CONTRIBUTE</p>
                <h2>AREAS OF <em>EXPERTISE</em></h2>
            </div>
            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <article class="service-card">
                        <span class="card-number"><?= htmlspecialchars($service["number"]) ?></span>
                        <h3><?= htmlspecialchars($service["title"]) ?></h3>
                        <p><?= htmlspecialchars($service["description"]) ?></p>
                        <a href="#contact" class="text-link">LET'S CONNECT <span>↗</span></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="quote-band">
            <div class="quote-photo"></div>
            <div class="quote-overlay"></div>
            <div class="quote-content">
                <span class="sun-mark">✳</span>
                <p class="eyebrow light">MY WORKING PRINCIPLE</p>
                <h2>STAY CURIOUS.<br>KEEP <em>BUILDING.</em></h2>
                <p>Every project is an opportunity to learn something new, improve a process, and create something meaningful.</p>
            </div>
        </section>

        <section class="skills-section section-anchor" id="technical-skills">
            <div class="section-heading">
                <p class="eyebrow">TOOLS & CAPABILITIES</p>
                <h2>SKILLS & <em>TECHNOLOGIES</em></h2>
            </div>
            <div class="skill-list">
                <?php foreach ($skills as $index => $skill): ?>
                    <div class="skill-item"><span><?= str_pad((string)($index + 1), 2, "0", STR_PAD_LEFT) ?></span><strong><?= htmlspecialchars($skill) ?></strong><i>↗</i></div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="experience-section section-anchor" id="experience">
            <div class="section-heading">
                <p class="eyebrow">WHERE I'VE LEARNED & CONTRIBUTED</p>
                <h2>EXPERIENCE</h2>
            </div>
            <div class="timeline">
                <?php foreach ($experiences as $job): ?>
                    <article class="timeline-item">
                        <p class="timeline-date"><?= htmlspecialchars($job["date"]) ?></p>
                        <div>
                            <h3><?= htmlspecialchars($job["role"]) ?></h3>
                            <p class="company"><?= htmlspecialchars($job["company"]) ?></p>
                            <ul>
                                <?php foreach ($job["details"] as $detail): ?>
                                    <li><?= htmlspecialchars($detail) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="projects-section section-anchor" id="projects">
            <div class="section-heading">
                <p class="eyebrow">SELECTED WORK</p>
                <h2>PROJECTS & <em>CREATIONS</em></h2>
            </div>
            <div class="projects-grid">
                <?php foreach ($projects as $index => $project): ?>
                    <article class="project-card">
                        <div class="project-art project-art-<?= $index + 1 ?>">
                            <span><?= str_pad((string)($index + 1), 2, "0", STR_PAD_LEFT) ?></span>
                            <b><?= $index === 0 ? "eV" : "CONTÍ" ?></b>
                            <small><?= htmlspecialchars($project["category"]) ?></small>
                        </div>
                        <div class="project-info">
                            <p class="eyebrow"><?= htmlspecialchars($project["category"]) ?></p>
                            <h3><?= htmlspecialchars($project["title"]) ?></h3>
                            <p><?= htmlspecialchars($project["description"]) ?></p>
                            <p class="project-stack"><?= htmlspecialchars($project["stack"]) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="education-strip">
            <div>
                <p class="eyebrow">EDUCATION</p>
                <h2>WESTMEAD INTERNATIONAL SCHOOL</h2>
                <p>Bachelor of Science in Information Technology</p>
            </div>
            <div class="education-year">2022 — 2026</div>
        </section>

        <section class="contact-section section-anchor" id="contact">
            <div class="contact-copy">
                <p class="eyebrow light">HAVE A PROJECT OR OPPORTUNITY?</p>
                <h2>LET'S START A<br><em>CONVERSATION.</em></h2>
                <p>I am open to opportunities where I can contribute, learn, and grow professionally.</p>
                <a class="outline-link light-link" href="mailto:<?= htmlspecialchars($email) ?>">CONTACT ME <span>↗</span></a>
            </div>
            <div class="contact-details">
                <div><span>EMAIL</span><a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a></div>
                <div><span>PHONE</span><a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone)) ?>"><?= htmlspecialchars($phone) ?></a></div>
                <div><span>LOCATION</span><p><?= htmlspecialchars($location) ?></p></div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <a class="wordmark" href="#home">AA<span>.</span></a>
        <p>DESIGNED & BUILT BY ALIEZANDRA ABANDO</p>
        <a href="#home">BACK TO TOP ↑</a>
        <small>© <?= date("Y") ?> ALL RIGHTS RESERVED</small>
    </footer>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>
