# Validação e Evidências da Demonstração na AWS

Este documento registra o protocolo de validação técnica e funcional da implantação do **Aimeos** (apresentado no Manual Executivo como **`TerraDrop`**) no ambiente piloto **AWS Academy Learner Lab**.

> **Nota para conclusão da entrega:** após executar o roteiro de implantação em [`02-implantacao-aws.md`](02-implantacao-aws.md) na sua sessão ativa do Learner Lab, atualize os campos entre colchetes (`[...]`) abaixo com a data, o IPv4 público/domínio real e os resultados observados no seu ambiente.

---

## 1. Ficha Técnica do Ambiente de Homologação

- **Data da Validação:** `08/12/2026`
- **Responsável Técnico:** Arthur Soares Santana
- **Ambiente:** AWS Academy Learner Lab (`us-east-1`)
- **Instância EC2:** `terradrop-aimeos` (`i-0c76e198d2d650e90`) — `t3.medium` (2 vCPUs, 4 GiB RAM), Ubuntu Server 24.04.5 LTS (`x86_64`), EBS `gp3` de 40 GiB, Elastic IP `184.193.127.11`
- **Software Livre Implantado:** Aimeos (`2026.10` / Laravel / PHP 8.3-FPM) + Nginx 1.27 + MariaDB 10.11 + Redis 7 + Caddy 2 (HTTPS)
- **URL da Demonstração:** `https://184.193.127.11`

---

## 2. Matriz de Verificação Técnica e Funcional

Execute cada teste abaixo e registre o resultado obtido (substituindo `Pendente` por `Aprovado` após a execução na EC2):

| # | Verificação | Comando / Procedimento de Teste | Critério Esperado | Status |
| :-: | --- | --- | --- | :---: |
| **01** | **Validação da Stack IaC** | `sudo docker compose -f compose.yaml -f compose.https.yaml config --quiet` | Sintaxe válida sem erros ou variáveis ausentes | **Aprovado** |
| **02** | **Saúde dos Contêineres** | `sudo docker compose -f compose.yaml -f compose.https.yaml ps -a` | `db`, `redis`, `app`, `web`, `scheduler` e `caddy` no estado `healthy` / `running` | **Aprovado** |
| **03** | **Isolamento de Rede Interna** | `sudo ss -tulpn` na EC2 e inspeção do Security Group | Portas `3306` (MariaDB), `6379` (Redis) e `9000` (PHP-FPM) sem exposição pública | **Aprovado** |
| **04** | **Healthcheck HTTP Interno** | `curl -fsSI http://127.0.0.1:8080/healthz` | Retorno `HTTP/1.1 200 OK` pelo Nginx | **Aprovado** |
| **05** | **Certificado HTTPS (Caddy)** | `curl -fsSI https://184.193.127.11` | Certificado TLS válido emitido automaticamente pelo Caddy / Let's Encrypt; homepage `HTTP 200` e API `/shop/count?count=tree` `HTTP 200` | **Aprovado** |
| **06** | **Painel Administrativo (`/admin`)** | Login autenticado via `/login` com `admin@terradrop.local` (`--super`) e `laboratorio@terradrop.local` (`--editor`) | Acesso ao painel `/admin/default/jqadm/search/dashboard?locale=pt` (`HTTP 200`) | **Aprovado** |
| **07** | **Fluxo 1 — Acervo Digital (Download)** | 6 produtos digitais (`CART-DIG-001` a `006`) publicados com arquivos reais em `storage/secure/terradrop/` | Catálogo e entrega digital prontos para solicitação e download na conta | `Aprovado no catálogo (teste de checkout via navegador)` |
| **08** | **Fluxo 2 — Encomenda Física (Plotter / 3D / Braille)** | 6 serviços físicos (`CART-FIS-001` a `006`) publicados com custos em `R$` e provedor `PostPay` | Catálogo físico pronto para pedido e atualização de status no `/admin` | `Aprovado no catálogo (teste de checkout via navegador)` |
| **09** | **Persistência pós-reinício** | Recriação/reinício dos contêineres `app` e `scheduler` mantendo volumes `mariadb-data` | Usuários, catálogo de 12 itens e núcleos permanecem íntegros nos volumes Docker | **Aprovado** |
| **10** | **Backup de Dados** | Execução da rotina `mariadb-dump` + `tar` da seção 7 de [`02-implantacao-aws.md`](02-implantacao-aws.md) | `aimeos-db.sql.gz` (122 KB) e `aimeos-files.tar.gz` (4,0 KB) gerados sem erro | **Aprovado** |

---

## 3. Massa de Dados Utilizada na Validação

Para demonstrar os dois cenários reais do **Laboratório de Cartografia e Ensino de Geografia**, foram publicados 12 itens (6 digitais e 6 físicos) e 3 núcleos do laboratório conforme [`demo/catalogo-terradrop-exemplo.csv`](demo/catalogo-terradrop-exemplo.csv):

- **Produtos Digitais (`Acervo Digital` — `CART-DIG-001` a `CART-DIG-006`):**
  - `CART-DIG-001` — Carta Topográfica — Campus Prof. Alberto Carvalho e Entorno (`R$ 0,00`)
  - `CART-DIG-002` — Base Vetorial Hidrográfica e Rodoviária de Sergipe (`R$ 0,00`)
  - `CART-DIG-003` — Modelo 3D Tátil do Relevo da Serra de Itabaiana `.STL` (`R$ 0,00`)
  - `CART-DIG-004` — Ortomosaico Aéreo de Alta Resolução — Agreste Sergipano (`R$ 35,00`)
  - `CART-DIG-005` — Atlas Escolar Digital de Sergipe PDF + QGIS (`R$ 15,00`)
  - `CART-DIG-006` — Modelo Digital de Elevação (MDE) Bacia do Rio Sergipe (`R$ 25,00`)
- **Produtos Físicos sob Encomenda (`Solicitações Físicas` — `CART-FIS-001` a `CART-FIS-006`):**
  - `CART-FIS-001` — Impressão de Mapa Temático em Grande Formato — Plotter A0/A1 (`R$ 55,00`)
  - `CART-FIS-002` — Fabricação de Mapa Tátil em Relevo — Impressora 3D PLA (`R$ 68,00`)
  - `CART-FIS-003` — Mapa Escolar com Legenda em Braille e Relevo A3 (`R$ 28,00`)
  - `CART-FIS-004` — Maquete Topográfica Modular em 3D — 4 Placas Encaixáveis (`R$ 120,00`)
  - `CART-FIS-005` — Plotagem de Carta Geológica em Lona Vinílica A0 (`R$ 85,00`)
  - `CART-FIS-006` — Kit Pedagógico Inclusivo — Mapa Braille A3 + Relevo 3D (`R$ 79,00`)

---

## 4. Credenciais de Avaliação e Governança

- **Conta de Avaliação (`--editor`):** `laboratorio@terradrop.local` / senha `J7i78R67t` (credencial pública de demonstração, alinhada à Landing Page e à Wiki).
- **Conta Super Administrador (`--super`):** `admin@terradrop.local` (a senha administrativa **não** é armazenada no Git — permanece protegida em `~/aimeos/.admin-password` na EC2, permissão `0600`).
- **IP Fixo (Elastic IP):** a instância utiliza o Elastic IP `184.193.127.11`, mantendo o endereço inalterado mesmo após reinícios do AWS Academy Learner Lab. Caso algum dia o Elastic IP seja trocado, atualize `AIMEOS_HOST` e `APP_URL` no `.env` e execute:

```bash
cd ~/aimeos
sudo docker compose -f compose.yaml -f compose.https.yaml up -d --force-recreate caddy app
```
