const post = demo.posts.find(function (item) {
  return item.id === selectedId() && !item.hidden;
});

if (post) {
  showPost();
  setupPostActions();
} else {
  byId('missingPost').hidden = false;
}

function showPost() {
  const owned = post.owner || post.author === 'Asha';
  const helpPost = ['Help', 'Borrow', 'Giveaway'].includes(post.category);
  byId('postDetails').hidden = false;
  byId('editPost').hidden = !owned;
  byId('editPost').href = 'post-form.html?id=' + post.id;
  byId('completeButton').hidden = !owned || !helpPost || post.state !== 'Open';
  setText('postTitle', post.title);
  setText('postMeta', post.author + ' · ' + post.category);
  setText('postBody', post.body);
  drawBadge(byId('postStatus'), post.state);

  const liked = demo.likedPosts.includes(post.id);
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
  byId('likeButton').addEventListener('click', function () {
    const index = demo.likedPosts.indexOf(post.id);
    if (index === -1) {
      demo.likedPosts.push(post.id);
      post.likes++;
    } else {
      demo.likedPosts.splice(index, 1);
      post.likes--;
    }
    saveDemo();
    showPost();
  });

  byId('reportButton').addEventListener('click', async function () {
    const reason = window.prompt('Why are you reporting this post?');
    if (reason === null) return;
    const data = new FormData();
    data.append('reason', reason);
    byId('reportButton').disabled = true;
    const result = await requestPHPValidation('report-validation.php', data);
    byId('reportButton').disabled = false;
    if (result && result.valid) {
      demo.reports.push({ postId: post.id, title: post.title, reason: reason.trim(), status: 'Pending review' });
      changeDemoData('Report submitted for review.');
    } else if (result) {
      showMessage(result.errors.reason || 'Please enter a report reason.');
    }
  });

  byId('completeButton').addEventListener('click', function () {
    post.state = 'Completed';
    changeDemoData('Post marked completed.');
    showPost();
  });

  byId('commentForm').addEventListener('submit', async function (event) {
    event.preventDefault();
    if (event.currentTarget.dataset.validating === 'yes') return;
    clearErrors();
    let valid = true;

    if (!checkRequired('comment', 2)) valid = false;

    const serverValid = await validateWithPHP(event.currentTarget);
    if (valid && serverValid) {
      post.comments.push(demo.account.name + ': ' + value('comment'));
      changeDemoData('Comment added.');
      byId('commentForm').reset();
      clearErrors();
      showPost();
    }
  });
}
