<?php 
require_once 'functions.php';
$featuredCourses = [
  ["title" => "Networking Basics",
  "description" => "Master TCP/IP subnetting, ports, and protocols.",
  "image" => "assets/images/card-networking.png",
  "alt" => "Network patch panel and connected ethernet cables",
  "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
  ],
  ["title" => "Linux Essentials",
  "description" => "Core terminal commands, permissions, and shell scripting.",
  "image" => "assets/images/card-linux.png",
  "alt" => "Linux terminal window running system monitoring commands on laptop",
  "category" => ["Level" => "Beginner", "Length" => "3 weeks"]
  ],
  ["title" => "Web Security",
  "description" => "OWASP Top 10 vulnerabilities and manual testing.",
  "image" => "assets/images/card-web-security.png",
  "alt" => "Web developer inspecting application source code on monitor",
  "category" => ["Level" => "Intermediate","Length" => "5 weeks"]
  ],
  ["title" => "Cryptography",
  "description" => "Ciphers, hashing standards, and public-key algorithms.",
  "image" => "assets/images/card-cryptography.png",
  "alt" => "Hexadecimal code and cryptographic hashing matrix on dark monitor",
  "category" => ["Level" => "Intermediate","Length" => "4 weeks"]
  ],
  ["title" => "Reverse Engineering",
  "description" => "Decompilation, assembly basics, and binary disassembly.",
  "image" => "assets/images/card-reverse-engineering.png",
  "alt" => "Disassembled assembly code and binary interface in debugger",
  "category" => ["Level" => "Advanced","Length" => "6 weeks"]
  ],
  ["title" => "Privilege Escalation",
  "description" => "Kernel exploits, sudo misconfigurations, and SUID vectors.",
  "image" => "assets/images/card-privilege-escalation.png",
  "alt" => "Heavy metal padlock on glowing backlit computer keyboard",
  "category" => ["Level" => "Advanced","Length" => "5 weeks"]
  ]
];
$beginnerCourses = getCoursesByLevel($featuredCourses,"Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gyan Bahadur - Beginner-friendly offensive security platform offering CTF challenges and curated resources.">
  <title>Gyan Bahadur - Offensive Security Learning</title>
  <link rel="icon" href="assets/images/favicon.png">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Header -->
  <header>
    <div class="site-wrapper header-inner">
      <div class="brand">
        <img src="assets/images/logo-horizontal-light-trimmed.png" alt="Kastra Offensive Defense logo" width="352" height="109">
        <span class="brand-tagline">Gyan Bahadur Learning Platform</span>
      </div>
      <nav>
        <ul>
          <li><a class="active" href="#home">Home</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#challenges">Challenges</a></li>
          <li><a href="#tools">Tools</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
          <li><a href="#multimedia">Multimedia</a></li>
        </ul>
      </nav>
    </div>
  </header>
  <!-- Page layout -->
  <div class="site-wrapper page-layout">
    <main id="main-content">
      <!-- Home -->
      <section id="home">
        <article class="hero-banner">
          <h1 id="home-heading">Offensive Security Fundamentals</h1>
          <p>Learn ethical exploitation techniques through structured beginner guides and modular CTF challenges.</p>
          <img class="hero-img" src="assets/images/hero-lab.png" alt="Person typing offensive security code on a laptop in a dim dark room" width="800" height="300">
          <a class="btn-primary" href="#challenges">Explore Challenges</a>
          <p class="safety-note">Practice only on systems you have permission to test.</p>
        </article>
      </section>
      <!-- Resources -->
      <section id="resources">
        <h2 id="resources-heading">Curated Resources</h2>
        <div class="cards-grid">  
          <?php foreach ($featuredCourses as $course): ?> 
            <article class="card">
              <img class="card-thumb" src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" width="380" height="160" loading="lazy">
            <div>
              <span class="tag tag-<?= strtolower($course["category"]["Level"]) ?>"><?= $course["category"]["Level"] ?></span>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
            </div>
            <a class="card-link" href="#resources">View Module →</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class ="cards-grid">
          <?php foreach ($beginnerCourses as $course): ?> 
            <article class="card">
              <img class="card-thumb" src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" width="380" height="160" loading="lazy">
            <div>
              <span class="tag tag-<?= strtolower($course["category"]["Level"]) ?>"><?= $course["category"]["Level"] ?></span>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
            </div>
            <a class="card-link" href="#resources">View Module →</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
      <section id ="glance" class="glance-section">
        <h2> Course at a Glance </h2>
        <ul class="challenge-list">
          <?php foreach($courseSummaries as $summary): ?>
            <li class="challenge-item"><?=$summary?></li>
          <?php endforeach; ?>
        </ul>
        <p class="challenge-points">Total study time: <?= $totalWeeks ?> weeks</p>
      </section>
      <!-- Challenges -->
      <section id="challenges">
        <h2 id="challenges-heading">CTF Categories</h2>
        <div class="challenges-grid">
          <article class="challenge-box span-two">
            <span class="tag tag-beginner">Web Category</span>
            <h3>Web Application Security</h3>
            <p>Exploit injection points, authentication bypasses, and session flaws.</p>
            <ul class="challenge-list">
              <li class="challenge-item"><span>SQLi Cookie Portal</span><span class="challenge-points">50 pts</span></li>
              <li class="challenge-item"><span>Reflected Script Token</span><span class="challenge-points">100 pts</span></li>
              <li class="challenge-item"><span>JWT Secret Tampering</span><span class="challenge-points">150 pts</span></li>
            </ul>
          </article>
          <article class="challenge-box">
            <span class="tag tag-intermediate">Crypto</span>
            <h3>Cryptography</h3>
            <ul class="challenge-list">
              <li class="challenge-item"><span>Caesar Shift Matrix</span><span class="challenge-points">25 pts</span></li>
              <li class="challenge-item"><span>Weak RSA Exponent</span><span class="challenge-points">100 pts</span></li>
            </ul>
          </article>
          <article class="challenge-box">
            <span class="tag tag-intermediate">Forensics</span>
            <h3>Digital Forensics</h3>
            <ul class="challenge-list">
              <li class="challenge-item"><span>PCAP Stream Analysis</span><span class="challenge-points">75 pts</span></li>
              <li class="challenge-item"><span>Memory Dump Carving</span><span class="challenge-points">120 pts</span></li>
            </ul>
          </article>
          <article class="challenge-box">
            <span class="tag tag-advanced">Pwn</span>
            <h3>Binary Exploitation</h3>
            <ul class="challenge-list">
              <li class="challenge-item"><span>Stack Buffer Overflow</span><span class="challenge-points">200 pts</span></li>
              <li class="challenge-item"><span>Format String Bug</span><span class="challenge-points">250 pts</span></li>
            </ul>
          </article>
          <article class="challenge-box">
            <span class="tag tag-advanced">Reversing</span>
            <h3>Reverse Engineering</h3>
            <ul class="challenge-list">
              <li class="challenge-item"><span>Bytecode Keygen Crack</span><span class="challenge-points">150 pts</span></li>
              <li class="challenge-item"><span>ELF License Check</span><span class="challenge-points">180 pts</span></li>
            </ul>
          </article>
          <article class="challenge-box">
            <span class="tag tag-beginner">OSINT</span>
            <h3>Open Intelligence</h3>
            <ul class="challenge-list">
              <li class="challenge-item"><span>Geolocate Satellite Image</span><span class="challenge-points">50 pts</span></li>
              <li class="challenge-item"><span>WHOIS Archive Trail</span><span class="challenge-points">80 pts</span></li>
            </ul>
          </article>
        </div>
      </section>
      <!-- Tools -->
      <section id="tools">
        <h2 id="tools-heading">Essential Tools</h2>
        <div class="tools-grid">
          <a class="tool-link-card" href="#tools"><h3 class="tool-name">Nmap</h3><p class="tool-purpose">Network port scanner</p></a>
          <a class="tool-link-card" href="#tools"><h3 class="tool-name">Burp Suite</h3><p class="tool-purpose">Web vulnerability interceptor</p></a>
          <a class="tool-link-card" href="#tools"><h3 class="tool-name">Metasploit</h3><p class="tool-purpose">Penetration testing framework</p></a>
          <a class="tool-link-card" href="#tools"><h3 class="tool-name">Gobuster</h3><p class="tool-purpose">URI directory brute-forcer</p></a>
          <a class="tool-link-card" href="#tools"><h3 class="tool-name">SQLmap</h3><p class="tool-purpose">Automated SQL injection</p></a>
          <a class="tool-link-card" href="#tools"><h3 class="tool-name">Wireshark</h3><p class="tool-purpose">Packet capture analyzer</p></a>
          <a class="tool-link-card" href="#tools"><h3 class="tool-name">Hashcat</h3><p class="tool-purpose">Password hash cracker</p></a>
          <a class="tool-link-card" href="#tools"><h3 class="tool-name">Ghidra</h3><p class="tool-purpose">Software reverse engineering</p></a>
        </div>
      </section>
      <!-- Tutorials -->
      <section id="tutorials">
        <h2 id="tutorials-heading">Methodology Steps</h2>
        <ol class="tutorial-steps">
          <li class="tutorial-step"><strong>Reconnaissance</strong><span>Gather public targets and identify perimeter assets.</span></li>
          <li class="tutorial-step"><strong>Enumeration</strong><span>Probe active services for unpatched security vulnerabilities.</span></li>
          <li class="tutorial-step"><strong>Initial Foothold</strong><span>Execute valid payloads to gain target access.</span></li>
          <li class="tutorial-step"><strong>Privilege Escalation</strong><span>Elevate standard permissions to system administrator.</span></li>
          <li class="tutorial-step"><strong>Audit Reporting</strong><span>Document findings, proof-of-concept steps, and remediation advice.</span></li>
        </ol>
      </section>
      <!-- Multimedia -->
      <section id="multimedia">
        <h2 id="multimedia-heading">Multimedia Briefings</h2>
        <div class="media-container">
          <div class="media-block">
            <h3>Protocol Walkthrough</h3>
            <video controls preload="none" poster="assets/images/video-poster.png">
              <source src="assets/video/walkthrough.mp4" type="video/mp4">
              Your browser does not support HTML5 video.
            </video>
            <h3>Audio Briefing</h3>
            <audio controls preload="none">
              <source src="assets/audio/security-podcast.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
          </div>
          <div class="media-block">
            <figure>
              <img class="figure-img" src="assets/images/figure-datacenter.png" alt="Datacenter server rack with glowing LED activity lights and organized network ethernet patch cables" width="400" height="225" loading="lazy">
              <figcaption>Fig 1. Isolated network segmentation audit schematic.</figcaption>
            </figure>
          </div>
        </div>
      </section>
    </main>
    <!-- Sidebar -->
    <aside>
      <section class="widget">
        <h3 id="announcements-heading">Announcements</h3>
        <ul class="announcement-list">
          <li class="announcement-item"><span class="announcement-meta">10 Oct 2025</span>New beginner Web CTF challenges released.</li>
          <li class="announcement-item"><span class="announcement-meta">02 Oct 2025</span>Network scanner module updated for students.</li>
          <li class="announcement-item"><span class="announcement-meta">28 Sep 2025</span>Scheduled maintenance completed successfully.</li>
        </ul>
      </section>
      <section class="widget">
        <h3 id="path-heading">Learning Path</h3>
        <ul class="path-list">
          <li class="path-item">Fundamentals</li>
          <li class="path-item">Web Security</li>
          <li class="path-item">Network Defense</li>
          <li class="path-item">Active Directory</li>
          <li class="path-item">Exploit Development</li>
        </ul>
      </section>
      <section class="widget">
        <h3 id="quicklinks-heading">Quick Links</h3>
        <ul class="quicklink-list">
          <li><a href="#resources">Starter Documentation</a></li>
          <li><a href="#challenges">Flag Submission Rulebook</a></li>
          <li><a href="#tools">Tool Installation Script</a></li>
        </ul>
      </section>
    </aside>
  </div>
  <!-- Footer -->
  <footer>
    <div class="site-wrapper footer-inner">
      <div class="footer-brand">
        <img src="assets/images/logo-shield.png" alt="Gyan Bahadur shield icon" width="48" height="48" loading="lazy">
        <p>Offensive security learning platform for students.</p>
      </div>
      <div class="footer-col">
        <h4>Sections</h4>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#challenges">Challenges</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Modules</h4>
        <ul>
          <li><a href="#tools">Tools</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
          <li><a href="#multimedia">Multimedia</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Legal</h4>
        <ul>
          <li><a href="#">Ethics Policy</a></li>
          <li><a href="#">Academic Use</a></li>
          <li><a href="#">Terms of Service</a></li>
        </ul>
      </div>
    </div>
    <div class="site-wrapper copyright-row">
      © 2025 Gyan Bahadur.
    </div>
  </footer>
</body>
</html>
