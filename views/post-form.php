<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create or edit post | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/tirtho.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/post-form.js" defer></script>
</head>
<body data-page="post-form">
<div class="app-shell">
  <header class="topbar">
    <a class="brand" href="index.php?page=feed">Neighbour<span>Nest</span></a>
    <span class="community">Greenview Community</span>
    <form class="header-search" action="index.php" method="get">
      <input type="hidden" name="page" value="feed">
      <input class="top-search" name="q" type="search" aria-label="Search community posts" placeholder="Search community posts">
      <button class="btn small secondary" type="submit">Search</button>
    </form>
    <span class="user"><?= htmlspecialchars($user["name"]) ?></span>
  </header>
  <div class="layout">
    <aside class="sidebar">
      <nav aria-label="Main navigation">
        <a class="nav-link active" href="index.php?page=feed" aria-current="page">Feed</a>
        <a class="nav-link" href="index.php?page=help">Help &amp; sharing</a>
        <a class="nav-link" href="index.php?page=events">Events</a>
        <a class="nav-link" href="index.php?page=issues">Community Pulse</a>
        <a class="nav-link" href="index.php?page=services">Local services</a>
        <a class="nav-link" href="index.php?page=profile">Profile</a>
      </nav>
      <div class="sidebar-bottom">
        <span>Greenview, Dhaka</span>
        <button type="button" class="btn secondary small" id="logout">Log out</button>
        <?php if ($admin): ?><a href="index.php?page=admin">Admin dashboard</a><?php endif; ?>
      </div>
    </aside>
    <main class="main">
      <header class="page-title">
        <h1>Share with your neighbours</h1>
        <p class="muted">Help, borrow and giveaway posts can be marked completed later.</p>
      </header>
      <section class="panel form-panel">
        <form id="postForm" method="post" action="index.php?action=post" novalidate>
          <div class="form-group">
            <label for="category">Category</label>
            <select id="category" name="category" aria-describedby="categoryError">
              <option value="">Select category</option>
              <option>Announcement</option>
              <option>General</option>
              <option>Help</option>
              <option>Borrow</option>
              <option>Giveaway</option>
            </select>
            <span class="error" id="categoryError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="title">Title</label>
            <input id="title" name="title" type="text" placeholder="Give your post a clear title" aria-describedby="titleError">
            <span class="error" id="titleError" aria-live="polite"></span>
          </div>
          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="What would you like to share?" aria-describedby="descriptionError"></textarea>
            <span class="error" id="descriptionError" aria-live="polite"></span>
          </div>
          <div class="actions">
            <button class="btn" type="submit">Publish post</button>
            <a class="btn secondary" href="index.php?page=feed">Cancel</a>
          </div>
        </form>
      </section>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
