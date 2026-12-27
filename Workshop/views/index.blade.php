@extends('layout')

@section('title', 'Offensive Security Fundamentals')

@section('content')
<div class="site-wrapper" style="margin: 0 auto; max-width: 1440px; padding: 0 32px; width: 100%;">
  <div class="page-layout" style="display: grid; gap: 32px; grid-template-columns: 1fr 300px; padding: 48px 0;">
    <main>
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

  <?php if (isset($_SESSION['user_id'])): ?>
    <a class="btn-primary" href="add.php">Add course</a>
  <?php endif; ?>

  <!-- Search and filter form -->
  <form method="get" class="search-form">
    <div>
      <input type="text" name="q" value="{{ $q }}" placeholder="Search by title...">
      <select name="level">
        <option value="">All levels</option>
        <?php foreach ($levels as $lvl): ?>
          <option value="{{ $lvl['LevelID'] }}" {{ $level == $lvl['LevelID'] ? 'selected' : '' }}">
            {{ $lvl['LevelName'] }}
          </option>
        <?php endforeach; ?>
      </select>
      <a class="btn-primary" href="index.php">Reset</a>
    </div>

</form>
<div class="cards-grid">
  @forelse ($courses as $course)
    @include('partials.course-card', ['course' => $course])
  @empty
    <p>No resources match your search.</p>
  @endforelse
</div>

<div class="pagination">
  @if ($page > 1)
    <a href="index.php?{{ http_build_query(array_merge($baseParams, ['page' => $page - 1])) }}#resources">← Prev</a>
  @endif
  @for ($i = 1; $i <= $totalPages; $i++)
    <a href="index.php?{{ http_build_query(array_merge($baseParams, ['page' => $i])) }}#resources" @if ($i == $page) class="active" @endif>{{ $i }}</a>
  @endfor
  @if ($page < $totalPages)
    <a href="index.php?{{ http_build_query(array_merge($baseParams, ['page' => $page + 1])) }}#resources">Next →</a>
  @endif
</div>

</section>
<section id="beginner">
<h2>Beginner Courses</h2>
<div class="cards-grid">
  @forelse ($beginnerCourses as $course)
    <article class="card">
      @if (!empty($course['ThumbnailFile']))
        <img class="card-thumb" src="uploads/{{ rawurlencode($course['ThumbnailFile']) }}" alt="{{ $course['AltText'] ?? '' }}" width="380" height="160" loading="lazy">
      @else
        <img class="card-thumb" src="{{ $course['Image'] ?? '' }}" alt="{{ $course['AltText'] ?? '' }}" width="380" height="160" loading="lazy">
      @endif
      <div>
        <span class="tag tag-{{ strtolower($course['LevelName']) }}">{{ $course['LevelName'] }}</span>
        <h3>{{ $course['Title'] }}</h3>
        <p>{{ $course['Description'] }}</p>
        <a class="card-link" href="#resources">View Module →</a>
      </div>
    </article>
  @empty
    <p>No records found.</p>
  @endforelse
</div>
</section>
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
    <aside class="sidebar">
  <div class="widget">
    <h3 id="announcements-heading">Announcements</h3>
    <ul class="announcement-list">
      <li class="announcement-item"><span class="announcement-meta">10 Oct 2025</span>New beginner Web CTF challenges released.</li>
      <li class="announcement-item"><span class="announcement-meta">02 Oct 2025</span>Network scanner module updated for students.</li>
      <li class="announcement-item"><span class="announcement-meta">28 Sep 2025</span>Scheduled maintenance completed successfully.</li>
    </ul>
  </div>
  <div class="widget">
    <h3 id="path-heading">Learning Path</h3>
    <ul class="path-list">
      <li class="path-item">Fundamentals</li>
      <li class="path-item">Web Security</li>
      <li class="path-item">Network Defense</li>
      <li class="path-item">Active Directory</li>
      <li class="path-item">Exploit Development</li>
    </ul>
  </div>
  <div class="widget">
    <h3 id="quicklinks-heading">Quick Links</h3>
    <ul class="quicklink-list">
      <li><a href="#resources">Starter Documentation</a></li>
      <li><a href="#challenges">Flag Submission Rulebook</a></li>
      <li><a href="#tools">Tool Installation Script</a></li>
    </ul>
  </div>
</aside>
  </div>
</div>
@endsection
