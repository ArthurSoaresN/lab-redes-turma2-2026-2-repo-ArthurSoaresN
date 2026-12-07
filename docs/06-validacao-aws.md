# Validação e Evidências da Demonstração na AWS

Este documento registra o protocolo de validação técnica e funcional da implantação do **Aimeos** (apresentado no Manual Executivo como **`CartoAcervo`**) no ambiente piloto **AWS Academy Learner Lab**.

> **Nota para conclusão da entrega:** após executar o roteiro de implantação em [`02-implantacao-aws.md`](02-implantacao-aws.md) na sua sessão ativa do Learner Lab, atualize os campos entre colchetes (`[...]`) abaixo com a data, o IPv4 público/domínio real e os resultados observados no seu ambiente.

---

## 1. Ficha Técnica do Ambiente de Homologação

- **Data da Validação:** `[PREENCHER DATA — ex.: XX/12/2026]`
- **Responsável Técnico:** Arthur Soares Santana
- **Ambiente:** AWS Academy Learner Lab (`us-east-1`)
- **Instância EC2:** `cartoacervo-aimeos-demo` — `t3.medium` (2 vCPUs, 4 GiB RAM), Ubuntu Server 24.04 LTS (`x86_64`), EBS `gp3` de 40 GiB
- **Software Livre Implantado:** Aimeos (Laravel / PHP 8.3-FPM) + Nginx 1.27 + MariaDB 10.11 + Redis 7 + Caddy 2 (HTTPS)
- **URL da Demonstração:** `[https://SEU_IP_OU_DOMINIO]`

---

## 2. Matriz de Verificação Técnica e Funcional

Execute cada teste abaixo e registre o resultado obtido (substituindo `Pendente` por `Aprovado` após a execução na EC2):

| # | Verificação | Comando / Procedimento de Teste | Critério Esperado | Status |
| :-: | --- | --- | --- | :---: |
| **01** | **Validação da Stack IaC** | `sudo docker compose config --quiet` | Sintaxe válida sem erros ou variáveis ausentes | `[Pendente / Aprovado]` |
| **02** | **Saúde dos Contêineres** | `sudo docker compose ps -a` | `db`, `redis`, `app`, `web` e `scheduler` no estado `healthy` / `running` | `[Pendente / Aprovado]` |
| **03** | **Isolamento de Rede Interna** | `sudo ss -tulpn` na EC2 e inspeção do Security Group | Portas `3306` (MariaDB), `6379` (Redis) e `9000` (PHP-FPM) sem exposição pública | `[Pendente / Aprovado]` |
| **04** | **Healthcheck HTTP Interno** | `curl -fsSI http://127.0.0.1:8080/healthz` | Retorno `HTTP/1.1 200 OK` pelo Nginx | `[Pendente / Aprovado]` |
| **05** | **Certificado HTTPS (Caddy)** | `curl -fsSI https://SEU_IP_OU_DOMINIO` | Certificado TLS válido emitido automaticamente pelo Caddy / Let's Encrypt | `[Pendente / Aprovado]` |
| **06** | **Painel Administrativo (`/admin`)** | Login com conta criada via `php artisan aimeos:account --super` | Acesso ao painel JQAdm e exibição de Produtos, Categorias e Pedidos | `[Pendente / Aprovado]` |
| **07** | **Fluxo 1 — Acervo Digital (Download)** | Solicitar mapa digital cadastrado (ex.: `MAPA-ITAB-01`) e acessar área de downloads da conta | Download do arquivo GIS/PDF funcionando com controle de autenticação | `[Pendente / Aprovado]` |
| **08** | **Fluxo 2 — Encomenda Física (Plotter / 3D / Braille)** | Finalizar solicitação de mapa tátil 3D ou impressão Plotter A0 e alterar status no `/admin` | Pedido registrado com código de acompanhamento e status atualizado pelo operador | `[Pendente / Aprovado]` |
| **09** | **Persistência pós-reinício** | `sudo docker compose -f compose.yaml -f compose.https.yaml restart app web db` | Produtos, usuários e pedidos permanecem íntegros nos volumes Docker | `[Pendente / Aprovado]` |
| **10** | **Backup de Dados** | Executar rotina `mariadb-dump` + `tar` da seção 7 de [`02-implantacao-aws.md`](02-implantacao-aws.md) | Arquivos `aimeos-db.sql.gz` e `aimeos-files.tar.gz` gerados e não vazios | `[Pendente / Aprovado]` |

---

## 3. Massa de Dados Utilizada na Validação

Para demonstrar os dois cenários reais do **Laboratório de Cartografia e Ensino de Geografia**, utilize os itens de referência descritos em [`demo/catalogo-cartoacervo-exemplo.csv`](demo/catalogo-cartoacervo-exemplo.csv):

- **Produtos Digitais (Download imediato):**
  - `CART-DIG-001` — Carta Topográfica de Itabaiana e Campus Prof. Alberto Carvalho (GeoTIFF / PDF 300 DPI)
  - `CART-DIG-002` — Base Cartográfica Hidrográfica e Rodoviária de Sergipe (GeoPackage / Shapefile para QGIS e ArcGIS)
  - `CART-DIG-003` — Modelo 3D Tátil do Relevo da Serra de Itabaiana (Arquivo `.STL` pronto para fatiamento)
- **Produtos Físicos sob Encomenda (Fila de Produção do Laboratório):**
  - `CART-FIS-001` — Impressão de Mapa Temático em Grande Formato (Plotter A0 / A1 — Papel Couchê ou Fosco)
  - `CART-FIS-002` — Fabricação de Mapa Tátil em Relevo (Impressora 3D — Filamento PLA com contraste tátil)
  - `CART-FIS-003` — Impressão de Mapa Escolar com Legenda em Braille (Impressora Braille / Relevo para Educação Inclusiva)

---

## 4. Credenciais de Avaliação e Governança

- **Segurança no Repositório:** nenhuma senha real é armazenada no Git. As credenciais de demonstração para a banca avaliadora ou para a coordenação do laboratório devem ser entregues por canal privado ou configuradas diretamente via terminal na EC2.
- **Operação no Learner Lab:** lembre-se de que o AWS Academy Learner Lab pausa instâncias ao encerrar a sessão e pode atribuir um novo IPv4 público ao religar a máquina. Caso isso ocorra, atualize `AIMEOS_HOST` e `APP_URL` no `.env` e execute:

```bash
cd ~/aimeos
sudo docker compose -f compose.yaml -f compose.https.yaml up -d --force-recreate caddy app
```
