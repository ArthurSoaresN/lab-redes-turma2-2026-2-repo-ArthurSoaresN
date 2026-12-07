# Implantação do Aimeos na AWS EC2 (Piloto e Homologação)

Este roteiro descreve, passo a passo, como provisionar a instância virtual na **AWS EC2** (ambiente **AWS Academy Learner Lab** da disciplina), implantar a pilha conteinerizada do **Aimeos** via Docker Compose, habilitar **HTTPS automático** com Caddy e preparar o ambiente de demonstração do portal **`CartoAcervo`** para testes do Laboratório de Cartografia e Ensino de Geografia.

> Todos os arquivos de automação referenciados neste guia estão versionados em [`/iac/aimeos/`](../iac/aimeos/).

---

## 1. Preparação da Instância EC2 na AWS

Acesse o console da AWS pelo portal do **AWS Academy Learner Lab** (inicie a sessão do laboratório e utilize a região liberada, normalmente `us-east-1`). Caso já exista uma instância compatível, ela pode ser reaproveitada; para criar uma nova, utilize os parâmetros abaixo:

| Parâmetro | Valor Recomendado para o Piloto |
| --- | --- |
| **Nome da Instância** | `cartoacervo-aimeos-demo` |
| **Sistema Operacional (AMI)** | Ubuntu Server 24.04 LTS (64 bits, `x86_64`) |
| **Tipo de Instância** | `t3.medium` (2 vCPUs, 4 GiB RAM) — mínimo funcional para build do Composer + PHP-FPM + MariaDB + Redis |
| **Armazenamento (EBS)** | 40 GiB `gp3` (criptografado, quando habilitado no laboratório) |
| **Rede / VPC** | Sub-rede pública com atribuição automática de IPv4 público |
| **Par de Chaves (SSH)** | Chave da disciplina (ex.: `vockey` no Learner Lab) |
| **Security Group (Entrada inicial)** | `TCP 22` (SSH) restrito a **Meu IP (`/32`)** |

> **Regra de Segurança (Stallings):** jamais libere no Security Group as portas internas `3306` (MariaDB), `6379` (Redis) ou `9000` (PHP-FPM). Esses serviços permanecem isolados exclusivamente na rede interna `backend` do Docker. A porta HTTP local `8080` fica vinculada apenas a `127.0.0.1` na EC2.

---

## 2. Transferência dos Arquivos IaC e Instalação do Docker

No PowerShell da sua estação de trabalho (a partir da raiz deste repositório), substitua `IP_PUBLICO` pelo IPv4 público exibido no console da AWS e informe o caminho da sua chave `.pem`:

```powershell
scp -i "C:\caminho\vockey.pem" -r .\iac\aimeos ubuntu@IP_PUBLICO:~/aimeos
ssh -i "C:\caminho\vockey.pem" ubuntu@IP_PUBLICO
```

Já conectado via SSH na EC2 Ubuntu, instale o **Docker Engine** e o plugin **Docker Compose v2** a partir do repositório oficial do Docker:

```bash
sudo apt-get update
sudo apt-get install -y ca-certificates curl gnupg openssl
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
sudo chmod a+r /etc/apt/keyrings/docker.gpg

echo \
  "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu \
  $(. /etc/os-release && echo "$VERSION_CODENAME") stable" | \
  sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

sudo apt-get update
sudo apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo systemctl enable --now docker
sudo docker compose version
```

---

## 3. Geração de Segredos e Subida da Pilha Aimeos

Na EC2, gere o arquivo `.env` uma única vez dentro de `~/aimeos` com senhas fortes e chave criptográfica do Laravel (`APP_KEY`). O arquivo `.env` tem permissão restrita (`0600`) e nunca é enviado ao Git:

```bash
cd ~/aimeos
if [ ! -e .env ]; then
  (
    set -eC
    umask 077
    app_key="base64:$(openssl rand -base64 32)"
    db_pass=$(openssl rand -hex 24)
    db_root_pass=$(openssl rand -hex 24)
    redis_pass=$(openssl rand -hex 24)
    cat <<EOF > .env
APP_NAME=CartoAcervo
APP_ENV=production
APP_DEBUG=false
APP_KEY=${app_key}
APP_URL=http://localhost:8080
APP_TIMEZONE=America/Sao_Paulo
APP_LOCALE=pt_BR

DB_DATABASE=aimeos
DB_USERNAME=aimeos
DB_PASSWORD=${db_pass}
DB_ROOT_PASSWORD=${db_root_pass}

REDIS_PASSWORD=${redis_pass}
AIMEOS_DEMO=1
EOF
  )
fi
```

Valide a sintaxe do Compose, construa as imagens (`app` PHP 8.3 + Aimeos e `web` Nginx) e inicie todos os serviços:

```bash
sudo docker compose config --quiet
sudo docker compose up -d --build --wait --wait-timeout 420
sudo docker compose ps -a
```

Na primeira execução, o script [`entrypoint.sh`](../iac/aimeos/entrypoint.sh) aguarda o MariaDB ficar saudável, executa `php artisan migrate --force`, inicializa o banco e as estruturas do Aimeos (`php artisan aimeos:setup`) e limpa o cache (`php artisan aimeos:cache`).

Verifique o status local da aplicação dentro da EC2:

```bash
curl -fsSI http://127.0.0.1:8080/healthz
curl -fsSI http://127.0.0.1:8080/
```

---

## 4. Criação das Contas de Administração e Operação

Crie a conta **Super Administrador** (para a coordenação/equipe técnica) e, opcionalmente, uma conta de **Editor de Acervo** (para bolsistas/técnicos do laboratório). Os comandos abaixo solicitam a senha de forma interativa e segura no terminal:

```bash
# Super Administrador (acesso completo ao painel /admin)
sudo docker compose exec app php artisan aimeos:account --super admin@cartoacervo.local

# Editor de Catálogo e Pedidos (acesso restrito a produtos, mídias e pedidos)
sudo docker compose exec app php artisan aimeos:account --editor laboratorio@cartoacervo.local
```

---

## 5. Validação Inicial por Túnel SSH (Antes de Expor à Internet)

Em um segundo terminal PowerShell na sua máquina local, crie um túnel SSH apontando para a porta local da EC2:

```powershell
ssh -i "C:\caminho\vockey.pem" -o ExitOnForwardFailure=yes -N -L 127.0.0.1:8080:127.0.0.1:8080 ubuntu@IP_PUBLICO
```

Abra no navegador:

- **Catálogo / Portal Público:** `http://localhost:8080`
- **Painel Administrativo:** `http://localhost:8080/admin`

### Configuração dos Produtos do Laboratório de Cartografia

No painel `/admin`, cadastre os itens demonstrativos do laboratório (conforme a massa de dados de referência em [`demo/catalogo-cartoacervo-exemplo.csv`](demo/catalogo-cartoacervo-exemplo.csv)):

1. **Categoria `Acervo Digital (Download)`:**
   - Cadastre mapas digitais e bases GIS (ex.: *Carta Topográfica — Campus Itabaiana e Entorno (GeoTIFF/PDF)* e *Base Vetorial Hidrográfica de Sergipe (Shapefile/QGIS)*).
   - Na aba **Download** do produto, anexe o arquivo digital correspondente (armazenado com controle de acesso para entrega pós-solicitação na área da conta do usuário).
   - Configure o preço institucional (`R$ 0,00` para distribuição acadêmica gratuita) e habilite o produto.
2. **Categoria `Solicitações Físicas (Plotter e Cartografia Tátil)`:**
   - Cadastre os serviços sob encomenda (ex.: *Impressão de Mapa em Grande Formato — Plotter A0/A1*, *Mapa Tátil em Relevo — Impressão 3D PLA* e *Mapa Escolar com Legenda em Braille*).
   - Cadastre atributos selecionáveis ou campos de especificação (escala, tamanho da folha, tipo de filamento/papel, disciplina/projeto solicitante) para acompanhamento do status de produção na fila de pedidos.
3. **Personalização da Marca (`CartoAcervo`):**
   - Ajuste o título do site, logotipo do laboratório e textos institucionais na aba **Configurações / Locale / Site** para que o ambiente de demonstração exiba a identidade visual **`CartoAcervo`**.

---

## 6. Publicação com HTTPS Automático (Caddy) para Demonstração

Quando o ambiente estiver validado via túnel SSH e pronto para avaliação da turma ou da coordenação do laboratório:

1. No **Security Group** da EC2 na AWS, adicione regras de entrada para:
   - `TCP 80` (origem `0.0.0.0/0`) — desafio ACME HTTP-01 e redirecionamento para HTTPS;
   - `TCP 443` (origem `0.0.0.0/0`) — acesso criptografado HTTPS ao portal.
2. Na EC2, atualize o `.env` com o domínio apontado via registro DNS `A` ou com o IPv4 público atual da EC2 (sem `https://`):

```bash
cd ~/aimeos
# Substitua pelo domínio ou IPv4 público real da sua EC2:
echo 'AIMEOS_HOST=SEU_IP_OU_DOMINIO' >> .env
sed -i 's|^APP_URL=.*|APP_URL=https://SEU_IP_OU_DOMINIO|' .env
```

3. Suba a pilha combinada com o overlay HTTPS ([`compose.https.yaml`](../iac/aimeos/compose.https.yaml)):

```bash
sudo docker compose -f compose.yaml -f compose.https.yaml up -d --wait --wait-timeout 300
sudo docker compose -f compose.yaml -f compose.https.yaml logs --tail=60 caddy
```

4. Acesse `https://SEU_IP_OU_DOMINIO` e valide o cadeado TLS, a navegação do catálogo e o fluxo de download/encomenda.

> **Atenção ao AWS Academy Learner Lab:** quando a sessão expira e a instância EC2 é parada e reiniciada, o volume EBS é preservado, mas o IPv4 público pode mudar. Caso esteja usando HTTPS por IP direto, atualize `AIMEOS_HOST` e `APP_URL` no `.env` e reaplique `sudo docker compose -f compose.yaml -f compose.https.yaml up -d --force-recreate caddy app`.

---

## 7. Rotina de Backup e Restauração (Governança de Dados)

Antes de qualquer atualização ou encerramento da instância piloto, realize o backup consistente do banco MariaDB, das mídias do catálogo (`public/aimeos`), dos arquivos digitais protegidos (`storage`) e do `.env`:

```bash
cd ~/aimeos
umask 077
backup_dir=$(mktemp -d "$HOME/cartoacervo-backup-XXXXXXXX")

# 1. Dump lógico consistente do MariaDB (InnoDB)
sudo docker compose exec -T db sh -c \
  'exec mariadb-dump -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" --single-transaction --routines --triggers "$MARIADB_DATABASE"' \
  | gzip > "$backup_dir/aimeos-db.sql.gz"

# 2. Mídias públicas do catálogo e arquivos seguros para download
sudo docker compose exec -T app tar -C /var/www/html -czf - public/aimeos storage/app storage/secure 2>/dev/null \
  > "$backup_dir/aimeos-files.tar.gz"

# 3. Cópia protegida das variáveis de ambiente e APP_KEY
install -m 0600 .env "$backup_dir/deploy.env"
ls -lh "$backup_dir"
```

Transfira o diretório gerado para armazenamento externo seguro fora da instância (via `scp` ou repositório institucional de backup) e valide a restauração periodicamente em ambiente de homologação.
