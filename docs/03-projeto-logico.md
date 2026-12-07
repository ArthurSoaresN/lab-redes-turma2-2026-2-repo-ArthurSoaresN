# Projeto Lógico da Rede (Logical Design Document)

- **Metodologia de Arquitetura:** Top-Down Network Design (Priscilla Oppenheimer)
- **Metodologia de Segurança e Gerência:** Governança, Segurança e Modelo FCAPS (William Stallings)
- **Escopo:** 1 prédio (bloco departamental), 1 andar, 1 sala principal — Laboratório de Cartografia e Ensino de Geografia (Campus Professor Alberto Carvalho)
- **Capacidade Lógica:** 24 pontos estruturados (20 dados, 1 voz, 2 CFTV, 1 Wi-Fi) + Servidor Local Aimeos + Gerência de Ativos

---

## 1. Diagrama de Arquitetura em Três Camadas

A topologia segue o modelo hierárquico de três camadas (**Core**, **Distribuição** e **Acesso**), assegurando isolamento de domínios de broadcast, roteamento controlado entre sub-redes e alta largura de banda para a manipulação de mapas digitais e bases GIS.

```mermaid
flowchart TB
  subgraph CORE["Camada Core (Núcleo Institucional)"]
    INT["Internet / Rede RNP"]
    UFS_CORE["Core Institucional — Datacenter do Campus"]
    INT --- UFS_CORE
  end

  subgraph DIST["Camada de Distribuição e Borda (Rack 16U do Laboratório)"]
    FW["Roteador / Firewall de Borda Stateful<br/>(Gateway Inter-VLAN, ACLs, NAT/QoS)"]
    SW_CORE["Switch Core L2/L3 — 48 Portas<br/>(Agregação 10G / Trunk 802.1Q)"]
    SRV["VLAN 20 — Servidor Local Aimeos<br/>(Linux Ubuntu + Docker: Nginx/Caddy, PHP 8.3, MariaDB, Redis)"]
    MGMT["VLAN 10 — Gerência de Ativos<br/>(SSH, SNMPv3, Syslog, Zabbix/Prometheus)"]

    UFS_CORE ===|"Backbone Fibra Óptica (DIO)"| FW
    FW ===|"Trunk 802.1Q"| SW_CORE
    SW_CORE ---|"Cat6A / 10GBASE-T"| SRV
    SW_CORE ---|"Acesso Restrito"| MGMT
  end

  subgraph ACCESS["Camada de Acesso (Sala do Laboratório — 24 Pontos Cat6A)"]
    SW_POE["Switch de Acesso PoE 2.5G<br/>(Alimentação PoE/PoE+)"]
    SW_CORE ===|"Uplink Trunk 802.1Q"| SW_POE

    GIS["VLAN 30 — Dados / Estações GIS<br/>17 Desktops (QGIS, ArcGIS, Monitores Ultrawide)<br/>Cabeamento Cat6A direto no Switch L2/L3"]
    PER["VLAN 35 — Produção Cartográfica<br/>3 Pontos: Plotter, Impressora 3D, Impressora Braille<br/>Cabeamento Cat6A direto no Switch L2/L3"]
    VOIP["VLAN 40 — Voz<br/>1 Telefone IP (PoE)"]
    CFTV["VLAN 50 — Segurança<br/>2 Câmeras IP CFTV (PoE)"]
    WIFI["VLAN 60 — Wi-Fi Acadêmico<br/>1 Access Point Wi-Fi 7 (PoE+)"]

    SW_CORE ---|"17 pts Cat6A"| GIS
    SW_CORE ---|"3 pts Cat6A"| PER
    SW_POE ---|"1 pt Cat6A PoE"| VOIP
    SW_POE ---|"2 pts Cat6A PoE"| CFTV
    SW_POE ---|"1 pt Cat6A PoE+"| WIFI
  end
```

### Papel de Cada Camada

1. **Core (Núcleo):** representado pelo datacenter do Campus Professor Alberto Carvalho, conectado ao laboratório por **backbone em Fibra Óptica**, fornecendo conectividade à intranet institucional e à Internet (RNP).
2. **Distribuição:** composta pelo **Roteador/Firewall de Borda** (aplicação de políticas de segurança, ACLs entre VLANs e QoS) e pelo **Switch Core L2/L3 de 48 portas**, que agrega o servidor local do Aimeos, a VLAN de gerência e o uplink em trunk `802.1Q` para o Switch de Acesso PoE.
3. **Acesso:** entrega conectividade **Cat6A (até 10 Gbps)** diretamente às 17 estações GIS e aos 3 periféricos de produção cartográfica (Plotter, impressora 3D e impressora Braille), além de conectividade **Multi-Gigabit PoE 2.5G** para o Access Point Wi-Fi 7, o telefone IP e as duas câmeras CFTV.

---

## 2. Plano de Endereçamento IP (IPv4 VLSM e IPv6) e Alocação de VLANs

Para evitar desperdício de endereços e impor isolamento rigoroso entre perfis de tráfego, o bloco privado proposto `10.27.40.0/24` (coerente com a convenção observada na rede de laboratório `10.27.x.x`, sujeito à homologação junto ao IPAM institucional da UFS) foi particionado via **VLSM sem sobreposição**. Em IPv6, adotam-se prefixos de documentação RFC 3849 (`2001:db8:27:<vlan>::/64`), a serem substituídos pelos prefixos delegados na implantação definitiva.

> Em todas as sub-redes IPv4, o **primeiro IP utilizável** atua como *Default Gateway* (interface SVI/subinterface no Roteador/Firewall de Borda).

| VLAN ID | Nome da VLAN | Sub-rede IPv4 (CIDR) | Gateway IPv4 | Faixa de Hosts Úteis | Prefixo IPv6 (Exemplo) | Alocação e Política de Endereçamento |
| :---: | --- | --- | --- | --- | --- | --- |
| **10** | `MGMT-ATIVOS` | `10.27.40.0/28` | `10.27.40.1` | `.2` – `.14` (14 hosts) | `2001:db8:27:10::/64` | **Estático:** Switch Core `.2`, Switch PoE `.3`, AP Wi-Fi `.4`, Interface Gerência Servidor `.5`, NoBreak SNMP `.6`, Estação de TI `.10` |
| **20** | `SRV-AIMEOS` | `10.27.40.16/28` | `10.27.40.17` | `.18` – `.30` (14 hosts) | `2001:db8:27:20::/64` | **Estático (DMZ Local):** Servidor Aimeos/Docker `.18`, Destino de Backup/Storage futuro `.19`, Monitoramento `.20` |
| **35** | `PROD-CART` | `10.27.40.32/28` | `10.27.40.33` | `.34` – `.46` (14 hosts) | `2001:db8:27:35::/64` | **Estático (Reserva MAC):** Plotter Grande Formato `.34`, Impressora 3D `.35`, Impressora Braille/Relevo `.36` (+ margem de 10 equipamentos) |
| **40** | `VOZ-VOIP` | `10.27.40.48/29` | `10.27.40.49` | `.50` – `.54` (6 hosts) | `2001:db8:27:40::/64` | **DHCP Reservado (Voice VLAN):** Telefone IP `.50` (+ expansão até 5 ramais); QoS DSCP EF (46) |
| **50** | `SEG-CFTV` | `10.27.40.56/29` | `10.27.40.57` | `.58` – `.62` (6 hosts) | `2001:db8:27:50::/64` | **Estático (Isolada):** Câmera CFTV 01 `.58`, Câmera CFTV 02 `.59`; **sem saída para Internet** |
| **30** | `USR-GIS` | `10.27.40.64/26` | `10.27.40.65` | `.66` – `.126` (62 hosts) | `2001:db8:27:30::/64` | **DHCP com Reserva por MAC:** Coordenação `.66`, Estações GIS 01–16 (`.67` – `.82`), pool de expansão `.83` – `.126` |
| **60** | `WIFI-LAB` | `10.27.40.128/25` | `10.27.40.129` | `.130` – `.254` (125 hosts) | `2001:db8:27:60::/64` | **DHCP Dinâmico (WPA3-Enterprise/PSK):** notebooks, tablets e smartphones de alunos e professores em aula |

### Integração de Controle por Endereço Físico (MAC)

Nas estações Linux/Windows do laboratório, o inventário de identificadores de rede (`ip a`, `hostname` e `/etc/machine-id` nas estações Linux) fundamenta as **reservas estáticas de DHCP por MAC Address** e o recurso de **Port Security** nas portas de acesso dos switches, prevenindo conexões não autorizadas de equipamentos externos nas tomadas cabeadas reservadas à pesquisa cartográfica.

---

## 3. Matriz de Fluxo de Tráfego e Regras de Firewall (ACLs)

A política do Firewall de Borda adota o princípio de **privilégio mínimo e negação por padrão (*Default Deny*)**: todo tráfego inter-VLAN não explicitamente autorizado abaixo é descartado e registrado em log. Conexões de retorno (*Established/Related*) são permitidas pelo mecanismo *stateful*.

| Regra | Origem | Destino | Protocolo / Porta | Ação | Finalidade Técnica |
| :---: | --- | --- | --- | :---: | --- |
| **ACL-01** | `VLAN 30 (USR-GIS)`, `VLAN 60 (WIFI-LAB)` | `VLAN 20 (10.27.40.18)` | `TCP 443`, `TCP 80` (redirect) | **ALLOW** | Acesso HTTPS ao portal Aimeos (`CartoAcervo`) para catálogo digital e solicitações físicas |
| **ACL-02** | `VLAN 30 (USR-GIS)` | `VLAN 35 (PROD-CART)` | `TCP 9100`, `TCP 631`, `TCP 443` | **ALLOW** | Envio de mapas/arquivos das estações GIS para Plotter, Impressora 3D e Impressora Braille |
| **ACL-03** | `VLAN 60 (WIFI-LAB)` | `VLAN 35 (PROD-CART)` | `ANY` | **DENY** | Impede impressões não autorizadas na Plotter, 3D ou Braille a partir de dispositivos móveis |
| **ACL-04** | `VLAN 40 (VOZ-VOIP)` | Servidor PBX/SIP Institucional | `UDP/TCP 5060–5061`, `UDP 10000–20000` | **ALLOW** | Sinalização SIP e mídia de voz RTP com marcação QoS DSCP EF (46) |
| **ACL-05** | `VLAN 50 (SEG-CFTV)` | NVR / Central de Monitoramento do Campus | `TCP 554 (RTSP)`, `TCP 443/8000` | **ALLOW** | Transmissão de fluxo de vídeo das 2 câmeras IP exclusivamente para o gravador autorizado |
| **ACL-06** | `VLAN 50 (SEG-CFTV)` | `Internet / Qualquer outra VLAN` | `ANY` | **DENY** | Isolamento estrito de câmeras IP contra acessos externos e movimentação lateral |
| **ACL-07** | `VLAN 10 (Estação TI .10)` | `VLAN 10 (Ativos)` e `VLAN 20 (Servidor .18)` | `TCP 22 (SSH)`, `TCP 443`, `UDP 161 (SNMPv3)` | **ALLOW** | Administração segura por chave SSH, painéis HTTPS e coleta SNMPv3 autenticada |
| **ACL-08** | `VLAN 10`, `VLAN 20` | Servidor Syslog / Monitoramento | `TCP 6514 (Syslog/TLS)`, `TCP 10050–10051` | **ALLOW** | Auditoria centralizada de eventos e métricas de disponibilidade (FCAPS) |
| **ACL-09** | `Todas as VLANs (exceto CFTV)` | DNS e NTP Institucionais | `UDP/TCP 53`, `UDP 123` | **ALLOW** | Resolução de nomes interna/externa e sincronização horária para logs e TLS |
| **ACL-10** | `VLANs 30, 40, 60` | DHCP Relay / Servidor DHCP | `UDP 67–68`, `UDP 546–547` | **ALLOW** | Atribuição automática de endereços IPv4 e IPv6 |
| **ACL-11** | `VLAN 30`, `VLAN 60` | Internet (HTTP/HTTPS/Bases GIS) | `TCP 443`, `TCP 80` | **ALLOW** | Consulta a portais cartográficos (IBGE, INPE, OpenStreetMap, QGIS plugins) |
| **ACL-12** | `VLAN 20 (Servidor .18)` | Repositórios oficiais (`deb.debian.org`, Docker Hub, Let's Encrypt) | `TCP 443` | **ALLOW** | Atualizações de segurança e renovação de certificados TLS |
| **ACL-13** | `VLAN 20 (Servidor .18)` | Destino de Backup Institucional (`.19` ou campus) | `TCP 22 (SFTP/Borg/Rsync)` | **ALLOW** | Transferência criptografada de backups noturnos do banco e do acervo cartográfico |
| **ACL-14** | `ANY` | `VLAN 10 (MGMT)` | `ANY` | **DENY** | Bloqueio total de acesso de usuários comuns à rede de gerência de ativos |
| **ACL-99** | `ANY` | `ANY` | `ANY` | **DENY + LOG** | Negação implícita final (política *Default Deny*) com registro em log |

---

## 4. Arquitetura do Serviço de Software Livre (Aimeos)

O ecossistema Open Source roda sobre **Ubuntu Server 24.04 LTS** com **Docker Engine + Docker Compose v2**, separando os contêineres em duas redes virtuais isoladas (`web` para tráfego HTTP/HTTPS e `backend` configurada com `internal: true` para dados e cache).

```mermaid
flowchart LR
  USER["Navegador<br/>(Estações GIS / Wi-Fi / Avaliador AWS)"] -->|"HTTPS :443"| CADDY["Caddy 2<br/>(Terminação TLS / Let's Encrypt)"]

  subgraph DOCKER_WEB["Rede Docker: web"]
    CADDY -->|"HTTP :80"| NGINX["Nginx 1.27 Alpine<br/>(Arquivos Estáticos + Proxy FastCGI<br/>Upload até 512 MB)"]
    NGINX -->|"FastCGI :9000"| APP["Aimeos + Laravel<br/>(PHP 8.3-FPM + GD/Intl/Zip/OPcache)"]
  end

  subgraph DOCKER_BACK["Rede Docker: backend (internal: true — sem acesso externo)"]
    APP -->|"TCP :3306"| DB["MariaDB 10.11 LTS<br/>(InnoDB / utf8mb4_unicode_ci)"]
    APP -->|"TCP :6379"| REDIS["Redis 7 Alpine<br/>(Cache de Catálogo e Sessões)"]
    SCHED["Aimeos Scheduler<br/>(php artisan aimeos:jobs)"] -->|"TCP :3306"| DB
    SCHED -->|"TCP :6379"| REDIS
  end

  subgraph VOLUMES["Persistência (SSD NVMe RAID local / EBS gp3 na AWS)"]
    V1[("mariadb-data")]
    V2[("aimeos-media<br/>/public/aimeos")]
    V3[("aimeos-storage<br/>/storage (Downloads Seguros)")]
    V4[("redis-data")]
  end

  DB --- V1
  NGINX --- V2
  APP --- V2
  APP --- V3
  REDIS --- V4
```

### Componentes do Ecossistema Open Source

| Camada | Tecnologia Open Source | Função na Arquitetura |
| --- | --- | --- |
| **Sistema Operacional** | Ubuntu Server 24.04 LTS | Base estável com suporte de longo prazo, hardening SSH e UFW/nftables |
| **Orquestração** | Docker Engine + Docker Compose v2 | Padronização IaC entre piloto AWS e servidor físico local |
| **Terminação TLS** | Caddy 2 (`compose.https.yaml`) | Emissão e renovação automática de certificados HTTPS (TLS 1.2/1.3) |
| **Servidor Web / Proxy** | Nginx 1.27 Alpine | Entrega rápida de assets e encaminhamento FastCGI com suporte a uploads de até 512 MB (mapas e arquivos STL) |
| **Aplicação Principal** | Aimeos sobre Laravel (PHP 8.3-FPM) | Portal de catálogo digital (`download`) e gestão de solicitações físicas (Plotter, 3D, Braille) com painel `/admin` |
| **Processamento Assíncrono** | Container `scheduler` (`aimeos:jobs`) | Execução periódica de tarefas de fila, atualização de índice de busca, notificações e limpeza de sessões |
| **Banco de Dados** | MariaDB 10.11 LTS (InnoDB) | Persistência transacional de catálogo, pedidos, clientes e permissões de download (isolado na rede `backend`) |
| **Cache e Sessões** | Redis 7 Alpine | Aceleração de consultas do catálogo cartográfico e gerenciamento de sessões |
| **Monitoramento (Local)** | Zabbix ou Prometheus + Grafana | Coleta SNMPv3 dos switches/AP/UPS, métricas de CPU/RAM/disco do servidor e disponibilidade HTTP do Aimeos |

---

## 5. Governança, Segurança e Gerência (Modelo FCAPS — Stallings)

Alinhando o projeto às práticas de governança de redes descritas por **William Stallings**, definem-se os cinco pilares operacionais:

1. **Gerência de Falhas (*Fault Management*):** monitoramento ativo via ICMP/SNMPv3 dos switches, AP, roteador, NoBreak e contêineres Docker (`healthchecks` configurados em todos os serviços), com alertas em caso de queda de link óptico, falha de energia ou indisponibilidade do portal.
2. **Gerência de Configuração (*Configuration Management*):** toda a configuração do serviço web é versionada como **Infraestrutura como Código (IaC)** neste repositório Git; configurações dos ativos de rede (VLANs, ACLs, trunks) são submetidas a backup após cada mudança aprovada.
3. **Gerência de Contabilização (*Accounting Management*):** o próprio Aimeos mantém histórico rastreável de downloads de mapas digitais e de solicitações físicas por usuário, disciplina ou projeto, gerando indicadores quantitativos para prestação de contas do laboratório.
4. **Gerência de Desempenho (*Performance Management*):** acompanhamento de utilização de banda nos uplinks 10G/2.5G, latência de entrega do acervo digital, consumo de disco NVMe (crescimento dos mapas) e priorização QoS para o ramal VoIP.
5. **Gerência de Segurança (*Security Management*):**
   - Segregação de tráfego por VLANs e firewall *Default Deny*;
   - Acesso administrativo exclusivamente via VLAN 10, com autenticação SSH por chave pública (desabilitando login root por senha);
   - Criptografia em trânsito (HTTPS/TLS no portal web; SFTP/SSH em backups; SNMPv3 autenticado e cifrado);
   - Controle de acesso por papéis (**RBAC**) no Aimeos (`--super`, `--admin`, `--editor` e contas de solicitantes);
   - Isolamento completo do MariaDB e do Redis em rede interna Docker (`internal: true`), impedindo qualquer exposição direta à rede do campus ou à Internet.
