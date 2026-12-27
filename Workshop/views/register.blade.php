@extends('layout')

@section('title', 'Register')

@section('content')
<div class="site-wrapper">
  <div class="page-content">
    <main id="main-content">
      <h1>Register</h1>

<?php if ($error): ?>
    <p>{{ $error }}</p>
<?php endif; ?>

<form method="post" class="crud-panel">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit" class="btn-primary">Register</button>
    <br>
    <span>Already have an account? </span>
    <a href="login.php" class="secondary-btn">Login</a>
</form>
    </main>
  </div>
</div>
@endsection