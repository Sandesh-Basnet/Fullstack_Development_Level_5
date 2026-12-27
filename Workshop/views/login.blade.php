@extends('layout')

@section('title', 'Login')

@section('content')
<div class="site-wrapper">
  <div class="page-content">
    <main id="main-content">
      <h1>Login</h1>

<?php if ($error): ?>
    <p>{{ $error }}</p>
<?php endif; ?>

<form method="post" class="crud-panel">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit" class="btn-primary">Login</button>
  </main>
</form>
    </div>
  </div>
<br>
<div style="display: flex; justify-content: center; gap: 8px;">
  <span>Don't have an account?</span>
  <a href="register.php" class="secondary-btn">Register</a>
</div>
@endsection