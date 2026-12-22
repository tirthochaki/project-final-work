<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Local services | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/tirtho.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/services.js" defer></script>
</head>
<body data-page="services">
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
        <a class="nav-link" href="index.php?page=feed">Feed</a>
        <a class="nav-link" href="index.php?page=help">Help &amp; sharing</a>
        <a class="nav-link" href="index.php?page=events">Events</a>
        <a class="nav-link" href="index.php?page=issues">Community Pulse</a>
        <a class="nav-link active" href="index.php?page=services" aria-current="page">Local services</a>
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
        <h1>Useful contacts, close to home</h1>
        <p class="muted">Directory listings are informational.</p>
      </header>

      <div class="form-panel form-group">
        <label for="serviceSearch">Find a service</label>
        <input id="serviceSearch" type="search" placeholder="Search name or category">
      </div>
      <div class="filter-row" aria-label="Filters">
        <button class="filter active" type="button" data-filter="All" aria-pressed="true">All</button>
        <button class="filter" type="button" data-filter="Repairs" aria-pressed="false">Repairs</button>
        <button class="filter" type="button" data-filter="Grocery" aria-pressed="false">Grocery</button>
        <button class="filter" type="button" data-filter="Tutoring" aria-pressed="false">Tutoring</button>
      </div>
      <div class="cards" id="servicesList"></div>
      <p class="empty" id="emptyServices" hidden>No matching services.</p>
      <template id="serviceCard">
        <article class="panel">
          <h2 data-value="name"></h2>
          <p data-value="description"></p>
          <p class="meta" data-value="location"></p>
          <p class="meta" data-value="contact"></p>
          <span class="pill">Administrator-maintained</span>
        </article>
      </template>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
