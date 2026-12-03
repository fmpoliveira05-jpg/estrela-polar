// =====================================================================
// JavaScript do browser (corre no PC do visitante, não no servidor)
// =====================================================================

// 1. Menu do telemóvel: abre e fecha
const menuToggle = document.getElementById('menuToggle');
if (menuToggle) {
  menuToggle.addEventListener('click', () => document.getElementById('menu').classList.toggle('open'));
}

// 2. Pedir confirmação antes de apagar: <button data-confirm="Apagar este produto?">
document.querySelectorAll('[data-confirm]').forEach(button => {
  button.addEventListener('click', event => {
    if (!confirm(button.dataset.confirm)) event.preventDefault(); // cancela o envio do formulário
  });
});

// 3. Campos que enviam o formulário sozinhos quando mudam (ordenação, quantidade, estado…)
document.querySelectorAll('.auto-submit').forEach(field => {
  field.addEventListener('change', () => field.form.submit());
});

// 4. Pré-visualizar a imagem escolhida no formulário de produto
const imageInput = document.getElementById('image');
const imagePreview = document.getElementById('preview');
if (imageInput && imagePreview) {
  imageInput.addEventListener('change', () => {
    const file = imageInput.files[0];
    if (!file) return;
    imagePreview.src = URL.createObjectURL(file);
    imagePreview.hidden = false;
  });
}

// 5. Sugestões na pesquisa: pede os produtos à API (fetch) enquanto se escreve
const searchInput = document.getElementById('search');
const suggestionList = document.getElementById('suggestions');
let searchTimer;

if (searchInput && suggestionList) {
  searchInput.addEventListener('input', () => {
    clearTimeout(searchTimer);
    // espera 250 ms depois da última tecla, para não fazer um pedido por cada letra
    searchTimer = setTimeout(showSuggestions, 250);
  });

  // fecha as sugestões ao clicar fora
  document.addEventListener('click', event => {
    if (!searchInput.form.contains(event.target)) suggestionList.hidden = true;
  });
}

async function showSuggestions() {
  const text = searchInput.value.trim();
  if (text.length < 2) {
    suggestionList.hidden = true;
    return;
  }

  const response = await fetch(searchInput.dataset.api + '?q=' + encodeURIComponent(text));
  const products = await response.json(); // a API responde em JSON

  suggestionList.innerHTML = '';
  products.forEach(product => {
    const link = document.createElement('a');
    link.href = searchInput.dataset.productUrl + '?id=' + product.id;

    const image = document.createElement('img');
    image.src = product.image;
    image.alt = '';

    const label = document.createElement('span');
    const price = Number(product.price).toLocaleString('pt-PT', { style: 'currency', currency: 'EUR' });
    label.textContent = product.name + ' | ' + price; // textContent: seguro contra HTML

    link.append(image, label);
    const item = document.createElement('li');
    item.append(link);
    suggestionList.append(item);
  });
  suggestionList.hidden = products.length === 0;
}
