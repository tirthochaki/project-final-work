const form = byId('postForm');
const isEditing = query.has('id');
const post = app.posts.find(function (item) {
  return item.id === selectedId(0) && !item.hidden && item.owner;
});

if (isEditing && !post) {
  window.location.replace('index.php?page=feed');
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

  if (valid) await submitForm(event.currentTarget);
});
