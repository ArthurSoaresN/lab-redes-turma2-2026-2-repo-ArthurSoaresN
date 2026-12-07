# Projeto Físico da Infraestrutura (Physical Design Document)

- **Escopo Físico:** 1 prédio (bloco departamental), 1 andar, 1 sala principal — Laboratório de Cartografia e Ensino de Geografia (Campus Professor Alberto Carvalho)
- **Normas de Referência:** ANSI/TIA-568.2-D (Cabeamento Balanceado Cat6A), ANSI/TIA-569-E (Infraestrutura de Caminhos e Espaços), ANSI/TIA-606-C (Administração e Identificação) e ABNT NBR 14565
- **Ferramenta de Planejamento Físico Utilizada na Disciplina:** Omada Design Center (importação de planta baixa em escala métrica, simulação de cobertura Wi-Fi / mapa de calor com AP corporativo Wi-Fi 7 e dimensionamento de lançamentos)

---

## 1. Planta Baixa Esquemática de Infraestrutura e Lançamento de Cabos

A infraestrutura civil adota **eletrocalhas metálicas e canaletas aparentes (sobrepostas à parede)** partindo do **Rack Central 16U** posicionado em área técnica de acesso controlado dentro do laboratório. Essa abordagem evita rasgos em alvenaria, facilita manutenção preventiva e permite adição rápida de novos pontos de dados.

- **Backbone:** cabo de **Fibra Óptica** chegando do datacenter do campus por eletroduto dedicado até o **DIO (Distribuidor Interno Óptico)** instalado no Rack 16U.
- **Cabeamento Horizontal:** **24 pontos Cat6A UTP** distribuídos em dois conjuntos lógicos de terminação (Patch Panel 01 para os 20 pontos de dados/impressão; Patch Panel 02 para os 4 pontos PoE de voz, CFTV e Wi-Fi).
- **Separação Elétrica:** os circuitos de energia elétrica das bancadas, plotter e impressoras percorrem canaletas ou compartimentos fisicamente separados do cabeamento de dados Cat6A, prevenindo interferência eletromagnética (EMI).

```mermaid
flowchart LR
  DC["Datacenter / Core do Campus"] ===|"Backbone Fibra Óptica<br/>(Eletroduto dedicado)"| RACK["Rack Central 19&quot; — 16U<br/>(Área Técnica do Laboratório)"]

  RACK -->|"Eletrocalha Aparente<br/>Parede Norte / Bancadas A e B<br/>(Cat6A UTP)"| B1["Bancadas de Pesquisa GIS<br/>16 Estações Desktop + Monitores Ultrawide<br/>+ Mesas Digitalizadoras<br/>(Pontos LAB-D01 a LAB-D16)"]

  RACK -->|"Canaleta Aparente<br/>Parede Leste<br/>(Cat6A UTP)"| COORD["Mesa da Coordenação<br/>1 Desktop + 1 Telefone IP (PoE)<br/>(Pontos LAB-D17 e LAB-V01)"]

  RACK -->|"Eletrocalha Aparente<br/>Parede Sul — Zona de Produção<br/>(Cat6A UTP)"| PROD["Estação de Plotagem e Cartografia Tátil<br/>1 Plotter Grande Formato (LAB-P01)<br/>1 Impressora 3D (LAB-P02)<br/>1 Impressora Braille/Relevo (LAB-P03)"]

  RACK -->|"Eletroduto Aparente de Teto<br/>Centro da Sala<br/>(Cat6A UTP PoE+)"| AP["Access Point Wi-Fi 7<br/>(Ponto LAB-W01 — Cobertura Total)"]

  RACK -->|"Eletroduto Aparente Alto<br/>Cantos de Entrada e Fundo<br/>(Cat6A UTP PoE)"| CAM["Monitoramento CFTV<br/>2 Câmeras IP<br/>(Pontos LAB-C01 e LAB-C02)"]
```

### Resumo de Distribuição Física dos 24 Pontos

| Grupo de Pontos | Qtd | Categoria do Cabo | Origem no Rack 16U | Infraestrutura de Encaminhamento |
| --- | :---: | --- | --- | --- |
| Estações de Trabalho GIS (Alunos/Pesquisadores) | 16 | Cat6A UTP | Patch Panel 01 (Portas 01–16) → Switch Core L2/L3 | Eletrocalhas e canaletas aparentes nas paredes/bancadas |
| Estação da Coordenação (Profª Responsável) | 1 | Cat6A UTP | Patch Panel 01 (Porta 17) → Switch Core L2/L3 | Canaleta aparente na parede lateral |
| Periféricos de Produção (Plotter, 3D, Braille) | 3 | Cat6A UTP | Patch Panel 01 (Portas 18–20) → Switch Core L2/L3 | Eletrocalha aparente dedicada à zona de produção |
| Telefone IP (Voz) | 1 | Cat6A UTP (PoE) | Patch Panel 02 (Porta 01) → Switch Acesso PoE 2.5G | Canaleta aparente até mesa da coordenação |
| Câmeras IP (CFTV) | 2 | Cat6A UTP (PoE) | Patch Panel 02 (Portas 02–03) → Switch Acesso PoE 2.5G | Eletroduto aparente superior nos cantos da sala |
| Access Point Wi-Fi 7 (Teto) | 1 | Cat6A UTP (PoE+) | Patch Panel 02 (Porta 04) → Switch Acesso PoE 2.5G | Eletroduto aparente de teto no centro geométrico da sala |
| **Total Instalado / Capacidade dos Painéis** | **24 / 48** | **100% Cat6A UTP** | **2× Patch Panels Cat6A 24 portas (50% reserva)** | **100% aparente de fácil manutenção** |

> **Observação de Comprimento de Enlace:** todos os lances horizontais em sala única mantêm-se muito abaixo do limite normativo de **90 metros para enlace permanente** (e **100 metros para canal completo**, somando patch cords de 1,5 m a 2 m no rack e na área de trabalho). As **2 caixas de 305 m (610 m totais)** previstas na BOM atendem aos 24 pontos (média estimada de ~20 m por ponto = 480 m) com folga superior a 25% para folgas técnicas no rack e futuras expansões.

---

## 2. Layout e Diagrama de Ocupação do Rack Central (19" — 16U)

O rack fechado de piso/parede padrão 19" com altura de **16U** concentra todos os ativos de rede, terminações de cabeamento estruturado e fibra óptica, servidor local da plataforma **Aimeos** e proteção elétrica. Os equipamentos mais pesados (NoBreak 3kVA e Servidor 2U) ficam posicionados na base para estabilidade mecânica e melhor fluxo térmico ascendente em direção ao sistema de exaustão no teto.

```
============================================================================
                   SISTEMA DE EXAUSTÃO (TETO DO RACK 16U)
============================================================================
[U16] [==================== CALHA DE TOMADAS (PDU) 8T =====================]
[U15] [=================== ROTEADOR / FIREWALL DE BORDA ===================]
[U14] [-------------------- GUIA DE CABO HORIZONTAL 1U --------------------]
[U13] [============ SWITCH CORE L2/L3 (48 Portas / Ref. S7500) ============]
[U12] [=========== PATCH PANEL 01 (CAT6A 24P - DADOS/GIS/PROD) ============]
[U11] [-------------------- GUIA DE CABO HORIZONTAL 1U --------------------]
[U10] [=========== SWITCH DE ACESSO PoE 2.5G (Ref. Fusion PoE) ============]
[U09] [=========== PATCH PANEL 02 (CAT6A 24P - Wi-Fi/VoIP/CFTV) ===========]
[U08] [-------------------- GUIA DE CABO HORIZONTAL 1U --------------------]
[U07] [=========== DIO (DISTRIBUIDOR INTERNO ÓPTICO - BACKBONE) ===========]
[U06] [====================== ESPAÇO VAGO / RESERVA =======================]
[U05] [      SERVIDOR DE APLICAÇÃO 2U (LINUX / DOCKER - AIMEOS / GIS)      ] (2U)
[U04] [____________________________________________________________________]
[U03] [====================== ESPAÇO VAGO / RESERVA =======================]
[U02] [        NO-BREAK (UPS) SENOIDAL ONLINE DUPLA CONVERSÃO 3KVA         ] (2U)
[U01] [____________________________________________________________________]
============================================================================
                          BASE DO RACK / RODÍZIOS
============================================================================
                       ::: ORGANIZADORES LATERAIS :::
   (Passam verticalmente da base ao topo nas laterais esquerda e direita)
```

### Detalhamento da Ocupação por Unidade (U)

| Posição | Equipamento / Componente | Ocupação | Observação Técnica |
| :---: | --- | :---: | --- |
| **U16** | Calha de Tomadas (PDU) 8 tomadas | 1U | Alimentada pelas saídas protegidas do NoBreak 3kVA |
| **U15** | Roteador / Firewall de Borda | 1U | Conexão ao backbone óptico (via DIO) e controle stateful inter-VLAN |
| **U14** | Guia de Cabo Horizontal | 1U | Organização dos patch cords de uplink entre Firewall e Switch Core |
| **U13** | Switch Core L2/L3 48 portas (Ref. S7500-48Y8C ou equiv.) | 1U | Atende 20 pontos Cat6A de dados/produção + Servidor Aimeos + uplink PoE |
| **U12** | Patch Panel 01 Cat6A (24 portas) | 1U | Terminação das portas `01–20` (17 desktops + Plotter + 3D + Braille); 4 portas reserva |
| **U11** | Guia de Cabo Horizontal | 1U | Organização dos patch cords Cat6A entre Patch Panel 01 e Switch Core |
| **U10** | Switch de Acesso PoE 2.5G (Ref. Fusion 2.5G PoE ou equiv.) | 1U | Alimentação PoE/PoE+ para AP Wi-Fi 7, Telefone IP e 2 Câmeras CFTV |
| **U09** | Patch Panel 02 Cat6A (24 portas) | 1U | Terminação das portas `01–04` (VoIP, CFTV, Wi-Fi); 20 portas reserva para expansão |
| **U08** | Guia de Cabo Horizontal | 1U | Organização dos patch cords Cat6A entre Patch Panel 02 e Switch PoE |
| **U07** | DIO — Distribuidor Interno Óptico | 1U | Bandeja de fusão e acopladores ópticos do backbone até o datacenter do campus |
| **U06** | Espaço Vago / Reserva Térmica | 1U | Dissipação de calor acima do servidor e reserva para expansão futura |
| **U05–U04** | Servidor de Rack 2U (Linux/Docker — Aimeos) | 2U | 2x Intel Xeon, 64 GB RAM, SSD NVMe em RAID — hospeda o portal `TerraDrop` e bases GIS |
| **U03** | Espaço Vago / Reserva | 1U | Espaço de ventilação entre NoBreak e Servidor (ou futuro NAS de backup) |
| **U02–U01** | NoBreak Senoidal Online Dupla Conversão 3kVA | 2U | Base do rack (maior peso); autonomia mínima de 30 minutos para os ativos críticos |

---

## 3. Plano de Identificação de Cabos (Padrão ANSI/TIA-606-C)

Todos os enlaces permanentes, tomadas RJ-45 (*keystones*/espelhos), portas dos Patch Panels e extremidades de patch cords devem receber etiquetagem durável e padronizada nas **duas extremidades**, seguindo o formato `SALA-TIPO-NUM` (`LAB-XNN`):

| Faixa de Etiquetas | Quantidade | Destino / Equipamento | Terminação no Rack | VLAN Associada | Cor Sugerida do Patch Cord |
| --- | :---: | --- | --- | :---: | --- |
| `LAB-D01` a `LAB-D16` | 16 | Estações Desktop GIS (Alunos/Pesquisadores) | Patch Panel 01, Portas `01–16` | VLAN 30 (`USR-GIS`) | Azul |
| `LAB-D17` | 1 | Estação Desktop da Coordenação | Patch Panel 01, Porta `17` | VLAN 30 (`USR-GIS`) | Azul |
| `LAB-P01` | 1 | Plotter de Grande Formato | Patch Panel 01, Porta `18` | VLAN 35 (`PROD-CART`) | Verde |
| `LAB-P02` | 1 | Impressora 3D (Cartografia Tátil) | Patch Panel 01, Porta `19` | VLAN 35 (`PROD-CART`) | Verde |
| `LAB-P03` | 1 | Impressora Braille / Relevo | Patch Panel 01, Porta `20` | VLAN 35 (`PROD-CART`) | Verde |
| `LAB-V01` | 1 | Telefone IP (Coordenação) | Patch Panel 02, Porta `01` | VLAN 40 (`VOZ-VOIP`) | Cinza |
| `LAB-C01` a `LAB-C02` | 2 | Câmeras IP de Segurança (CFTV) | Patch Panel 02, Portas `02–03` | VLAN 50 (`SEG-CFTV`) | Amarelo |
| `LAB-W01` | 1 | Access Point Wi-Fi 7 (Teto) | Patch Panel 02, Porta `04` | VLAN 60 (`WIFI-LAB`) + Trunk MGMT | Laranja |
| `LAB-SRV01` | 1 | Servidor Local Aimeos (Link Principal) | Direto Switch Core (Porta dedicada) | VLAN 20 (`SRV-AIMEOS`) | Vermelho |
| `LAB-FO01` | 1 | Enlace Backbone Fibra Óptica (Datacenter Campus) | DIO `U07` ↔ Transceptor SFP+ Borda | Trunk / Trânsito Roteado | Cordão Óptico (Amarelo SM / Aqua MM) |

---

## 4. Plano de Certificação de Cabos e Critérios de Aceitação Física

Após o lançamento e conectorização de todos os 24 pontos Cat6A UTP (utilizando padrão de pinagem uniforme **T568A** ou **T568B** em 100% das extremidades) e a fusão do backbone óptico, a empresa instaladora deverá entregar o **Relatório de Certificação** emitido por equipamento certificador calibrado (nível IIIe ou superior para Cat6A até 500 MHz).

### Parâmetros Obrigatórios de Certificação Cat6A (ANSI/TIA-568.2-D — Permanent Link)

| Parâmetro Medido | Critério de Aceitação (Limite Normativo Cat6A) | Impacto Prático no Laboratório |
| --- | --- | --- |
| **Mapa de Fios (*Wire Map*)** | 100% continuidade dos 8 condutores, sem pares invertidos, cruzados, abertos ou em curto | Garante negociação Multi-Gigabit / 10GBASE-T e entrega segura de PoE+ |
| **Comprimento (*Length*)** | ≤ 90 m no enlace permanente (≤ 100 m no canal completo com patch cords) | Evita degradação de sinal e erros de temporização em 10 Gbps |
| **Perda de Inserção / Atenuação (*Insertion Loss*)** | Dentro da curva limite ANSI/TIA-568.2-D até 500 MHz (máx. ~45,3 dB em canal de 100 m a 500 MHz) | Mantém integridade do sinal nas transferências de bases GIS pesadas |
| **Paradiafonia (*NEXT* e *PSNEXT*)** | Margem positiva acima do limite mínimo até 500 MHz | Evita interferência entre pares próximos nas extremidades do Patch Panel e tomadas |
| **Telediafonia Normalizada (*ACR-F / ELFEXT* e *PSACR-F*)** | Margem positiva acima do limite mínimo até 500 MHz | Assegura estabilidade na transmissão bidirecional simultânea (full-duplex 10G) |
| **Perda de Retorno (*Return Loss*)** | Dentro dos limites normativos até 500 MHz | Detecta dobras excessivas (violação de raio de curvatura) ou má crimpagem RJ-45 |
| **Atraso de Propagação e *Delay Skew*** | *Delay Skew* ≤ 44 ns (enlace permanente) | Garante sincronismo dos quatro pares simultâneos na transmissão 10GBASE-T |

### Testes Obrigatórios do Backbone em Fibra Óptica

- **Medição de Atenuação Óptica (OLTS / Power Meter + Fonte de Luz):** validação da perda total (dB) compatível com o orçamento de potência dos transceptores SFP+ e comprimento do enlace até o datacenter do campus.
- **Inspeção de Conectores e Refletância (OTDR, se aplicável):** confirmação de integridade das fusões no DIO (`U07`) e limpeza de conectores LC/SC antes da ativação do enlace.

> **Nota de Fase:** esta tabela constitui o **plano formal de identificação e certificação** para compor o Termo de Referência. Os laudos individuais em PDF/CSV por etiqueta (`LAB-D01` a `LAB-W01`) serão anexados na fase de comissionamento físico (*as-built*) após a execução da instalação em campo.
