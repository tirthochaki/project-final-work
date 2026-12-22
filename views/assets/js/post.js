const post = app.posts.find(function (item) {
  return item.id === selectedId() && !item.hidden;
});

if (post) {
  showPost();
  setupPostActions();
} else {
  byId('missingPost').hidden = false;
}

function showPost() {
  const owned = post.owner;
  const helpPost = ['Help', 'Borrow', 'Giveaway'].includes(post.category);
  byId('postDetails').hidden = false;
  byId('editPost').hidden = !owned;
  byId('editPost').href = 'index.php?page=post-form&id=' + post.id;
  byId('completeButton').hidden = !owned || !helpPost || post.state !== 'Open';
  setText('postTitle', post.title);
  setText('postMeta', post.author + ' · ' + post.category);
  setText('postBody', post.body);
  drawBadge(byId('postStatus'), post.state);

  const liked = app.likedPosts.includes(post.id);
  setText('likeButton', (liked ? 'Unlike' : 'Like') + ' · ' + post.likes);
  byId('likeButton').setAttribute('aria-pressed', String(liked));

  const comments = byId('comments');
  comments.replaceChildren();
  byId('noComments').hidden = post.comments.length > 0;
  for (const comment of post.comments) {
    const item = copyTemplate('commentItem');
    item.firstElementChild.textContent = comment;
    comments.append(item);
  }
}

function setupPostActions() {
  byId('likeButton').onclick = function () {
    react(this, 'like', post, app.likedPosts, 'likes', showPost);
  };
  byId('completeButton').onclick = async function () {
    if (await action('complete', post.id)) {
      post.state = 'Completed';
      showPost();
    }
  };
  byId('reportButton').onclick = async function () {
    const reason = prompt('Why are you reporting this post?');
    if (reason === null) return;
    const data = new FormData();
    data.set('id', post.id);
    data.set('reason', reason);
    if (await send('index.php?action=report', data)) showMessage('Report sent for review.');
  };
  byId('commentForm').onsubmit = async function (event) {
    event.preventDefault();
    if (this.dataset.validating === 'yes') return;
    clearErrors();
    if (!checkRequired('comment', 2)) return;
    const comment = value('comment');
    const data = new FormData(this);
    data.set('id', post.id);
    this.dataset.validating = 'yes';
    const result = await send(this.action, data);
    delete this.dataset.validating;
    if (result) {
      post.comments.push(app.account.name + ': ' + comment);
      this.reset();
      clearErrors();
      showPost();
    }
  };
}
