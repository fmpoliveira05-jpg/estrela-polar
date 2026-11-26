// =====================================================================
// JavaScript do browser (corre no PC do visitante, não no servidor)
// =====================================================================

// 1. Menu do telemóvel: abre e fecha
const menuBotao = document.getElementById('menuBotao');
if (menuBotao) menuBotao.addEventListener('click', () => document.getElementById('menu').classList.toggle('aberto'));

// 2. Pedir confirmação antes de apagar: <button data-confirmar="Apagar?">
document.querySelectorAll('[data-confirmar]').forEach(botao => {
  botao.addEventListener('click', evento => {
    if (!confirm(botao.dataset.confirmar)) evento.preventDefault(); // cancela o envio do formulário
  });
});

// 3. Listas e números que guardam sozinhos quando mudam (ordenação, quantidade, estado…)
document.querySelectorAll('.auto-submeter').forEach(campo => {
  campo.addEventListener('change', () => campo.form.submit());
});

// 4. Pré-visualizar a imagem escolhida no formulário de produto
const inputImagem = document.getElementById('imagem');
const previsualizacao = document.getElementById('previsualizacao');
if (inputImagem && previsualizacao) {
  inputImagem.addEventListener('change', () => {
    const ficheiro = inputImagem.files[0];
    if (!ficheiro) return;
    previsualizacao.src = URL.createObjectURL(ficheiro);
    previsualizacao.hidden = false;
  });
}

// 5. Sugestões na pesquisa: pede os produtos à API (fetch) enquanto se escreve
const pesquisa = document.getElementById('pesquisa');
const sugestoes = document.getElementById('sugestoes');
let temporizador;
if (pesquisa && sugestoes) {
  pesquisa.addEventListener('input', () => {
    clearTimeout(temporizador);
    // espera 250 ms depois da última tecla, para não fazer um pedido por cada letra
    temporizador = setTimeout(async () => {
      const texto = pesquisa.value.trim();
      if (texto.length < 2) { sugestoes.hidden = true; return; }
      const resposta = await fetch('/api/produtos?q=' + encodeURIComponent(texto));
      const produtos = await resposta.json(); // a API responde em JSON
      sugestoes.innerHTML = '';
      produtos.forEach(p => {
        const li = document.createElement('li');
        const a = document.createElement('a');
        a.href = '/produtos/' + p._id;
        const img = document.createElement('img');
        img.src = p.imagem; img.alt = '';
        const nome = document.createElement('span');
        nome.textContent = p.nome + ' · ' + p.preco.toLocaleString('pt-PT', { style: 'currency', currency: 'EUR' }); // textContent: seguro contra HTML
        a.append(img, nome); li.append(a); sugestoes.append(li);
      });
      sugestoes.hidden = produtos.length === 0;
    }, 250);
  });
  // fecha as sugestões ao clicar fora
  document.addEventListener('click', e => { if (!pesquisa.contains(e.target)) sugestoes.hidden = true; });
}
