@extends('layout')

@section('title', 'Edit Course')

@section('content')
<div class="site-wrapper">
  <div class="page-content">
    <main id="main-content">
      <section id="home">
        <article class="hero-banner">
          <h1 id="home-heading">Edit Course</h1>
          <form method="post" enctype="multipart/form-data" style="max-width: 720px;">
            <div style="margin-bottom: 1rem;">
              <label>Title</label>
              <input type="text" name="title" value="{{ $title }}" required>
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Description</label>
              <textarea name="description">{{ $description }}</textarea>
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Alt text</label>
              <input type="text" name="alt_text" value="{{ $altText }}" maxlength="255">
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Length (weeks)</label>
              <input type="number" name="length_weeks" value="{{ $lengthWeeks }}" min="1" required>
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Level</label>
              <select name="level_id">
                <option value="">Select a level</option>
                <?php foreach ($levels as $lvl): ?>
                  <option value="{{ $lvl['LevelID'] }}" {{ $levelId == $lvl['LevelID'] ? 'selected' : '' }}">
                    {{ $lvl['LevelName'] }}
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div style="margin-bottom: 1rem;">
              <label>Thumbnail</label>
              <input type="file" name="file" accept="image/jpeg,image/png,image/webp">
              <small style="color: var(--text-muted);">Max 2 MB, JPEG/PNG/WebP only</small>
            </div>
            <?php if (!empty($errors)): ?>
              <ul class="errors">
                <?php foreach ($errors as $error): ?>
                  <li>{{ $error }}</li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <div style="display: flex; gap: 12px;">
              <button type="submit" class="btn-primary">Save changes</button>
              <a href="index.php" class="secondary-btn">Cancel</a>
            </div>
          </form>
        </article>
      </section>
    </main>
  </div>
</div>
@endsection