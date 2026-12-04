# Ctechon - Loja de Produtos de Tecnologia

## Sobre o projeto

Este projeto é um trabalho acadêmico da faculdade, para testar meus conhecimentos de desenvolvimento web utilizando HTML, CSS, JavaScript, PHP e banco de dados SQLite.

Ctechon é um site demonstrativo de uma loja de produtos de tecnologia, que criei com a intenção de desenvolver algumas funcionalidades. Entre elas estão: o usuário pode visualizar alguns produtos, adicionar itens a um carrinho, preencher um formulário de contato e realizar o cadastro, edição e exclusão de produtos através de uma página de gerenciamento.

Além das funcionalidades que já existiam, também implementei uma integração com banco de dados, para que os produtos cadastrados sejam armazenados e exibidos no site.

## O que foi desenvolvido

O site foi dividido em algumas páginas principais:

- **Início (`index.html`):** Página inicial do site, apresentando a Ctechon, algumas informações sobre a loja e links para as outras páginas.
- **Produtos (`produtos.html`):** Página com alguns produtos de tecnologia, como teclados, mouses etc. Também possui um carrinho demonstrativo, feito utilizando JavaScript.
- **Contato (`contato.html`):** Página com um formulário para o usuário preencher seu nome, e-mail e mensagem. O formulário é apenas demonstrativo.
- **Cadastro de produtos (`cadastro.html`):** Página criada para cadastrar novos produtos no banco de dados.
- **Gerenciar produtos (`gerenciar.html`):** Página que permite visualizar os produtos cadastrados, além de possuir opções para editar e excluir produtos.
- **Editar produto (`editar.html`):** Página utilizada para alterar as informações de um produto já cadastrado.

## Tecnologias utilizadas

- **HTML5:** Utilizado para criar a estrutura das páginas, organizar os conteúdos e adicionar os elementos do site.
- **CSS3:** Utilizado para desenvolver o design do site, estilizar os botões, o menu de navegação e os outros elementos do site.
- **JavaScript:** Utilizado para adicionar algumas funcionalidades ao site, como o carrinho de produtos, o carregamento dos produtos do banco de dados e os botões de gerenciamento.
- **PHP:** Utilizado para fazer a comunicação entre o site e o banco de dados, realizando o cadastro, a listagem, a edição e a exclusão dos produtos.
- **SQLite:** Utilizado para armazenar os dados dos produtos cadastrados no site.

## Funcionalidades

### Carrinho de produtos

Foi desenvolvido um carrinho demonstrativo utilizando JavaScript.

Quando o usuário clica no botão "Adicionar" de um produto, o nome do produto é armazenado em uma lista chamada `carrinho`. A quantidade de produtos adicionados é atualizada na página através de um contador.

O carrinho não realiza compras reais, sendo utilizado apenas para demonstrar o funcionamento da interação com JavaScript.

### Formulário de contato

Foi criado um formulário com campos para nome, e-mail e mensagem.

Utilizei JavaScript para evitar o envio padrão do formulário. Ao clicar no botão de enviar, é exibido um alerta informando que a mensagem foi enviada com sucesso. Em seguida, os campos são limpos.

Essa funcionalidade é apenas uma demonstração, pois o formulário não envia os dados para um servidor com banco de dados.

### Banco de dados

Foi implementado um banco de dados SQLite para armazenar os produtos da loja.

Utilizei PHP para realizar a conexão com o banco de dados através do arquivo `conexao.php`.

Também foi criada uma tabela chamada `produtos`, que armazena informações como:

- ID do produto;
- Nome;
- Descrição;
- Preço;
- Imagem.

Dessa forma, os produtos não precisam ficar escritos diretamente no código HTML, pois são carregados do banco de dados.

### Cadastro de produtos

Foi criada uma página de cadastro de produtos, onde é possível preencher o nome, descrição, preço e imagem do produto.

Os dados são enviados para o PHP, que realiza o cadastro no banco de dados SQLite.

### Gerenciamento de produtos

Foi criada uma página para gerenciar os produtos cadastrados.

Nela é possível visualizar os produtos que estão armazenados no banco de dados, além de utilizar os botões para editar ou excluir um produto.

### Edição de produtos

Foi implementada uma funcionalidade para editar os produtos cadastrados.

Quando o usuário clica no botão "Editar", o site identifica o produto através do seu ID e carrega suas informações nos campos do formulário.

Após realizar as alterações e clicar em "Salvar alterações", o PHP atualiza as informações no banco de dados.

### Exclusão de produtos

Também foi implementada uma funcionalidade para excluir produtos.

Quando o usuário clica no botão "Excluir", é exibida uma confirmação. Caso confirme, o produto é removido do banco de dados e deixa de aparecer na listagem.

## Organização dos arquivos

O projeto foi organizado da seguinte maneira:

```text
Ctechon/
│
├── index.html
├── produtos.html
├── contato.html
├── cadastro.html
├── gerenciar.html
├── editar.html
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── php/
│   ├── conexao.php
│   ├── criar_tabela.php
│   ├── listar_produtos.php
│   ├── cadastrar_produto.php
│   ├── gerenciar_produtos.php
│   ├── buscar_produto.php
│   ├── atualizar_produto.php
│   └── excluir_produto.php
│
└── banco/
    └── ctechon.db
```

## Como executar o projeto

1. Baixe ou clone o repositório.
2. Abra a pasta do projeto.
3. É necessário ter o PHP instalado no computador.
4. Abra o terminal na pasta do projeto.
5. Execute o servidor local do PHP utilizando o comando:

```bash
php -S localhost:8000
```

6. Abra o navegador e acesse:

```text
http://localhost:8000/
```

7. Navegue pelas páginas utilizando o menu do site.

**Projeto acadêmico de faculdade - Ctechon | 2026**