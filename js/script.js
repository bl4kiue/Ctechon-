
 // cria lista para produtos do carrinho
let carrinho = [];

// Função para adicionar produtos ao carrinho
function adicionarProduto(nomeProduto) {
    carrinho.push(nomeProduto);

    document.getElementById("contador").textContent = carrinho.length;
}

// Função par pegar os produtos do banco de dados
async function carregarProdutos() {
    let lista = document.getElementById("listaProdutos");

    try {
        // pega os produtos através do PHP
        let resposta = await fetch("php/listar_produtos.php");

        // Transformando  em JSON
        let produtos = await resposta.json();

        // Limpando a lista (antes de mostrar os produtos)
        lista.innerHTML = "";

        // Criando um card para cada produto que for encontrado
        produtos.forEach(function(produto) {
            let card = document.createElement("article");
            card.className = "produto";

            let nome = document.createElement("h3");
            nome.textContent = produto.nome;

            let descricao = document.createElement("p");
            descricao.textContent = produto.descricao;

            let preco = document.createElement("p");
            preco.className = "preco";
            preco.textContent = Number(produto.preco).toLocaleString("pt-BR", {
                style: "currency",
                currency: "BRL"
            });

            let botao = document.createElement("button");
            botao.textContent = "Adicionar";

            // Chamando a função do carrinho qnd clicar
            botao.addEventListener("click", function() {
                adicionarProduto(produto.nome);
            });

            // colocandos as informaÇões no card
            card.appendChild(nome);
            card.appendChild(descricao);
            card.appendChild(preco);
            card.appendChild(botao);

            // Colocando o card na apagina
            lista.appendChild(card);
        });

    } catch (erro) {
        console.log("Erro ao carregar os produtos:", erro);
        lista.textContent = "Não foi possível carregar os produtos.";
    }
}

// Verificando se a pagina possui a lista dsos produtos
let listaProdutos = document.getElementById("listaProdutos");

if (listaProdutos) {
    carregarProdutos();
}

// Validação do formulario
let formulario = document.getElementById("formContato");

if (formulario) {
    formulario.addEventListener("submit", function(event) {
        event.preventDefault();
        alert("Mensagem enviada com sucesso! (apenas uma demonstração)");
        formulario.reset();
    });
}
