const cards = [...document.querySelectorAll('.property-grid > div')];

const search = document.querySelector('#house-search');
const searchStatus = document.querySelector('.search-status');
function filterHouses() {
    const query = search.value.trim().toLowerCase();
    let matches = 0;
    cards.forEach(card => {
        card.hidden = !card.textContent.toLowerCase().includes(query);
        if (!card.hidden) matches++;
    });
    searchStatus.hidden = !query;
    searchStatus.textContent = matches ? `${matches} ${matches === 1 ? 'house' : 'houses'} found.` : 'No houses match your search. Try another name or feature.';
}
search.addEventListener('input', filterHouses);
document.querySelector('.property-search').addEventListener('submit', event => {
    event.preventDefault();
    filterHouses();
    document.querySelector('#properties').scrollIntoView();
});
