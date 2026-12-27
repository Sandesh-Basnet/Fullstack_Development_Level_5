<article class="card">
  <?php if (!empty($course['ThumbnailFile'])): ?>
    <img class="card-thumb" src="uploads/{{ $course['ThumbnailFile'] }}" alt="{{ $course['AltText'] ?? '' }}" width="380" height="160" loading="lazy">
  <?php else: ?>
    <img class="card-thumb" src="{{ $course['Image'] ?? '' }}" alt="{{ $course['AltText'] ?? '' }}" width="380" height="160" loading="lazy">
  <?php endif; ?>
  <div>
    <span class="tag tag-{{ strtolower($course['LevelName']) }}">{{ $course['LevelName'] }}</span>
    <h3>{{ $course['Title'] }}</h3>
    <p>{{ $course['Description'] }}</p>
  </div>
  <a class="card-link" href="#resources">View Module →</a>
  <div>
    <a class="btn-primary" href="edit.php?id={{ $course['CourseID'] }}">Edit</a>
    <a class="btn-primary" href="delete.php?id={{ $course['CourseID'] }}">Delete</a>
  </div>
</article>
