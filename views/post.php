<?php defined('APP') or exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post details | NeighbourNest</title>
  <link rel="stylesheet" href="views/assets/css/tirtho.css">
  <?php require __DIR__.'/start.php'; ?>
  <script src="views/assets/js/requests.js" defer></script>
  <script src="views/assets/js/post.js" defer></script>
</head>
<body data-page="post">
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
        <h1>Neighbourhood conversation</h1>
      </header>

      <p class="empty" id="missingPost" hidden>Post not found.</p>
      <div id="postDetails" hidden>
        <section class="panel">
          <div class="flex-between"><h2 id="postTitle"></h2><span class="pill" id="postStatus"></span></div>
          <p class="meta" id="postMeta"></p>
          <p id="postBody"></p>
          <div class="row-actions">
            <button class="btn small secondary" id="likeButton" type="button">Like</button>
            <button class="btn small outline" id="reportButton" type="button">Report post</button>
            <button class="btn small secondary" id="completeButton" type="button" hidden>Mark completed</button>
            <a class="btn small outline" id="editPost" href="index.php?page=post-form" hidden>Edit</a>
          </div>
        </section>
        <section class="panel">
          <h2>Discussion</h2>
          <p class="muted" id="noComments">No comments yet. Start the conversation.</p>
          <div id="comments"></div>
          <template id="commentItem"><p class="feature-strip"></p></template>
          <form id="commentForm" method="post" action="index.php?action=comment" novalidate>
            <div class="form-group">
              <label for="comment">Write a comment</label>
              <textarea id="comment" name="comment" placeholder="Add to the conversation..." aria-describedby="commentError"></textarea>
              <span class="error" id="commentError" aria-live="polite"></span>
            </div>
            <button class="btn" type="submit">Comment</button>
          </form>
        </section>
      </div>
      <div class="actions"><a class="btn secondary" href="index.php?page=feed">Back to feed</a></div>
    </main>
  </div>
</div>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
