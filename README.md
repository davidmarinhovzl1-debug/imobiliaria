# Áurea Imobiliária

Projeto desenvolvido no âmbito do Trabalho Prático 01 da unidade curricular de Programação Web — Servidor I.

## Identificação

- **Aluno:** David Marques Teixeira Marinho
- **Número de aluno:** 22505843
- **Curso:** CTeSP em Desenvolvimento Web e Dispositivos Móveis
- **Instituição:** ISLA
- **Ano letivo:** 2026/2027
- **Tema 15:** Imobiliária

## Sobre o projeto

A Áurea Imobiliária é uma plataforma imobiliária fictícia que permite consultar imóveis disponíveis para venda e arrendamento em diferentes concelhos.

O projeto pretende proporcionar uma experiência de navegação simples, moderna e intuitiva, combinando a apresentação de imóveis com uma identidade visual elegante e funcionalidades interativas.

## Funcionalidades

- Listagem de imóveis.
- Filtragem por venda ou arrendamento.
- Filtragem por concelho.
- Página individual de cada imóvel.
- Galeria interativa de fotografias.
- Listagem de concelhos.
- Consulta dos imóveis associados a cada concelho.
- Mapa interativo com a localização aproximada dos imóveis.
- Comparador de fotografias originais e simulações de decoração de interiores.
- Interface responsiva.
- Animações e transições visuais.
- Página de erro 404 personalizada.
- Página de contactos e formulário demonstrativo com validação.
- Pedido de informações associado a um imóvel.

## Tecnologias utilizadas

- Laravel 13
- PHP
- MySQL
- Eloquent ORM
- Blade
- HTML5
- CSS3
- JavaScript
- Leaflet
- OpenStreetMap
- Git e GitHub

## Estrutura da base de dados

O projeto utiliza duas tabelas principais:

### Concelhos

- id
- nome
- distrito
- created_at
- updated_at

### Imóveis

- id
- concelho_id
- titulo
- finalidade
- tipologia
- preco
- area
- data_publicacao
- descricao
- created_at
- updated_at

Existe uma relação de um para muitos (1:N) entre concelhos e imóveis. Cada concelho pode possuir vários imóveis, enquanto cada imóvel pertence a um único concelho.

A base de dados é inicialmente preenchida através de seeders com quatro concelhos e dez imóveis, dos quais seis estão disponíveis para venda e quatro para arrendamento.

## Instalação e execução

### Requisitos

- PHP 8.5.13 (versão utilizada no desenvolvimento do projeto)
- Composer
- MySQL
- Ligação à Internet para a visualização dos mapas

### Passos de instalação

**1.** Clonar o repositório e entrar na pasta do projeto.

**2.** Instalar as dependências:

`composer install`

**3.** Criar o ficheiro `.env` a partir do ficheiro `.env.example`.

Em Windows PowerShell:

`Copy-Item .env.example .env`

Em Linux ou macOS:

`cp .env.example .env`

**4.** Gerar a chave da aplicação:

`php artisan key:generate`

**5.** Criar uma base de dados MySQL dedicada ao projeto:

`CREATE DATABASE imobiliaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`

**6.** Configurar os dados de ligação no ficheiro `.env`:

`DB_CONNECTION=mysql`

`DB_HOST=127.0.0.1`

`DB_PORT=3306`

`DB_DATABASE=imobiliaria`

`DB_USERNAME=root`

`DB_PASSWORD=`

Alterar o utilizador e a palavra-passe de acordo com a configuração local do MySQL.

**7.** Executar as migrations e os seeders:

`php artisan migrate:fresh --seed`

Atenção: este comando elimina as tabelas existentes na base de dados configurada. Deve ser utilizado numa base de dados dedicada ao projeto.

**8.** Iniciar o servidor:

`php artisan serve`

**9.** Abrir o navegador no endereço:

http://127.0.0.1:8000

## Contactos

A página de contactos é uma demonstração académica. O email apresentado é ilustrativo. O formulário valida os campos, mas não envia mensagens nem guarda os pedidos permanentemente. Devem ser utilizados dados fictícios nos testes. Os contactos apresentados podem ser configurados no ficheiro `config/aurea.php`.

## Fotografias e localização dos imóveis

As fotografias e informações dos imóveis têm como referência anúncios imobiliários disponíveis no Idealista, sendo utilizadas exclusivamente no contexto deste trabalho académico.

Algumas fotografias foram utilizadas como base para simulações de decoração de interiores, permitindo demonstrar o potencial dos espaços apresentados.

As simulações são meramente ilustrativas e não representam o estado real dos imóveis.

Os mapas utilizam informação geográfica do OpenStreetMap. As localizações apresentadas são aproximadas.

A Áurea Imobiliária é uma marca fictícia, criada exclusivamente para fins académicos, sem qualquer finalidade comercial.

## Créditos das fotografias dos concelhos

- Porto: [Jason Rogers](https://commons.wikimedia.org/wiki/File:Panorama_do_Porto_e_do_rio_Douro.jpg) — [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/).
- Vila Nova de Gaia: [Jonik](https://commons.wikimedia.org/wiki/File:Vila_Nova_de_Gaia_seen_from_Porto.jpg) — [CC BY-SA 2.5](https://creativecommons.org/licenses/by-sa/2.5/).
- Matosinhos: [Balou46](https://commons.wikimedia.org/wiki/File:PT-matosin-praia.jpg) — [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/).
- Braga: [Palickap](https://commons.wikimedia.org/wiki/File:Braga,_Avenida_da_Liberdade_(1).jpg) — [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/).

Fotografias provenientes do Wikimedia Commons, com
enquadramento ajustado e manutenção das respetivas licenças.

## Declaração de utilização de inteligência artificial

Durante o desenvolvimento deste projeto, foram utilizadas ferramentas de inteligência artificial como apoio à compreensão, criação e adaptação de código, identificação e resolução de erros e aperfeiçoamento da interface visual.

A inteligência artificial foi também utilizada como ferramenta de apoio à criação do logótipo e do ícone do site, bem como à geração de simulações de decoração de interiores, permitindo apresentar possibilidades de aproveitamento e melhoria dos espaços dos imóveis.

---

Áurea Imobiliária — Projeto académico 2026/2027.

David Marques Teixeira Marinho — 22505843
