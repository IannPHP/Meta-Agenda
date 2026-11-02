# Meta-Agenda no Docker

Copie estes arquivos para a RAIZ do projeto (onde fica o `artisan`):
`Dockerfile`, `docker-compose.yml`, `.dockerignore` e a pasta `docker/`.

## Subir
```bash
docker compose up -d --build
docker compose logs -f app     # acompanhe: composer install, migrations, seeders
```
Acesse: http://localhost:8080  (login: http://localhost:8080/login/coordenador)

## Comandos úteis
```bash
docker compose exec app php artisan migrate:fresh --seed   # recria o banco do zero
docker compose exec app php artisan tinker
docker compose exec app composer require pacote/x
docker compose down            # para tudo (mantém o banco)
docker compose down -v         # para tudo e APAGA o banco
```
Banco para clientes externos: host `127.0.0.1`, porta `3307`, usuário `metaagenda`, senha `secret`, base `metaagenda`.
