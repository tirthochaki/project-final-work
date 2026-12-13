const helpCategories = ['Help', 'Borrow', 'Giveaway'];

function showHelpPosts(category) {
  const list = byId('postsList');
  list.replaceChildren();

  for (const post of demo.posts) {
    if (post.hidden || !helpCategories.includes(post.category)) continue;
    if (category !== 'All' && post.category !== category) continue;

    const card = copyTemplate('postCard', {
      title: post.title,
      category: post.category,
      author: post.author,
      body: post.body,
      state: post.state
    });
    card.querySelector('[data-link]').href = 'post.html?id=' + post.id;
    list.append(card);
  }
  byId('emptyPosts').hidden = list.childElementCount > 0;
}

setupFilters(showHelpPosts);
showHelpPosts('All');
