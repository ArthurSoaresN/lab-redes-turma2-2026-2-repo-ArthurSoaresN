# Projeto de Redes Baseado em Software Livre — TerraDrop (Aimeos)

Repositório oficial (**única fonte da verdade**) da entrega prática do Projeto de Redes baseado em Software Livre para o **Laboratório de Cartografia e Ensino de Geografia** do **Campus Professor Alberto Carvalho** (Profª Leia de Andrade), estruturado conforme as metodologias **Top-Down de Oppenheimer** e **Governança, Segurança e Gerência (FCAPS) de Stallings**.

- **Autor / Consultor Técnico:** Arthur Soares Santana
- **Cliente:** Laboratório de Cartografia e Ensino de Geografia — Campus Professor Alberto Carvalho
- **Software Livre Obrigatório:** [Aimeos](https://github.com/aimeos/aimeos) (PHP 8.3 / Laravel + MariaDB 10.11 + Redis 7 + Nginx + Caddy)
- **Marca Comercial da Solução (Manual Executivo / Wiki):** **[`TerraDrop`](https://github.com/DCOMP-UFS/lab-redes-turma2-2026-2-catalogo/wiki/TerraDrop)** — *Portal Oficial de Acervo Digital e Solicitação de Materiais Cartográficos e Táteis*
- **Landing Page Publicada (GitHub Pages):** [https://arthursoaresn.github.io/lab-redes-turma2-2026-2-repo-ArthurSoaresN/](https://arthursoaresn.github.io/lab-redes-turma2-2026-2-repo-ArthurSoaresN/)
- **Demonstração Ativa na AWS EC2 (HTTPS):** [https://184.193.127.11](https://184.193.127.11) *(Elastic IP fixo — credenciais de teste em [`docs/06-validacao-aws.md`](docs/06-validacao-aws.md))*
- **Escopo Físico:** 1 prédio (bloco departamental), 1 andar, 1 sala principal · **24 pontos Cat6A UTP** (20 dados, 1 voz, 2 CFTV, 1 Wi-Fi) + **Backbone em Fibra Óptica** + **Eletrocalhas/canaletas aparentes**

---

## Arquitetura Macro do Projeto

```mermaid
flowchart LR
  subgraph LAB["Laboratório de Cartografia (24 Pontos Cat6A)"]
    GIS["17 Estações GIS<br/>(QGIS, ArcGIS, Ultrawide)"]
    PROD["3 Pontos Produção<br/>(Plotter, 3D, Braille)"]
    POE["4 Pontos PoE<br/>(1 AP Wi-Fi 7, 1 VoIP, 2 CFTV)"]
  end

  subgraph RACK["Rack Central 16U — Distribuição e Serviço Local"]
    SW_POE["Switch Acesso PoE 2.5G"]
    SW_CORE["Switch Core L2/L3 48P"]
    FW["Roteador / Firewall de Borda"]
    SRV["Servidor Local 2U<br/>Aimeos (Docker Compose)"]
  end

  CORE["Datacenter / Core do Campus<br/>(Backbone Fibra Óptica)"]
  AWS["Piloto de Homologação<br/>AWS EC2 (Aimeos + Caddy HTTPS)"]

  GIS --> SW_CORE
  PROD --> SW_CORE
  POE --> SW_POE
  SW_POE --> SW_CORE
  SW_CORE --> SRV
  SW_CORE --> FW
  FW ===|"Fibra Óptica (DIO)"| CORE
  CORE -.->|"Internet / Avaliação"| AWS
```

---

## Mapa dos Entregáveis Obrigatórios

| Entregável | Documento / Pasta no Repositório | Resumo do Conteúdo |
| :---: | --- | --- |
| **1. Análise de Requisitos** | [`docs/01-requisitos.md`](docs/01-requisitos.md) | Escopo, perfil do cliente (Cartografia Geral, GIS e Cartografia Tátil), justificativa do Aimeos, matriz de 24 pontos e estudo de viabilidade técnica/econômica (AWS vs. On-Premise). |
| **2. Projeto Lógico** | [`docs/03-projeto-logico.md`](docs/03-projeto-logico.md) | Arquitetura em 3 camadas (Core/Distribuição/Acesso), plano de endereçamento IPv4 (VLSM) e IPv6, 7 VLANs isoladas, Matriz de Fluxo e ACLs *Default Deny*, arquitetura Aimeos e governança FCAPS (Stallings). |
| **3. Projeto Físico** | [`docs/04-projeto-fisico.md`](docs/04-projeto-fisico.md) | Planta baixa esquemática com eletrocalhas/canaletas aparentes e fibra óptica, elevação vertical do Rack 16U em escala U, plano de etiquetagem ANSI/TIA-606-C e critérios de certificação Cat6A (ANSI/TIA-568.2-D). |
| **4. BOM e Orçamento** | [`docs/05-orcamento.md`](docs/05-orcamento.md) | Lista de Materiais alinhada ao PNCP / Lei nº 14.133/2021 (**R$ 48.934,00** em infraestrutura de rede e servidor + mão de obra sob consulta), itens complementares e estimativa do piloto AWS Learner Lab. |
| **5. Manual Executivo e Treinamento** | [Landing Page (`GitHub Pages`)](https://arthursoaresn.github.io/lab-redes-turma2-2026-2-repo-ArthurSoaresN/)<br/>[Wiki do Catálogo (`TerraDrop`)](https://github.com/DCOMP-UFS/lab-redes-turma2-2026-2-catalogo/wiki/TerraDrop)<br/>[`landing-page/TerraDrop.md`](landing-page/TerraDrop.md)<br/>[`landing-page/treinamento.md`](landing-page/treinamento.md) | Manual Executivo white-label **`TerraDrop`** publicado na Wiki da turma (sem jargões técnicos e sem citar o nome do software original), roteiros de vídeos de treinamento rápido e Landing Page estática com deploy automatizado via GitHub Actions. |
| **6. IaC e Validação AWS** | [`iac/README.md`](iac/README.md)<br/>[`docs/02-implantacao-aws.md`](docs/02-implantacao-aws.md)<br/>[`docs/06-validacao-aws.md`](docs/06-validacao-aws.md) | Automação Docker Compose multi-contêiner do **Aimeos** (`app`, `web`, `db`, `redis`, `scheduler` + overlay `caddy` HTTPS), roteiro de deploy na EC2 e protocolo de evidências de validação. |

---

## Estrutura do Repositório

```text
.
├── README.md
├── .gitignore
├── docs/
│   ├── 01-requisitos.md
│   ├── 02-implantacao-aws.md
│   ├── 03-projeto-logico.md
│   ├── 04-projeto-fisico.md
│   ├── 05-orcamento.md
│   ├── 06-validacao-aws.md
│   └── demo/
│       └── catalogo-terradrop-exemplo.csv
├── iac/
│   ├── README.md
│   └── aimeos/
│       ├── .env.example
│       ├── Caddyfile
│       ├── Dockerfile
│       ├── compose.https.yaml
│       ├── compose.yaml
│       ├── entrypoint.sh
│       ├── nginx.conf
│       ├── php.ini
│       ├── setup-terradrop.php
│       └── views/
│           ├── base.blade.php
│           └── auth/
│               ├── application-logo.blade.php
│               ├── guest.blade.php
│               └── login.blade.php
└── landing-page/
    ├── TerraDrop.md
    ├── index.html
    ├── styles.css
    ├── treinamento.md
    └── video.mp4
```

---

## Guia Rápido de Implantação do Serviço (Aimeos via Docker Compose)

Para reproduzir o serviço **Aimeos** na instância Ubuntu 24.04 LTS da **AWS EC2** (ou no servidor local do laboratório), execute os comandos abaixo dentro de [`iac/aimeos/`](iac/aimeos/) — consulte os detalhes completos, geração de segredos e habilitação de HTTPS com Caddy em [`docs/02-implantacao-aws.md`](docs/02-implantacao-aws.md):

```bash
cd iac/aimeos
cp .env.example .env
# Preencha APP_KEY, DB_PASSWORD, DB_ROOT_PASSWORD e REDIS_PASSWORD no .env

docker compose config --quiet
docker compose up -d --build --wait --wait-timeout 420
docker compose exec app php artisan aimeos:account --super admin@terradrop.local
```

- **Acesso local / túnel SSH:** `http://localhost:8080` (catálogo) e `http://localhost:8080/admin` (painel administrativo).
- **Publicação HTTPS na AWS EC2:** defina `AIMEOS_HOST` e `APP_URL=https://<AIMEOS_HOST>` no `.env` e suba com:

```bash
docker compose -f compose.yaml -f compose.https.yaml up -d --wait --wait-timeout 300
```
