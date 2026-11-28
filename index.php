<?php
// Portfolio data from Fazil V.A's resume
$name = "Fazil V A";
$title = "Accounts, Finance & Cloud/DevOps Professional";

$contact = [
    "address"  => "Vevukadu House, Eloor North",
    "city"     => "Udyogamandal P.O, PIN: 683501",
    "phone"    => "+91 8594097376",
    "email"    => "fazil.pachu.965@gmail.com",
    "linkedin" => "https://www.linkedin.com/in/fazil-v-a-03a860422/"
];

$profile = "Accounts professional with 6 months of auditing experience and 8 months of banking experience. Currently studying Cloud & DevOps at IPSR Solutions Ltd. Seeking opportunities to apply financial expertise while building a career in Cloud and DevOps.";

$experience = [
    [
        "company"  => "IPSR Solutions Ltd",
        "location" => "",
        "title"    => "Cloud & DevOps Student",
        "period"   => "Present",
        "duties"   => [
            "Currently studying Cloud Computing and DevOps concepts.",
            "Building practical knowledge of modern infrastructure, automation, and software delivery practices."
        ]
    ],
    [
        "company"  => "Topmost Enterprises Pvt Ltd",
        "location" => "",
        "title"    => "Accountant",
        "period"   => "Oct 2019 – Oct 2026",
        "duties"   => [
            "Maintain complete books of accounts including journal entries, ledgers, and day-to-day financial transactions.",
            "Prepare monthly financial statements, bank reconciliation statements, and management reports.",
            "Manage accounts payable and receivable, ensuring timely invoicing, collections, and vendor payments.",
            "Coordinate with external auditors and support statutory compliance (GST/TDS documentation)."
        ]
    ],
    [
        "company"  => "Eloor Co-Operative Bank",
        "location" => "Eloor",
        "title"    => "Accounts Trainee",
        "period"   => "1 year 2 months",
        "duties"   => [
            "Recorded interest owed to savings account customers and interest owed to the bank on loans and other investments.",
            "Maintained and organized loan information and supporting documentation.",
            "Prepared monthly balance sheets for checking account customers.",
            "Recorded and safeguarded stocks, bonds, and other investment documents.",
            "Maintained accurate, up-to-date records for individual customer accounts."
        ]
    ],
    [
        "company"  => "Madrassa Noorul Irfan Arabic College",
        "location" => "Kunnathery",
        "title"    => "Accountant",
        "period"   => "1 year 2 months",
        "duties"   => [
            "Managed day-to-day bookkeeping and maintained accurate financial ledgers for the institution.",
            "Prepared periodic financial summaries and assisted in budget tracking.",
            "Handled fee collection records and reconciled institutional accounts."
        ]
    ],
    [
        "company"  => "Alex Philip Association",
        "location" => "Kalamassery",
        "title"    => "Audit Trainee",
        "period"   => "6 Months",
        "duties"   => [
            "Assisted audit teams in testing financial systems to ensure high-quality reporting standards.",
            "Carried out fieldwork and documented findings in accordance with quality standards.",
            "Examined balance sheets, profit and loss accounts, and supporting schedules in detail.",
            "Identified risks and control gaps within client reporting systems and drafted findings for management.",
            "Built and maintained strong client relationships throughout the audit engagement."
        ]
    ]
];

$education = [
    [
        "institution" => "IPSR Solutions Ltd",
        "degree"      => "Cloud & DevOps Studies",
        "year"        => "Present"
    ],
    [
        "institution" => "Queen Mothers College, Aluva — MG University",
        "degree"      => "Bachelor of Commerce (Co-Operations)",
        "year"        => "2016"
    ],
    [
        "institution" => "Elamakkara Govt. Higher Secondary School",
        "degree"      => "Higher Secondary (XII)",
        "year"        => "2012"
    ],
    [
        "institution" => "Edapally Govt. Higher Secondary School",
        "degree"      => "Secondary (X)",
        "year"        => "2010"
    ]
];

$skills = [
    "Leadership & Team Management",
    "Excellent Communication Skills",
    "MS Office (Word, Excel, PowerPoint)",
    "Tally ERP — PDCFA Certified",
    "Adaptable to New Technologies",
    "Confident & Detail-Oriented"
];

$achievements = [
    "Coordinator of college level arts festivals and sessions"
];

$languages = ["English", "Malayalam", "Hindi"];

$interests = ["Social Networking & Reading", "Cricket & Football", "Travelling"];

$personal = [
    "Father's Name"  => "Alikunju V. M",
    "Date of Birth"  => "10 October 1994",
    "Gender"         => "Male",
    "Marital Status" => "Single",
    "Nationality"    => "Indian"
];

// Key values to cycle through in the hero animation
$keyValues = [
    "Accountant — 9+ Years",
    "Topmost Enterprises — 2019 to 2026",
    "Cloud & DevOps — IPSR Solutions",
    "Bookkeeping & Reconciliation",
    "Accounts Payable/Receivable",
    "Tally ERP Certified",
    "Eloor, Kerala"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($name); ?> — <?php echo htmlspecialchars($title); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue:        #3b82f6;
            --blue-light:  #93c5fd;
            --blue-dim:    rgba(59,130,246,0.18);
            --text:        #e8edf5;
            --text-muted:  #94a3b8;
            --text-dark:   #1e293b;
            --glass-bg:    rgba(255,255,255,0.07);
            --glass-border:rgba(255,255,255,0.14);
            --card-bg:     rgba(255,255,255,0.09);
            --card-border: rgba(255,255,255,0.16);
        }

        /* ─── FULL-PAGE GREY-BLUE GLASS BACKGROUND ─── */
        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            background:
                /* floating orbs for depth */
                radial-gradient(ellipse 60% 50% at 20% 20%, rgba(96,165,250,0.22) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 70%, rgba(59,130,246,0.18) 0%, transparent 55%),
                radial-gradient(ellipse 70% 60% at 50% 50%, rgba(148,163,184,0.10) 0%, transparent 70%),
                /* base grey-blue */
                linear-gradient(145deg, #1e2d45 0%, #243352 30%, #1a2a42 60%, #1e3354 100%);
            background-attachment: fixed;
            color: var(--text);
            line-height: 1.75;
        }

        /* ─── HERO ─────────────────────────────────────────────── */
        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        /* Glassy frosted panel behind hero content */
        .hero::after {
            content: '';
            position: absolute;
            inset: 15% 10%;
            border-radius: 28px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.10);
            backdrop-filter: blur(2px);
            pointer-events: none;
            z-index: 0;
        }

        .hero > * { position: relative; z-index: 1; }

        .hero-label {
            font-family: 'Outfit', sans-serif;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--blue-light);
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeUp 0.7s ease 0.3s forwards;
        }

        #hero-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(72px, 14vw, 140px);
            font-weight: 400;
            color: #ffffff;
            line-height: 1.0;
            letter-spacing: 12px;
            text-transform: uppercase;
            text-shadow:
                0 0 40px rgba(59,130,246,0.5),
                0 0 80px rgba(59,130,246,0.2);
            display: flex;
            justify-content: center;
            gap: 4px;
            opacity: 0;
            animation: nameReveal 0.3s ease 0.5s forwards;
        }

        @keyframes nameReveal {
            to { opacity: 1; }
        }

        /* Each letter span during scramble */
        .name-letter {
            display: inline-block;
            transition: color 0.05s;
        }
        .name-letter.scrambling {
            color: var(--blue-light);
            text-shadow: 0 0 12px rgba(147,197,253,0.9);
        }
        .name-letter.locked {
            color: #ffffff;
            text-shadow:
                0 0 30px rgba(59,130,246,0.6),
                0 0 60px rgba(59,130,246,0.2);
        }

        .hero-divider {
            width: 48px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--blue-light), transparent);
            margin: 24px auto;
            opacity: 0;
            animation: fadeUp 0.5s ease 1.2s forwards;
        }

        #hero-keyvalue {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(14px, 2vw, 18px);
            font-weight: 400;
            color: var(--blue-light);
            min-height: 1.6em;
            letter-spacing: 0.5px;
            opacity: 0;
            animation: fadeUp 0.5s ease 1.4s forwards;
        }

        .resume-link {
            display: inline-block;
            margin-top: 24px;
            padding: 10px 20px;
            border: 1px solid var(--blue-light);
            border-radius: 30px;
            color: #ffffff;
            font-size: 13px;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }
        .resume-link:hover,
        .resume-link:focus-visible { background: var(--blue-dim); }

        .typing-cursor {
            display: inline-block;
            width: 2px;
            height: 0.85em;
            vertical-align: middle;
            background: var(--blue-light);
            margin-left: 2px;
            border-radius: 1px;
            animation: blink 0.75s step-end infinite;
        }

        @keyframes blink { from,to{opacity:1} 50%{opacity:0} }

        .scroll-hint {
            position: absolute;
            bottom: 30px;
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--text-muted);
            opacity: 0;
            transition: opacity 0.6s;
        }
        .scroll-hint.visible { opacity: 0.7; }
        .scroll-hint::before {
            content: '';
            display: block;
            width: 1px;
            height: 36px;
            background: linear-gradient(to bottom, transparent, var(--text-muted));
            margin: 0 auto 8px;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── MAIN CONTENT ─────────────────────────────────────── */
        .container {
            max-width: 860px;
            margin: 0 auto;
            padding: 60px 28px 100px;
        }

        section { margin-bottom: 60px; }

        h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--blue-light);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        h2::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, rgba(147,197,253,0.3), transparent);
        }

        h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 22px;
            font-weight: 400;
            letter-spacing: 2px;
            margin-bottom: 4px;
            color: #fff;
        }

        .date {
            font-family: 'Outfit', sans-serif;
            font-size: 11px;
            font-weight: 400;
            color: var(--text-muted);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        /* Glassy card */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 24px 28px;
            margin-bottom: 16px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.18), inset 0 1px 0 rgba(255,255,255,0.08);
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        .card.visible { opacity: 1; transform: translateY(0); }

        ul.duty-list {
            padding-left: 18px;
            margin-top: 10px;
        }
        ul.duty-list li {
            font-size: 14px;
            font-weight: 300;
            color: #cbd5e1;
            margin-bottom: 6px;
        }

        /* Skills grid */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 12px;
        }
        .skill-pill {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
            backdrop-filter: blur(12px);
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        .skill-pill.visible { opacity: 1; transform: scale(1); }

        /* Contact strip */
        .contact-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-bottom: 52px;
        }
        .contact-item {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            padding: 8px 20px;
            font-size: 12px;
            font-weight: 400;
            color: var(--text-muted);
            letter-spacing: 0.3px;
            backdrop-filter: blur(12px);
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        .contact-item.visible { opacity: 1; transform: translateY(0); }
        .contact-item a { color: inherit; text-decoration: none; }
        .contact-item a:hover { color: var(--blue-light); }

        /* Personal table */
        .personal-table { width: 100%; border-collapse: collapse; }
        .personal-table td {
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 300;
            color: #cbd5e1;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .personal-table td:first-child {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            width: 40%;
            color: var(--blue-light);
        }

        /* Tags */
        .tag-list { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 4px; }
        .tag {
            background: var(--blue-dim);
            border: 1px solid rgba(59,130,246,0.3);
            border-radius: 6px;
            padding: 5px 16px;
            font-size: 13px;
            font-weight: 400;
            color: var(--blue-light);
            letter-spacing: 0.3px;
        }

        .profile-text {
            font-size: 15px;
            line-height: 1.95;
            font-weight: 300;
            color: #cbd5e1;
        }

        @media (max-width: 600px) {
            .hero-label { font-size: 12px; letter-spacing: 3px; }
            #hero-name { letter-spacing: -0.5px; }
            .resume-link { font-size: 15px; }
            .container { padding: 44px 18px 72px; }
            section { margin-bottom: 44px; }
            h2 { font-size: 13px; letter-spacing: 2.5px; margin-bottom: 18px; }
            h3 { font-size: 24px; letter-spacing: 1.5px; }
            .date { font-size: 13px; letter-spacing: 0.8px; }
            .card { padding: 20px 18px; }
            ul.duty-list li { font-size: 16px; line-height: 1.65; }
            .contact-item { font-size: 14px; padding: 8px 14px; }
            .personal-table td { font-size: 15px; padding: 10px 8px; }
            .personal-table td:first-child {
                width: 45%;
                font-size: 12px;
                letter-spacing: 1px;
            }
            .tag, .skill-pill { font-size: 14px; }
            .profile-text { font-size: 16px; line-height: 1.8; }
        }
    </style>
</head>
<body>

<!-- ── HERO ─────────────────────────────────────────────────────── -->
<header class="hero">
    <p class="hero-label">Accounts &amp; Finance — Portfolio</p>
    <h1 id="hero-name">
        <?php
        $letters = str_split($name);
        foreach ($letters as $i => $ch) {
            if ($ch === ' ') {
                echo '<span class="name-letter" data-char=" " style="width:0.4em">&nbsp;</span>';
            } else {
                echo '<span class="name-letter" data-char="' . htmlspecialchars($ch) . '">'. htmlspecialchars($ch) .'</span>';
            }
        }
        ?>
    </h1>
    <div class="hero-divider"></div>
    <p id="hero-keyvalue">&nbsp;</p>
    <a class="resume-link" href="Fazil_VA_Resume.pdf" target="_blank" rel="noopener">Download Resume (PDF)</a>
    <span class="scroll-hint" id="scroll-hint">scroll</span>
</header>

<!-- ── MAIN CONTENT ──────────────────────────────────────────────── -->
<div class="container">

    <!-- Contact -->
    <div class="contact-strip">
        <?php foreach ($contact as $key => $val): ?>
        <?php if ($key === 'linkedin'): ?>
        <div class="contact-item">
            <a href="<?php echo htmlspecialchars($val); ?>" target="_blank" rel="noopener">LinkedIn</a>
        </div>
        <?php else: ?>
        <div class="contact-item"><?php echo htmlspecialchars($val); ?></div>
        <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <!-- Profile -->
    <section>
        <h2>Profile</h2>
        <div class="card">
            <p class="profile-text"><?php echo htmlspecialchars($profile); ?></p>
        </div>
    </section>

    <!-- Experience -->
    <section>
        <h2>Professional Experience</h2>
        <?php foreach ($experience as $job): ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($job['company']); ?><?php if ($job['location'] !== ''): ?>, <?php echo htmlspecialchars($job['location']); ?><?php endif; ?> &mdash; <?php echo htmlspecialchars($job['title']); ?></h3>
            <p class="date"><?php echo htmlspecialchars($job['period']); ?></p>
            <ul class="duty-list">
                <?php foreach ($job['duties'] as $d): ?>
                <li><?php echo htmlspecialchars($d); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endforeach; ?>
    </section>

    <!-- Education -->
    <section>
        <h2>Education</h2>
        <?php foreach ($education as $edu): ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($edu['institution']); ?></h3>
            <p class="date"><?php echo htmlspecialchars($edu['year']); ?></p>
            <p style="font-size:14px;"><?php echo htmlspecialchars($edu['degree']); ?></p>
        </div>
        <?php endforeach; ?>
    </section>

    <!-- Skills -->
    <section>
        <h2>Skill Set</h2>
        <div class="skills-grid">
            <?php foreach ($skills as $s): ?>
            <div class="skill-pill"><?php echo htmlspecialchars($s); ?></div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Achievements -->
    <section>
        <h2>Achievements</h2>
        <?php foreach ($achievements as $a): ?>
        <div class="card"><p style="font-size:14px;"><?php echo htmlspecialchars($a); ?></p></div>
        <?php endforeach; ?>
    </section>

    <!-- Languages -->
    <section>
        <h2>Languages</h2>
        <div class="card">
            <div class="tag-list">
                <?php foreach ($languages as $l): ?>
                <span class="tag"><?php echo htmlspecialchars($l); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Interests -->
    <section>
        <h2>Interests &amp; Hobbies</h2>
        <div class="card">
            <div class="tag-list">
                <?php foreach ($interests as $i): ?>
                <span class="tag"><?php echo htmlspecialchars($i); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Personal Details -->
    <section>
        <h2>Personal Details</h2>
        <div class="card">
            <table class="personal-table">
                <?php foreach ($personal as $k => $v): ?>
                <tr><td><?php echo htmlspecialchars($k); ?></td><td><?php echo htmlspecialchars($v); ?></td></tr>
                <?php endforeach; ?>
            </table>
        </div>
    </section>

</div>

<script>
    /* ══════════════════════════════════════════════════════════════
       LOKI SCRAMBLE — each letter cycles through random characters
       then snaps to the real character, one by one left→right.
       After settling, runs again on a loop continuously.
    ══════════════════════════════════════════════════════════════ */

    const KEY_VALUES  = <?php echo json_encode($keyValues); ?>;
    const FULL_NAME   = <?php echo json_encode($name); ?>;

    const keyEl       = document.getElementById('hero-keyvalue');
    const scrollHint  = document.getElementById('scroll-hint');
    const letterSpans = document.querySelectorAll('#hero-name .name-letter');

    /* Characters to scramble through — runic-ish mix */
    const GLYPHS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%&';

    const SCRAMBLE_FRAMES   = 14;   // how many random chars before locking
    const FRAME_MS          = 45;   // ms per scramble frame
    const LETTER_DELAY_MS   = 80;   // stagger between letters starting
    const PAUSE_AFTER_LOCK  = 2800; // ms to show name before re-scrambling
    const LOOP_PAUSE        = 600;  // ms between scramble loops

    function sleep(ms) { return new Promise(r => setTimeout(r, ms)); }
    function rndGlyph()  { return GLYPHS[Math.floor(Math.random() * GLYPHS.length)]; }

    /* Scramble one letter span then lock it */
    function scrambleLetter(span) {
        const real = span.dataset.char;
        if (real === ' ') return Promise.resolve();

        return new Promise(resolve => {
            let frame = 0;
            span.classList.add('scrambling');
            span.classList.remove('locked');

            const tick = setInterval(() => {
                frame++;
                if (frame < SCRAMBLE_FRAMES) {
                    span.textContent = rndGlyph();
                } else {
                    clearInterval(tick);
                    span.textContent = real;
                    span.classList.remove('scrambling');
                    span.classList.add('locked');
                    resolve();
                }
            }, FRAME_MS);
        });
    }

    /* Run scramble across all letters with stagger, return Promise when all locked */
    async function scrambleName() {
        /* First blank all letters */
        letterSpans.forEach(s => {
            if (s.dataset.char !== ' ') { s.textContent = '_'; s.classList.remove('locked','scrambling'); }
        });

        const promises = [];
        for (let i = 0; i < letterSpans.length; i++) {
            const span = letterSpans[i];
            if (span.dataset.char === ' ') continue;
            /* staggered start */
            const p = sleep(i * LETTER_DELAY_MS).then(() => scrambleLetter(span));
            promises.push(p);
        }
        /* Wait for last letter + its stagger */
        await sleep(letterSpans.length * LETTER_DELAY_MS + SCRAMBLE_FRAMES * FRAME_MS + 100);
    }

    /* Continuous name scramble loop */
    async function nameLoop() {
        await sleep(600); /* let CSS fadeUp finish */
        while (true) {
            await scrambleName();
            await sleep(PAUSE_AFTER_LOCK);
        }
    }

    /* ── KEY-VALUE TYPING LOOP ────────────────────── */
    let kvIndex = 0;
    const TYPE_SPEED  = 70;
    const ERASE_SPEED = 32;
    const PAUSE_FULL  = 1600;
    const PAUSE_EMPTY = 350;

    async function typeInto(el, text) {
        el.innerHTML = '';
        const cursor = document.createElement('span');
        cursor.className = 'typing-cursor';
        el.appendChild(cursor);
        for (const ch of text) {
            cursor.insertAdjacentText('beforebegin', ch);
            await sleep(TYPE_SPEED);
        }
    }

    async function eraseFrom(el) {
        while (true) {
            const nodes = [...el.childNodes].filter(n => n.nodeType === Node.TEXT_NODE);
            if (!nodes.length) break;
            const last = nodes[nodes.length - 1];
            if (!last.textContent.length) { last.remove(); continue; }
            last.textContent = last.textContent.slice(0, -1);
            await sleep(ERASE_SPEED);
        }
    }

    async function kvLoop() {
        await sleep(2200);
        while (true) {
            await typeInto(keyEl, KEY_VALUES[kvIndex]);
            await sleep(PAUSE_FULL);
            await eraseFrom(keyEl);
            await sleep(PAUSE_EMPTY);
            kvIndex = (kvIndex + 1) % KEY_VALUES.length;
        }
    }

    /* ── SCROLL-TRIGGERED FADE-IN ─────────────────── */
    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.card, .skill-pill, .contact-item').forEach(el => observer.observe(el));

    /* ── SCROLL HINT ──────────────────────────────── */
    setTimeout(() => scrollHint.classList.add('visible'), 3200);
    window.addEventListener('scroll', () => {
        if (window.scrollY > 60) scrollHint.classList.remove('visible');
    }, { passive: true });

    /* ── KICK OFF ─────────────────────────────────── */
    document.addEventListener('DOMContentLoaded', () => {
        nameLoop();
        kvLoop();
    });
</script>
</body>
</html>
