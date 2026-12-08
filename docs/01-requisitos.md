# Análise de Requisitos e Estudo de Viabilidade

- **Autor / Consultor Técnico:** Arthur Soares Santana
- **Cliente:** Laboratório de Cartografia e Ensino de Geografia — Campus Professor Alberto Carvalho (Profª Leia de Andrade)
- **Software Livre Selecionado:** [Aimeos](https://github.com/aimeos/aimeos) (plataforma open-source em PHP/Laravel com banco de dados relacional)
- **Nome Comercial da Solução (Manual Executivo):** `TerraDrop`
- **Metodologias Aplicadas:** Engenharia de Redes Top-Down (Oppenheimer) e Governança, Segurança e Gerência de Redes (Stallings)

---

## 1. Definição Inicial do Escopo e Principais Objetivos

Este documento estabelece os requisitos de negócio, operacionais e técnicos para a implantação da infraestrutura de rede local (LAN), integração ao backbone óptico institucional e disponibilização de um serviço baseado em Software Livre para o **Laboratório de Cartografia e Ensino de Geografia** do Campus Professor Alberto Carvalho, sob coordenação da **Profª Leia de Andrade**.

O laboratório desenvolve atividades simultâneas de ensino, pesquisa e extensão nas áreas de:

- **Cartografia Geral e Geoprocessamento:** elaboração, edição e análise de mapas digitais em alta resolução e bases geoespaciais utilizando ferramentas como **QGIS** e **ArcGIS**.
- **Cartografia Tátil e Escolar:** produção de materiais didáticos acessíveis para ensino de Geografia, incluindo mapas impressos em grande formato (Plotter), relevos e maquetes em **impressora 3D** e legendas/mapas em **impressora Braille/relevo**.

### Objetivos Principais do Projeto

1. **Estruturar uma rede física de alta largura de banda (até 10 Gbps na LAN):** eliminar gargalos na transferência de arquivos pesados de geoprocessamento (imagens de satélite, ortomosaicos GeoTIFF, camadas vetoriais e modelos 3D) entre as estações de trabalho, os equipamentos de impressão e o servidor local.
2. **Segmentar e proteger o tráfego de rede:** isolar logicamente o servidor de aplicação, os ativos de gerência, as estações de trabalho, os periféricos de impressão crítica, a telefonia IP, o videomonitoramento (CFTV) e o acesso sem fio.
3. **Implantar o portal institucional de acervo e solicitações baseado em Aimeos (`TerraDrop`):** centralizar em uma única plataforma web o catálogo de mapas digitais para download e o fluxo de pedidos sob encomenda de impressões em Plotter e materiais táteis (3D e Braille).
4. **Garantir viabilidade de aquisição pública e validação prévia:** fundamentar a especificação de materiais em descrições técnicas neutras compatíveis com o Portal Nacional de Contratações Públicas (PNCP / Lei nº 14.133/2021) e validar a aplicação em ambiente piloto na nuvem AWS antes da aquisição do hardware local.

---

## 2. Justificativa de Uso do Software Livre (Aimeos)

A plataforma open-source **Aimeos** (licença LGPLv3/MIT no ecossistema Laravel) foi selecionada por oferecer, nativamente em arquitetura modular e de alto desempenho, gestão unificada de catálogo, controle de acesso, entrega de ativos digitais e fluxo completo de pedidos físicos sob demanda.

No contexto do Laboratório de Cartografia e Ensino de Geografia, o Aimeos será implantado como o **Portal Oficial de Acervo Digital e Solicitação de Materiais Cartográficos** (apresentado aos gestores sob a marca comercial exclusiva **`TerraDrop`**), atendendo a dois fluxos complementares:

| Fluxo de Serviço | Tipo de Item no Aimeos | Público Atendido | Aplicação Prática no Laboratório |
| --- | --- | --- | --- |
| **Acervo Digital Cartográfico** | Produto Digital (`download`) com arquivos protegidos e controle de permissão por conta | Professores, alunos e pesquisadores | Catálogo web pesquisável por tema, escala e região para download de mapas em alta resolução (PDF/GeoTIFF), cartas geográficas, camadas Shapefile/GeoPackage e arquivos STL para impressão 3D. |
| **Solicitações de Produção Física** | Produto Físico sob Encomenda (`article` / `select` com atributos customizáveis: formato, escala, papel, relevo/Braille) | Docentes, escolas parceiras e projetos internos | Fluxo organizado de pedidos para plotagem de mapas em grande formato e fabricação de mapas táteis em impressora 3D e impressora Braille/relevo, com fila de produção e acompanhamento de status (recebido, em produção, pronto para retirada, entregue). |

### Vantagens Estratégicas da Adoção do Aimeos

- **Soberania e Privacidade dos Dados:** na implantação definitiva (on-premise), todo o acervo cartográfico, bases GIS inéditas e registros de solicitações permanecem sob guarda do próprio laboratório, sem custos recorrentes de licenciamento por usuário.
- **Unificação Operacional:** substitui envios informais por e-mail, pendrives e planilhas dispersas por um portal auditável com histórico de pedidos, categorização e busca instantânea.
- **Portabilidade via Contêineres:** empacotado em Docker Compose (Infraestrutura como Código), permitindo execução idêntica no ambiente de testes na AWS e no servidor físico local do laboratório.

---

## 3. Escopo Físico e Dimensionamento de Pontos

O levantamento de escopo contempla uma infraestrutura concentrada e planejada para facilitar manutenção e crescimento organizado:

- **Ambiente Físico:** 1 prédio (bloco departamental), 1 andar, 1 sala principal (Laboratório de Cartografia e Ensino de Geografia).
- **Infraestrutura Civil:** instalação de **eletrocalhas e canaletas aparentes** (sobrepostas à parede) para encaminhamento do cabeamento horizontal, reduzindo intervenções de alvenaria, facilitando inspeções técnicas e permitindo expansões futuras.
- **Cabeamento Horizontal (LAN):** **Cat6A UTP** (suporte a 10GBASE-T / até 10 Gbps em canais de até 100 m), dimensionado para tráfego intenso de arquivos GIS e raster de grande porte.
- **Backbone:** **Fibra Óptica** interligando o rack do laboratório ao datacenter / núcleo de rede do campus.

### Matriz de Densidade de Pontos de Rede (~24 Pontos)

| Categoria | Quantidade de Pontos | Finalidade e Equipamentos Conectados | Alimentação PoE |
| --- | :---: | --- | :---: |
| **Dados (Estações GIS e Coordenação)** | 17 | 16 desktops de alto desempenho gráfico/RAM para alunos e pesquisadores + 1 estação da coordenação | Não |
| **Dados (Periféricos de Produção em Rede)** | 3 | 1 Plotter de grande formato, 1 impressora 3D em rede e 1 impressora Braille/relevo em rede | Não |
| **Voz (Telefonia IP)** | 1 | 1 aparelho de Telefone IP para comunicação institucional e suporte do laboratório | Sim (PoE) |
| **CFTV (Segurança Patrimonial)** | 2 | 2 câmeras IP de monitoramento interno/acesso do laboratório | Sim (PoE) |
| **Wi-Fi Corporativo** | 1 | 1 Ponto de Acesso (Access Point) Wi-Fi 7 no teto para cobertura integral da sala | Sim (PoE+) |
| **Total Estruturado** | **24** | **20 pontos de Dados + 1 Voz + 2 CFTV + 1 Wi-Fi** | **4 pontos PoE** |

### Periféricos e Estações da Área de Trabalho

Além dos ativos de rede e do servidor local, a operação do laboratório contempla na área de trabalho:

- Desktops com alto desempenho gráfico e elevada memória RAM para execução simultânea de **QGIS**, **ArcGIS** e softwares de fatiamento 3D;
- Monitores ultrawide para visualização detalhada de cartas topográficas e múltiplas camadas temáticas;
- Plotter de grande formato para impressão cartográfica de precisão;
- Impressora 3D e impressora Braille/relevo voltadas à Cartografia Tátil e Escolar;
- Mesas digitalizadoras para vetorização e desenho cartográfico fino;
- Nobreaks dedicados na área de trabalho para proteger estações críticas e trabalhos longos de impressão 3D/plotagem contra oscilações elétricas (complementares ao NoBreak senoidal 3kVA do rack).

---

## 4. Necessidades do Usuário e da Organização em Comunicação de Dados

Seguindo a metodologia **Top-Down de Oppenheimer**, os requisitos de negócio traduzem-se nos seguintes requisitos técnicos de comunicação de dados:

| Requisito de Negócio | Requisito Técnico de Rede | Métrica / Meta de Engenharia |
| --- | --- | --- |
| Transferência ágil de mapas pesados (GeoTIFF, projetos QGIS/ArcGIS, modelos STL) | Cabeamento Cat6A UTP e Switch Core L2/L3 com uplinks de alta velocidade | Suporte a até 10 Gbps no cabeamento horizontal e baixa latência interna (< 2 ms na LAN) |
| Acesso simultâneo ao catálogo digital e envio de pedidos de impressão | Servidor local conteinerizado (Aimeos + MariaDB + Redis + Nginx/Caddy) | Tempo de resposta das páginas do catálogo < 1 s na rede local e upload suportado até 512 MB por arquivo |
| Proteção de bases cartográficas inéditas e equipamentos caros | Segmentação por VLANs, ACLs stateful, Port Security por MAC e CFTV isolado | Zero acesso direto de estações comuns à VLAN de Gerência, ao banco de dados ou à VLAN de CFTV |
| Qualidade na comunicação institucional | Separação lógica de VoIP com priorização de tráfego (QoS) | Priorização DSCP EF (46) para pacotes de voz, evitando jitter e perda de pacotes durante transferências GIS |
| Cobertura sem fio para notebooks e tablets em aulas práticas | Access Point Wi-Fi 7 (referência de projeto no Omada Design Center) | Cobertura integral sem zonas mortas (mapa de calor validado em planta baixa) |
| Continuidade operacional em quedas de energia | NoBreak senoidal online dupla conversão (3kVA) no rack + backups periódicos | Autonomia mínima de 30 minutos para o rack central e desligamento gracioso do servidor |

---

## 5. Estudo de Viabilidade

### 5.1 Viabilidade Técnica

- **Piloto em Nuvem (AWS EC2):** a pilha do Aimeos (PHP 8.3/Laravel, Nginx, MariaDB 10.11, Redis 7 e Caddy para HTTPS) executa de forma estável em uma única instância virtual Linux (`t3.medium`, 2 vCPUs, 4 GiB de RAM, disco EBS `gp3` de 40 GiB) no ambiente **AWS Academy Learner Lab**. Isso comprova a funcionalidade do serviço e permite homologação junto à coordenação antes de qualquer desembolso com hardware físico.
- **Implantação Local (On-Premise):** o servidor de rack 2U especificado (2x Intel Xeon, 64 GB RAM, SSD NVMe em RAID) oferece folga expressiva para hospedar o Aimeos, grandes volumes de mapas em alta resolução, cache Redis, rotinas de backup e ferramentas de monitoramento (Zabbix/Prometheus), além de suportar futuras expansões do laboratório.
- **Infraestrutura Física:** a adoção de eletrocalhas e canaletas aparentes em um único pavimento e sala única torna a instalação rápida, de baixo impacto estrutural e plenamente viável sem reformas civis complexas.

### 5.2 Viabilidade Econômica e Contratação Pública (PNCP)

- **Redução de Custo de Software (TCO):** o uso de Software Livre (Linux Ubuntu Server, Docker, Aimeos, MariaDB, Redis, Nginx/Caddy) elimina 100% dos custos de licenças proprietárias de e-commerce, sistema operacional de servidor e banco de dados.
- **Orçamentação aderente à Administração Pública:** os componentes de infraestrutura foram estimados com base em referências do **Portal Nacional de Contratações Públicas (PNCP)**, totalizando **R$ 48.934,00** nos equipamentos e materiais de rede/servidor — dentro do teto orçamentário de R$ 50.000,00 (excluindo mão de obra sob consulta e periféricos finalísticos da área de trabalho). Conforme a Lei nº 14.133/2021, todas as especificações de edital utilizam características técnicas neutras, citando modelos apenas como referência de desempenho equivalente ou superior.
- **Mitigação de Risco Financeiro:** a validação prévia na AWS permite testar o fluxo de acervo digital e solicitações táteis por uma fração de custo (usando créditos acadêmicos do Learner Lab) antes de comprometer o investimento de R$ 23.480,00 no servidor físico local.

### 5.3 Viabilidade Operacional e Riscos Identificados

| Risco / Restrição | Impacto | Mitigação Planejada |
| --- | --- | --- |
| Oscilações ou falta de energia elétrica durante operações de banco de dados ou impressão 3D/Plotter | Corrupção de dados ou perda de trabalhos em andamento | NoBreak senoidal 3kVA dupla conversão no rack + nobreaks dedicados nas estações/impressoras críticas + backup automatizado |
| Alteração de IPv4 público ao reiniciar instância no AWS Academy Learner Lab | Indisponibilidade temporária do link de demonstração | Uso de Caddy com reemissão automática de TLS por IP/domínio e procedimento documentado em [`02-implantacao-aws.md`](02-implantacao-aws.md) |
| Divergência de metragem real ou pontos de passagem na sala física | Ajuste na quantidade de canaletas e cabos Cat6A | Vistoria técnica presencial pré-obra para validação da planta "as-built" e reserva técnica de 2 caixas de 305 m (610 m totais) |
| Crescimento do volume de mapas de alta resolução | Saturação de disco no servidor local | Armazenamento em SSD NVMe com RAID, política de versionamento/retenção e espaço vago no Rack 16U (`U03`/`U06`) para futuro NAS dedicado |

---

## 6. Critérios de Aceitação do Projeto

1. **Validação Funcional do Serviço (Piloto AWS):** Aimeos acessível via HTTPS, com catálogo demonstrativo contendo produtos digitais (mapas/bases GIS para download) e produtos físicos sob encomenda (impressão Plotter, 3D e Braille), além de autenticação administrativa e fluxo completo de pedido.
2. **Validação de Infraestrutura como Código:** reconstrução idêntica do ambiente Aimeos a partir da pasta [`/iac/aimeos`](../iac/aimeos/) usando Docker Compose, sem exposição pública das portas de banco de dados (`3306`) e Redis (`6379`).
3. **Conformidade de Engenharia:** aprovação do Projeto Lógico ([`03-projeto-logico.md`](03-projeto-logico.md)), Projeto Físico ([`04-projeto-fisico.md`](04-projeto-fisico.md)), Orçamento/BOM ([`05-orcamento.md`](05-orcamento.md)) e Manual Executivo ([`../landing-page/TerraDrop.md`](../landing-page/TerraDrop.md) / [Wiki do Catálogo](https://github.com/DCOMP-UFS/lab-redes-turma2-2026-2-catalogo/wiki/TerraDrop)).
