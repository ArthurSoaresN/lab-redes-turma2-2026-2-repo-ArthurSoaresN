# Infraestrutura como Código (IaC) — Aimeos (`TerraDrop`)

Esta pasta contém toda a automação necessária para provisionar a plataforma open-source **Aimeos** (PHP 8.3 / Laravel, Nginx, MariaDB 10.11, Redis 7 e Caddy HTTPS) de forma reprodutível, tanto no ambiente piloto **AWS Academy Learner Lab** quanto no servidor físico local do **Laboratório de Cartografia e Ensino de Geografia**.

## Estrutura de Arquivos

| Arquivo | Função |
| --- | --- |
| [`aimeos/compose.yaml`](aimeos/compose.yaml) | Pilha principal multi-contêiner (`db`, `redis`, `app`, `web`, `scheduler`) com isolamento da rede `backend` (`internal: true`) e exposição HTTP apenas em `127.0.0.1:8080`. |
| [`aimeos/compose.https.yaml`](aimeos/compose.https.yaml) | Overlay de produção/demonstração que adiciona o proxy reverso **Caddy** com emissão automática de certificados TLS/HTTPS (portas `80` e `443`). |
| [`aimeos/Dockerfile`](aimeos/Dockerfile) | Build multi-stage com target `app` (`php:8.3-fpm-bookworm` + extensões PHP + `aimeos/aimeos`) e target `web` (`nginx:1.27-alpine` com assets estáticos publicados). |
| [`aimeos/entrypoint.sh`](aimeos/entrypoint.sh) | Inicialização idempotente: aguarda o MariaDB, executa migrações Laravel e `php artisan aimeos:setup` na primeira subida e ajusta permissões dos volumes. |
| [`aimeos/nginx.conf`](aimeos/nginx.conf) | Configuração Nginx com suporte a uploads de até **512 MB** (mapas de alta resolução, bases GIS e arquivos `.STL`), cabeçalhos de segurança e endpoint `/healthz`. |
| [`aimeos/php.ini`](aimeos/php.ini) | Ajustes de memória, tempo de execução, OPcache e limite de upload (`512M`) para arquivos cartográficos pesados. |
| [`aimeos/setup-terradrop.php`](aimeos/setup-terradrop.php) | Script idempotente que aplica a identidade **TerraDrop** (`pt`/`BRL`), cria os núcleos do laboratório e cadastra os 12 itens cartográficos (6 digitais + 6 físicos). |
| [`aimeos/views/`](aimeos/views/) | Templates Blade *white-label* do portal público (`base.blade.php`) e da tela de login (`auth/`). |
| [`aimeos/Caddyfile`](aimeos/Caddyfile) | Proxy reverso TLS automático compatível com domínio DNS ou IPv4 público da AWS EC2. |
| [`aimeos/.env.example`](aimeos/.env.example) | Modelo de variáveis de ambiente (nunca versione o arquivo `.env` real). |

---

## Execução Rápida (Teste Local ou via Túnel SSH na AWS)

Para o roteiro completo passo a passo na instância EC2 da turma (incluindo instalação do Docker, Security Groups, cadastro de produtos cartográficos e rotina de backup), consulte [`../docs/02-implantacao-aws.md`](../docs/02-implantacao-aws.md).

```bash
cd iac/aimeos

# 1. Crie o arquivo .env a partir do modelo e gere senhas fortes
cp .env.example .env
# (Substitua APP_KEY, DB_PASSWORD, DB_ROOT_PASSWORD e REDIS_PASSWORD — veja docs/02-implantacao-aws.md)

# 2. Valide e suba a pilha
docker compose config --quiet
docker compose up -d --build --wait --wait-timeout 420

# 3. Crie o Super Administrador do painel /admin
docker compose exec app php artisan aimeos:account --super admin@terradrop.local
```

Acesse localmente (ou via túnel SSH `ssh -N -L 127.0.0.1:8080:127.0.0.1:8080 ubuntu@IP_PUBLICO`):

- **Portal / Catálogo:** `http://localhost:8080`
- **Painel Administrativo:** `http://localhost:8080/admin`
- **Healthcheck Nginx:** `http://localhost:8080/healthz`

---

## Publicação com HTTPS Automático (AWS EC2 / Produção)

Defina `AIMEOS_HOST` (domínio DNS ou IPv4 público da EC2, sem `https://`) e atualize `APP_URL=https://<AIMEOS_HOST>` no `.env`. Em seguida:

```bash
docker compose -f compose.yaml -f compose.https.yaml up -d --wait --wait-timeout 300
docker compose -f compose.yaml -f compose.https.yaml logs --tail=50 caddy
```

---

## Comandos Úteis de Operação

```bash
# Status e saúde dos serviços
docker compose ps -a

# Logs em tempo real da aplicação e do Nginx
docker compose logs -f --tail=100 app web

# Limpar cache do catálogo Aimeos após alterações de configuração
docker compose exec app php artisan aimeos:clear

# Criar conta de Editor (bolsistas/técnicos do laboratório)
docker compose exec app php artisan aimeos:account --editor laboratorio@terradrop.local
```
