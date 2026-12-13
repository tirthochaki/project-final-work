const search = (query.get('q') || '').trim();
const searchInput = document.querySelector('.top-search');
if (searchInput) searchInput.value = search;

function showPosts(category) {
  const list = byId('postsList');
  list.replaceChildren();
  let count = 0;

  for (const post of demo.posts) {
    const postText = (post.title + ' ' + post.body + ' ' + post.category).toLowerCase();
    if (post.hidden || (category !== 'All' && post.category !== category)) continue;
    if (!postText.includes(search.toLowerCase())) continue;

    const card = copyTemplate('postCard', {
      title: post.title,
      category: post.category,
      author: post.author + ' · ' + post.category + ' · Greenview Community',
      body: post.body,
      counts: post.likes + ' likes · ' + post.comments.length + ' comments'
    });
    card.querySelector('[data-link]').href = 'post.html?id=' + post.id;
    list.append(card);
    count++;
  }
  byId('emptyPosts').hidden = count > 0;
}

const liveEvents = demo.events.filter(function (event) {
  return event.status === 'Published';
});
setText('openIssues', demo.issues.filter(issue => issue.status === 'Open').length);
setText('resolvedIssues', demo.issues.filter(issue => issue.status === 'Resolved').length);
setText('eventCount', liveEvents.length);
if (liveEvents.length > 0) {
  setText('eventPreview', liveEvents[0].title + ' · ' + liveEvents[0].time);
  const eventLink = byId('upcomingEvent').querySelector('a');
  if (eventLink) eventLink.href = 'event.html?id=' + liveEvents[0].id;
} else {
  byId('upcomingEvent').hidden = true;
}

setupFilters(showPosts);
showPosts('All');
