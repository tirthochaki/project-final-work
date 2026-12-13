const form = byId('postForm');
const isEditing = query.has('id');
const post = demo.posts.find(function (item) {
  return item.id === selectedId(0) && !item.hidden && (item.owner || item.author === 'Asha');
});

if (isEditing && !post) {
  window.location.replace('feed.html');
}

if (post) {
  document.querySelector('.page-title h1').textContent = 'Edit your post';
  form.querySelector('[type="submit"]').textContent = 'Save changes';
  byId('category').value = post.category;
  byId('title').value = post.title;
  byId('description').value = post.body;
}

form.addEventListener('submit', async function (event) {
  event.preventDefault();
  if (event.currentTarget.dataset.validating === 'yes') return;
  clearErrors();
  let valid = true;

  if (!checkRequired('category')) valid = false;
  if (!checkRequired('title', 3)) valid = false;
  if (!checkRequired('description', 10)) valid = false;

  const serverValid = await validateWithPHP(event.currentTarget);
  if (valid && serverValid) {
    if (post) {
      post.category = value('category');
      post.title = value('title');
      post.body = value('description');
    } else {
      demo.posts.unshift({
        id: Date.now(),
        category: value('category'),
        title: value('title'),
        body: value('description'),
        author: demo.account.name,
        owner: true,
        likes: 0,
        comments: [],
        state: 'Open'
      });
    }
    saveAndGo('feed.html', 'Post saved.');
  }
});
