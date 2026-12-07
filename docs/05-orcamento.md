# BOM (Bill of Materials) e Orçamento Estimado

- **Cliente:** Laboratório de Cartografia e Ensino de Geografia (Campus Professor Alberto Carvalho)
- **Responsável Técnico:** Arthur Soares Santana
- **Base de Referência de Preços:** Pesquisas realizadas no **Portal Nacional de Contratações Públicas (PNCP)** e estimativas de mercado para planejamento orçamentário acadêmico (em Reais — R$).

> **Diretriz para Compras Públicas (Lei nº 14.133/2021 / PNCP):** em processos licitatórios da Administração Pública Federal, a contratação ocorre por **especificação técnica objetiva e neutra**, não por marca exclusiva. Eventuais modelos citados abaixo (como `S7500-48Y8C`, `Fusion 2.5G PoE` e `EAP773`, utilizados na modelagem do *Omada Design Center*) figuram exclusivamente como **referência técnica de desempenho mínimo equivalente ou superior**.

---

## 1. BOM Principal — Infraestrutura de Rede e Servidor Local (Aimeos / GIS)

Os 10 itens abaixo consolidam a lista oficial de materiais de infraestrutura de rede e servidor dimensionada para os **24 pontos Cat6A** (20 dados, 1 voz, 2 CFTV, 1 Wi-Fi) e hospedagem local da plataforma **Aimeos** (`CartoAcervo`):

| Item | Descrição Técnica | Qtd | Valor Unitário Estimado (R$) | Valor Total Estimado (R$) |
| :---: | :--- | :---: | ---: | ---: |
| **01** | Servidor de Rack 2U (Mínimo: 2x Intel Xeon, 64 GB RAM, SSD NVMe em RAID) para hospedagem de bases GIS e contêineres Aimeos | 01 | R$ 25.000,00 | R$ 25.000,00 |
| **02** | Switch Core L2/L3 Gerenciável de Alta Capacidade, 48 Portas (Ref. técnica equivalente ou superior: `S7500-48Y8C`) | 01 | R$ 8.000,00 | R$ 8.000,00 |
| **03** | Switch de Acesso Gerenciável PoE 2.5G para alimentação do Access Point Wi-Fi, Telefone IP e Câmeras CFTV (Ref. técnica equivalente ou superior: `Fusion 2.5G PoE`) | 01 | R$ 1.850,00 | R$ 1.850,00 |
| **04** | Ponto de Acesso Sem Fio (Access Point) Wi-Fi 7 corporativo com suporte a PoE+ (Ref. técnica equivalente ou superior: `EAP773`) | 01 | R$ 2.769,00 | R$ 2.769,00 |
| **05** | Roteador / Firewall Corporativo de Borda Dedicado (com suporte a VLAN 802.1Q, ACLs stateful e QoS) | 01 | R$ 4.000,00 | R$ 4.000,00 |
| **06** | NoBreak (UPS) Senoidal Online Dupla Conversão (Rack 2U, 3kVA) com autonomia mínima de 30 minutos | 01 | R$ 6.000,00 | R$ 6.000,00 |
| **07** | Caixa de Cabo de Rede Cat6A UTP (305 metros) — total de 610 m para 24 pontos + margem técnica | 02 | R$ 1.200,00 | R$ 2.400,00 |
| **08** | Patch Panel Cat6A de 24 portas (padrão Rack 19") | 02 | R$ 450,00 | R$ 900,00 |
| **09** | Conectores RJ-45 Cat6A, Patch Cords Cat6A de 1,5 m a 2 m e material de infraestrutura (eletrocalhas/canaletas aparentes e fixações) | 1 Lote | R$ 1.500,00 | R$ 1.500,00 |
| **10** | Mão de obra de Instalação, Lançamento de Cabos, Configuração de Ativos e Certificação de 24 Pontos Cat6A | 1 Lote | Sob Consulta | Sob Consulta |
| | **Subtotal Estimado de Equipamentos e Materiais (Itens 01 a 09)** | | | **R$ 52.419,00** |

### Notas de Dimensionamento da BOM Principal

- **Justificativa das 2 Caixas de Cabo Cat6A (610 m):** para 24 pontos em uma única sala com estimativa conservadora de 20 m por enlace permanente (480 m), 2 caixas asseguram sobra técnica (~27%) para organização vertical/horizontal no rack e eventuais remanejamentos sem emendas.
- **Justificativa dos 2 Patch Panels Cat6A de 24 Portas (48 portas):** separa fisicamente o Patch Panel 01 (20 pontos de Dados/GIS/Produção) do Patch Panel 02 (4 pontos PoE de Voz/CFTV/Wi-Fi), garantindo 50% de reserva estrutural para expansão futura.
- **Software Livre (Custo de Licenciamento = R$ 0,00):** Ubuntu Server, Docker, Nginx, Caddy, PHP/Laravel, Aimeos, MariaDB, Redis e Zabbix/Prometheus não geram despesas de licença anual.

---

## 2. Itens Complementares para Verificação na Vistoria e Cotação Final

Dependendo do que já estiver disponível no patrimônio do bloco departamental ou incluído em contratos institucionais vigentes da UFS, os itens abaixo devem ser conferidos antes da emissão das ordens de compra:

| Grupo | Componentes | Finalidade | Observação Orçamentária |
| --- | --- | --- | --- |
| **Gabinete e Acessórios do Rack** | Rack fechado 19" 16U com kit exaustão, PDU 8 tomadas, 3 guias de cabo 1U e organizadores laterais | Acondicionamento físico e térmico conforme [`04-projeto-fisico.md`](04-projeto-fisico.md) | Verificar disponibilidade em estoque institucional ou incluir em ata de mobiliário técnico |
| **Backbone Óptico** | DIO 1U com bandeja de fusão, cordões ópticos e par de transceptores SFP+ compatíveis com o Core do campus | Interligação em fibra óptica até o datacenter do campus | Validar padrão da fibra existente no bloco (monomodo OS2 ou multimodo OM3/OM4) junto à STI/UFS |
| **Telefonia e CFTV** | 1 Telefone IP PoE e 2 Câmeras IP PoE | Atendimento aos pontos `LAB-V01`, `LAB-C01` e `LAB-C02` | Normalmente providos via contratos corporativos de telefonia e segurança patrimonial do campus |
| **Periféricos da Área de Trabalho** | 17 Desktops de alto desempenho gráfico/RAM, monitores ultrawide, 1 Plotter de grande formato, 1 impressora 3D, 1 impressora Braille/relevo, mesas digitalizadoras e nobreaks locais | Atividades finalísticas de Cartografia Geral, GIS (QGIS/ArcGIS) e Cartografia Tátil | Escopo finalístico do laboratório (orçamento de equipamentos de pesquisa/ensino separado da infraestrutura de TI/rede) |

---

## 3. Estimativa de Custos do Ambiente Piloto (AWS Academy Learner Lab)

Para validar o portal **Aimeos (`CartoAcervo`)** com a coordenação do laboratório antes da aquisição do servidor local de R$ 25.000,00, o piloto executa em nuvem AWS sob os créditos acadêmicos da disciplina:

| Recurso AWS (`us-east-1`) | Especificação | Custo Estimado sob Demanda | Observação |
| --- | --- | --- | --- |
| **Instância EC2** | `t3.medium` (2 vCPUs, 4 GiB RAM, Ubuntu 24.04) | ~US$ 0,0416 / hora | Cobrada apenas enquanto a instância estiver em execução (`running`) |
| **IPv4 Público** | 1 endereço IPv4 público associado | ~US$ 0,005 / hora | Cobrado enquanto alocado à instância ativa |
| **Volume EBS** | 40 GiB `gp3` (SO + Docker + Banco + Acervo Demo) | ~US$ 3,20 / mês integral | Cobrado continuamente enquanto o volume existir, mesmo com a EC2 parada |
| **Total Estimado (Piloto Acadêmico)** | ~40 horas/mês de testes e demonstrações | **~US$ 5,06 / mês** | Coberto integralmente pelos créditos do **AWS Academy Learner Lab** |

> **Recomendação de Governança Financeira (FinOps):** desligue (`Stop`) a instância EC2 ao concluir as sessões de teste e apresentação para economizar créditos do laboratório mantendo o volume EBS intacto.
