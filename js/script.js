// Lista para os produts adicionados no carrinho
let carrinho = [];

// Função que é chamada sempre que clica para adicionar o produto
function adicionarProduto(nomeProduto) {
    carrinho.push(nomeProduto);

    document.getElementById("contador").textContent = carrinho.length; // Atualiza a quantidade mostrada na página
}

// Validação formulario
let formulario = document.getElementById("formContato");


if (formulario) {
    formulario.addEventListener("submit", function(event) {
        event.preventDefault();
        alert("Mensagem enviada com sucesso! (apnas uma demonstração)");
        formulario.reset();
    });
}
