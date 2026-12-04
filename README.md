# Ctechon - Loja de Produtos de Tecnologia

## Sobre o projeto

Este projeto é um trabalho acadêmico da faculdade, para testar meus conhecimentos de desenvolvimento web utilizando HTML, CSS e JavaScript.

Ctechon foi um site demonstrativo de uma loja de produtos de tecnologia, que criei com intenção de fazer algumas funcionalidades. Entre elas tem funcionalidades como: O usuário pode visualizar alguns produtos, adicionar itens a um carrinho e preencher um formulário de contato.
(apenas visual, não tem integração com banco de dados ainda.)

## O que foi desenvolvido

O site foi dividido em três páginas principais:

- **Início (`index.html`):** Página inicial do site, apresentando a Ctechon, algumas informações sobre a loja e linkada para as outras páginas.
- **Produtos (`produtos.html`):** Página com alguns produtos de tecnologia, como teclados, mouses etc... Também possui um carrinho demonstrativo, sem integração ao banco de dados ainda.
- **Contato (`contato.html`):** Página com um formulário para o usuário preencher seu nome, e-mail e mensagem. Sem integração com banco de dados ainda, apenas demonstrativo

## Tecnologias utilizadas

- **HTML5:** Utilizado para criar a estrutura das páginas, organizar os conteúdos e adicionar os elementos do site.
- **CSS3:** Utilizado para desenvolver o design do site, estilizar os botões, o menu de navegação e os outros elementos do site.
- **JavaScript:** Utilizado para adicionar algumas funcionalidades ao site, como o carrinho de produtos e o formulário de contato.

## Funcionalidades

### Carrinho de produtos

Foi desenvolvido um carrinho demonstrativo utilizando JavaScript.

Quando o usuário clica no botão "Adicionar" de um produto, o nome do produto é armazenado em uma lista chamada `carrinho`. A quantidade de produtos adicionados é atualizada na página através de um contador.

O carrinho não realiza compras reais, sendo utilizado apenas para demonstrar o funcionamento da interação com JavaScript. (futuramente terá integração com banco de dados)

### Formulário de contato

Foi criado um formulário com campos para nome, e-mail e mensagem.

Utilizei JavaScript para evitar o envio padrão do formulário. Ao clicar no botão de enviar, é exibido um alerta informando que a mensagem foi enviada com sucesso. Em seguida, os campos são limpos.

Essa funcionalidade é apenas uma demonstração, pois o formulário não envia os dados para um servidor com banco de dados.

## Organização dos arquivos

O projeto foi organizado da seguinte maneira:

```text
Ctechon/
│
├── index.html
├── produtos.html
├── contato.html
│
├── css/
│   └── style.css
│
└── js/
    └── script.js
```

## Como executar o projeto

1. Baixe ou clone o repositório.
2. Abra a pasta do projeto.
3. Execute o arquivo `index.html` no navegador.
4. Navegue pelas páginas utilizando o menu do site.

**Projeto academico de faculdade - Ctechon | 2026**
