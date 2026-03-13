# MVC

## O que é?
Padrão de Arquitetura de Software que componetiza o design de uma aplicação em 4 módulos principais: Front-controller, Controllers, Models e Views

### Front-Controller
- Ponto de entrada das requisições
- Verifica a rota e passa a requisição para o Controller adequado
- Inclui as dependências 

### Controllers
- Recebe a requisição e aplica a lógica adequada para aquela rota
- Utiliza as models
- Retorna as views

### Models
- Representação estrutrada das entidades da nossa aplicação

### Views
- Apresentação dos dados


## Ciclo de requisição
![](https://betterexplained.com/wp-content/uploads/rails/mvc-rails.png)

### 1. Arquivo `/public/index.php` recebe a requisição
### 2. Faz o include do autoload, juntamente com o arquivo de rotas, no arquivo index
### 3. Ocorre os cadastros das rotas do arquivo `routes.php`
### 4. Ocorre a realização das rotas (método `Router::realize()`) no arquivo `public/index.php`
### 5. O método `Router::realize()` descobre qual rota deve ser executada
### 6. Ainda no método `Router::realize()`, instancia o controlador adequado para a rota, e executa seu respectivo método
### 7. O controlador executa a lógica necessária para sua devida rota.