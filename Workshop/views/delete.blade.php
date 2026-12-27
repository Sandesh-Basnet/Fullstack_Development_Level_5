@extends('layout')

@section('title', 'Delete Course')

@section('content')
<div class="site-wrapper">
  <div class="page-content">
    <main id="main-content">
      <section id="home">
        <article class="hero-banner">
          <h1 id="home-heading">Delete Course</h1>
          <p>Are you sure you want to delete <strong>{{ $title }}</strong>?</p>
          <form method="post" style="margin-top: 2rem;">
            <button type="submit" class="btn-primary">Yes, delete</button>
            <a href="index.php" class="secondary-btn">Cancel</a>
          </form>
        </article>
      </section>
    </main>
  </div>
</div>
@endsection