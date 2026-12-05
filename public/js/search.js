const form = document.getElementById('search-form');
const results = document.getElementById('results');

function esc(text) {
  const d = document.createElement('div');
  d.textContent = text;
  return d.innerHTML.replace(/"/g, '&quot;');
}

function card(p) {
  const img = p.image ? `<img class="card-img-top product-img" src="public/uploads/${esc(p.image)}" alt="">` : '';
  const promo = Number(p.promotion) ? '<span class="badge bg-danger">Promo</span>' : '';
  return `<div class="col-sm-6 col-lg-3"><div class="card h-100">${img}<div class="card-body">
    <h5>${esc(p.name)}</h5><p>${Number(p.price).toFixed(3)} DT ${promo}</p>
    <a class="btn btn-outline-primary btn-sm" href="index.php?page=product&id=${Number(p.id)}">Détails</a>
  </div></div></div>`;
}

let timer, last = 0;
async function search() {
  const ticket = ++last;
  try {
    const response = await fetch('api/products.php?' + new URLSearchParams(new FormData(form)));
    if (!response.ok) throw new Error();
    const products = await response.json();
    if (ticket !== last) return;
    results.innerHTML = products.length ? products.map(card).join('') : '<p>Aucun produit trouvé.</p>';
  } catch {
    results.innerHTML = '<p class="text-danger">Erreur de recherche.</p>';
  }
}
form.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(search, 300); });
form.addEventListener('submit', e => { e.preventDefault(); search(); });