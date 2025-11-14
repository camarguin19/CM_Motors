# README.md

Configuracao do ambiente

# 1. Instale as dependencias do Laravel:

composer install

# 2. Configure o arquivo .env (ja incluso) com as credenciais do banco. O projeto utiliza a base cm_motors:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cm_motors
DB_USERNAME=root
DB_PASSWORD=

Ajuste DB_USERNAME e DB_PASSWORD conforme o seu ambiente MySQL.

# 3. Crie o banco (caso ainda nao exista) e rode as migracoes com seeders:

php artisan migrate --seed

Esse comando cria toda a estrutura, popula dados iniciais de marcas, modelos, cores, veiculos demo e um usuario administrador.

# 4. Inicie o servidor de desenvolvimento:

php artisan serve

Acesse: [http://127.0.0.1:8000]

Acesso administrativo

URL: [http://127.0.0.1:8000]
Usuario: [admin@martinscarros.com]
Senha: admin123

Importante: o cadastro de novos usuarios via tela publica esta desativado. Crie novos admins manualmente via seeders ou artisan.

# Funcionalidades

Area publica:
Catalogo responsivo com listagem paginada dos veiculos.
Pagina de detalhes com fotos, especificacoes e sugestoes de outros carros.

Painel administrativo:
CRUD de marcas, modelos e cores.
Cadastro e edicao de veiculos com validacao.
Cada veiculo possui ao menos 3 fotos via URL, com selecao de imagem principal.
Exclusao com confirmacao visual.

# Interface

Layout base reutilizavel com @section / @yield.
Tailwind customizado.
Mensagens de feedback amigaveis.

# Scripts uteis

npm run dev: recompila assets em modo watch.
npm run build: gera assets otimizados para producao.
php artisan migrate:fresh --seed: recria o banco e popula dados padroes.

# Estrutura de dados

brands: marcas de veiculos.
car_models: modelos vinculados a marcas.
colors: cores cadastradas.
vehicles: anuncios com marca, modelo, cor, ano, km, preco e foto principal.
vehicle_photos: galeria de fotos por veiculo.

# Fotos 

![alt text](image-1.png)

![alt text](image-2.png)

![alt text](image-3.png)

![alt text](image-4.png)

![alt text](image-5.png)

![alt text](image-6.png)

![alt text](image-7.png)

![alt text](image-8.png)








