<header>
  <div class="site-wrapper header-inner">
    <div class="brand">
      <img src="assets/images/logo-horizontal-light-trimmed.png" alt="Kastra Offensive Defense logo" width="352" height="109">
      <span class="brand-tagline">Gyan Bahadur Learning Platform</span>
    </div>
    <nav>
      <ul>
        <li><a href="index.php#home">Home</a></li>
        <li><a href="index.php#resources">Resources</a></li>
        <li><a href="index.php#challenges">Challenges</a></li>
        <li><a href="index.php#tools">Tools</a></li>
        <li><a href="index.php#tutorials">Tutorials</a></li>
        <li><a href="index.php#multimedia">Multimedia</a></li>
        @if ($username)
          <li><a href="add.php">Add course</a></li>
          <li><a>{{ $username }}</a></li>
          <li><a href="logout.php">Logout</a></li>
@else
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
@endif
      </ul>
    </nav>
  </div>
</header>