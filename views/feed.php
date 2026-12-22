<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Community feed | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/tirtho.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/feed.js" defer></script>
</head>
<body data-page="feed">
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
        <h1>Community feed</h1>
        <p class="muted">Here is what is happening in Greenview today.</p>
      </header>

      <div class="split">
        <div>
          <section class="panel">
            <h2>What is happening in your neighbourhood?</h2>
            <p class="muted">Share an update, ask for help or offer an item.</p>
            <a class="btn " href="index.php?page=post-form">Create post</a>
          </section>
          <div class="filter-row" aria-label="Filters">
        <button class="filter active" type="button" data-filter="All" aria-pressed="true">All</button>
        <button class="filter" type="button" data-filter="Announcement" aria-pressed="false">Announcement</button>
        <button class="filter" type="button" data-filter="General" aria-pressed="false">General</button>
        <button class="filter" type="button" data-filter="Help" aria-pressed="false">Help</button>
        <button class="filter" type="button" data-filter="Borrow" aria-pressed="false">Borrow</button>
        <button class="filter" type="button" data-filter="Giveaway" aria-pressed="false">Giveaway</button>
      </div>
          <div id="postsList"></div>
      <p id="emptyPosts" class="empty" hidden>No matching posts found.</p>
      <template id="postCard">
        <article class="panel feed-card">
          <div class="flex-between">
            <h2 data-value="title"></h2>
            <span class="pill" data-value="category"></span>
          </div>
          <p class="meta" data-value="author"></p>
          <p data-value="body"></p>
          <div class="flex-between">
            <span class="pill" data-value="counts"></span>
            <a class="btn small secondary" data-link="post">View post</a>
          </div>
        </article>
      </template>
        </div>
        <aside>
          <section class="panel">
            <h2>Community Pulse</h2>
            <p><strong id="openIssues">0</strong> open issues</p>
            <p><strong id="eventCount">0</strong> community events</p>
            <p><strong id="resolvedIssues">0</strong> issues resolved</p>
            <a class="btn secondary small" href="index.php?page=issues">View Pulse</a>
          </section>
          <section class="panel" id="upcomingEvent">
            <h2>Coming together</h2>
            <p id="eventPreview"></p>
            <a class="btn secondary small" href="index.php?page=event">View event details</a>
          </section>
        </aside>
      </div>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
