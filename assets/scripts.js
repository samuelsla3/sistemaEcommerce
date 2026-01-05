// BANNERS DO INDEX
const slides = document.querySelector('.slides');
const totalSlides = document.querySelectorAll('.slide').length;
let index = 0;

function showSlide(i) {
    index = (i + totalSlides) % totalSlides;
    slides.style.transform = `translateX(-${index * 100}%)`;
}

document.querySelector('.next').addEventListener('click', () => {
    showSlide(index + 1);
});

document.querySelector('.prev').addEventListener('click', () => {
    showSlide(index - 1);
});

setInterval(() => {
    showSlide(index + 1);
}, 5000);

// MÁSCARA DE TELEFONE SEM TRAVAR AO APAGAR
function mascaraTelefone(input) {
    let v = input.value.replace(/\D+/g, "");

    // Limite máximo de 11 dígitos
    if (v.length > 11) v = v.slice(0, 11);

    // Apagando — não aplicar máscara cedo demais
    if (v.length <= 2) {
        input.value = "(" + v;
        return;
    }

    if (v.length <= 6) {
        input.value = `(${v.slice(0,2)}) ${v.slice(2)}`;
        return;
    }

    if (v.length <= 10) {
        input.value = `(${v.slice(0,2)}) ${v.slice(2,6)}-${v.slice(6)}`;
        return;
    }

    // 11 dígitos (celular)
    input.value = `(${v.slice(0,2)}) ${v.slice(2,7)}-${v.slice(7)}`;
}


// Ativar máscara de telefone automaticamente
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".mascara-telefone").forEach(campo => {
        campo.addEventListener("input", () => mascaraTelefone(campo));
    });
});


// Máscara de CEP
function mascaraCEP(input) {
    let v = input.value.replace(/\D+/g, ""); // remove tudo que não for número
    if (v.length > 8) v = v.slice(0, 8);     // limita a 8 dígitos

    // Aplica o formato 00000-000
    if (v.length > 5) {
        input.value = v.slice(0, 5) + '-' + v.slice(5);
    } else {
        input.value = v;
    }
}

// Máscara de preço
function mascaraPreco(input) {
    let v = input.value.replace(/\D+/g, "");
    v = (parseInt(v, 10) / 100).toFixed(2) + "";
    v = v.replace(".", ",");
    input.value = v;
}

// Função para mostrar/esconder senha
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".toggle-senha").forEach(btn => {
        btn.addEventListener("click", function () {
            let input = document.querySelector(btn.dataset.target);
            let img = btn.querySelector("img");

            if (input.type === "password") {
                input.type = "text";
                if (img) img.src = "assets/imagens/icones/olhoaberto.png";
            } else {
                input.type = "password";
                if (img) img.src = "assets/imagens/icones/olhofechado.png";
            }
        });
    });
});

// ======================
// ATUALIZAR CARRINHO AJAX
// ======================

function atualizarQuantidade(idProduto, novaQtd) {

    if (novaQtd < 1) novaQtd = 1;

    fetch('carrinho_ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `acao=atualizar&id=${idProduto}&qtd=${novaQtd}`
    })
    .then(res => res.json())
    .then(data => {
        // atualizar subtotal do item
        document.querySelector(`#subtotal-${idProduto}`).innerText =
            "R$ " + data.subtotal;

        // atualizar total geral
        document.querySelector("#total-geral").innerText =
            "R$ " + data.total;

    })
    .catch(err => console.error("Erro AJAX:", err));
}

function alterarQtd(id, valor) {
    let input = document.querySelector(`#qtd-${id}`);
    let novaQtd = parseInt(input.value) + valor;
    if (novaQtd < 1) novaQtd = 1;

    input.value = novaQtd;
    atualizarQuantidade(id, novaQtd);
}

function alterarQtdDireta(id) {
    let input = document.querySelector(`#qtd-${id}`);
    atualizarQuantidade(id, parseInt(input.value));
}

// ======================
// VALIDAÇÃO FORM CLIENTE
// ======================
function validarCadastroCliente() {
    let nome = document.querySelector("#nome").value.trim();
    let email = document.querySelector("#email").value.trim();
    let senha = document.querySelector("#senha").value;
    let senha2 = document.querySelector("#senha2").value;

    // nome válido
    if (nome.length < 3) {
        alert("Nome deve ter pelo menos 3 caracteres.");
        return false;
    }

    // email válido
    let regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!regexEmail.test(email)) {
        alert("Digite um e-mail válido.");
        return false;
    }

    // senha igual
    if (senha !== senha2) {
        alert("As senhas não conferem!");
        return false;
    }

    return true;
}

function validarTamanhos(input) {
    let texto = input.value;
    let regex = /^(\d{2})(,\s*\d{2})*$/;

    if (!regex.test(texto)) {
        input.style.border = "2px solid red";
    } else {
        input.style.border = "2px solid green";
    }
}

// === SLIDER AUTOMÁTICO ===
let slideIndex = 0;
function trocarSlide() {
    const slides = document.querySelectorAll(".slide");
    slides.forEach(s => s.classList.remove("ativo"));
    slideIndex = (slideIndex + 1) % slides.length;
    slides[slideIndex].classList.add("ativo");
}
setInterval(trocarSlide, 4000);

// === SALVAR / CARREGAR CARRINHO ===
function salvarCarrinhoLocal(carrinho) {
    localStorage.setItem("carrinho_loja", JSON.stringify(carrinho));
}

function carregarCarrinhoLocal() {
    return JSON.parse(localStorage.getItem("carrinho_loja")) || {};
}

// === AJAX: ATUALIZAR QUANTIDADE NO CARRINHO ===
document.querySelectorAll(".mais, .menos").forEach(btn => {
    btn.addEventListener("click", () => {
        let id = btn.dataset.id;
        let acao = btn.classList.contains("mais") ? "aumentar" : "diminuir";

        fetch("ajax_carrinho.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id=" + id + "&acao=" + acao
        })
        .then(r => r.json())
        .then(data => {
            if (data.sucesso) {
                location.reload(); // Atualiza página automaticamente
            }
        });
    });
});
