# Projeto cozinha
## Sobre o projeto
Sistema desenvolvido com o objetivo de automatizar e facilitar atividades do refeitório da escola SESI de Tatuí.

## MVP
* Cadastrar cardápio
* Atualizar estoque
* Cadastrar alimentos
* Registrar presença

## Tecnologias utilizadas

* PHP
* Laravel
* MySQL
* Bootstrap
* Git
* GitHub

## Funcionalidades

* Tela de Login
* Tela de Cadastro
* Validação de usuário
* Tela de cadastro de cardápio
* Tela de visualização de cardápio
* Tela de gerenciamento de presença
* Tela de gerenciamento do estoque
* Tela de gerenciamento de dicas

## Como executar o projeto

* Clonar repositório:
git clone https://github.com/maridiana447/Projeto_cozinha.git

* Acessar pasta:
cd projeto_cozinha

* Instalar dependências:
npm install

* Executar as migrations:
php artisan migrate

* Iniciar a aplicação:
php artisan serve

## 🔌 Integração com API

Endpoints utilizados:

### Alunos

* POST /aluno_cadastro
* GET /ver_aluno
* GET /listar_alunos
* GET /listar_alunos_simples
* PUT /alterar_usuario
* DELETE /deletar_usuario

### Alimentos

* POST /salvar_alimento
* GET /ver_alimento
* GET /listar_alimentos
* PUT /alterar_alimento
* DELETE /deletar_alimento

### Cardápios

* GET /ver_cardapio
* POST /salvar_cardapio
* DELETE /deletar_cardapio

### Dicas

* POST /salvar_dica
* GET /ver_dica
* GET /listar_dicas
* PUT /alterar_dica
* DELETE /deletar_dica

### Funcionários

* POST /salvar_funcionario
* GET /ver_funcionario
* GET /listar_funcionarios
* GET /listar_funcionarios_simples
* PUT /alterar_funcionario
* DELETE /deletar_funcionario

### Lotes

* POST /salvar_lote
* GET /ver_lote
* GET /listar_lotes
* GET /listar_lotes_simples
* PUT /alterar_lote
* DELETE /deletar_lote

### Alunos e Presenças

* POST /salvar_aluno_presenca
* GET /ver_aluno_presenca
* GET /listar_alunos_presenca
* PUT /alterar_aluno
* DELETE /deletar_aluno

### Modalidades

* POST /salvar_modalidade
* GET /ver_modalidade
* GET /listar_modalidades
* PUT /alterar_modalidade
* DELETE /deletar_modalidade

### Alunos e Turmas

* POST /salvar_aluno_turma
* GET /ver_aluno_turma
* PUT /alterar_aluno_turma
* DELETE /deletar_aluno_turma

### Presenças

* POST /salvar_presenca
* GET /ver_presenca
* GET /listar_presencas
* PUT /alterar_presenca
* DELETE /deletar_presenca

### Autenticação

* POST /login
* POST /login_funcionario
* DELETE /logout
* DELETE /logout_funcionario

Documentação completa da API:
https://documenter.getpostman.com/view/58957581/2sBYHSygCh

## Estrutura do projeto

## 📂 Estrutura do projeto

``` text
cozinha-digital/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AlunoController.php
│   │   │   ├── AlimentoController.php
│   │   │   ├── AlunoPresencaController.php
│   │   │   ├── AlunoTurmaController.php
│   │   │   ├── CardapioController.php
│   │   │   ├── DicasController.php
│   │   │   ├── FuncionarioController.php
│   │   │   ├── LoteController.php
│   │   │   ├── ModalidadeController.php
│   │   │   └── PresencaController.php
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layout/
│       ├── aluno/
│       ├── alimento/
│       ├── cardapio/
│       ├── dicas/
│       ├── funcionario/
│       ├── lote/
│       ├── modalidade/
│       ├── presenca/
│       └── turma/
├── routes/
│   ├── web.php
│   └── api.php
├── public/
├── storage/
├── tests/
├── .env.example
├── composer.json
├── package.json
└── README.md
```

## Documentação completa

* Documentação: https://docs.google.com/document/d/15viKE7ElztJZ0fH0XBPJ95_KxtLnE1_TKhnh_YEuOHI/edit?usp=sharing
* API (Postman): https://documenter.getpostman.com/view/58957581/2sBYHSygCh
* Protótipo (Figma): https://www.figma.com/design/tw4i4dyXov475zIhBaqVz7/Projeto_cozinha?node-
id=0-1&t=mGdYrpeK7yAZ3tEO-1
* Trello: https://trello.com/invite/b/6ab10f699c348fd0813cb53c/ATTI0a014ad2cfa6ef87d6e2af
2322a84e2fD08131F4/cozinha

## Autor

Mariana de Paula Moraes
