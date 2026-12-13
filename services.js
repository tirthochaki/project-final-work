let selectedCategory = 'All';
const search = byId('serviceSearch');

function showServices() {
  const list = byId('servicesList');
  list.replaceChildren();
  const searchTerm = search.value.trim().toLowerCase();

  for (const service of demo.services) {
    const details = (service.name + ' ' + service.category + ' ' + service.description).toLowerCase();
    if (service.status !== 'Active' || !details.includes(searchTerm)) continue;
    if (selectedCategory !== 'All' && service.category !== selectedCategory) continue;

    list.append(copyTemplate('serviceCard', {
      name: service.name,
      description: service.description,
      location: service.location,
      contact: service.contact
    }));
  }
  byId('emptyServices').hidden = list.childElementCount > 0;
}

search.addEventListener('input', showServices);
setupFilters(function (category) {
  selectedCategory = category;
  showServices();
});
showServices();
