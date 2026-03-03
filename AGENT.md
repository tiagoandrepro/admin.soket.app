\# Soketi Admin Panel (Laravel) — Especificação para Agente de IA (sem exemplos de código)



\## 0) Objetivo

Construir um \*\*Painel de Administração completo\*\* (control plane) para operar um ou mais clusters de \*\*soketi\*\* (Pusher Protocol v7 compatible), cobrindo:

\- Governança de Apps (credenciais, flags, limites, webhooks, user auth)

\- Observabilidade do cluster (saúde de nós, tráfego, métricas)

\- Controles operacionais (habilitar/desabilitar app, rotação de secret, drenagem de tráfego)

\- Segurança e auditoria (RBAC, trilha de auditoria, segredos)



> Regra de ouro: \*\*Config = fonte da verdade (App Store)\*\* e \*\*telemetria = runtime do soketi\*\*.



\## 1) Stack e padrões obrigatórios (não-negociáveis)

\### 1.1 Backend

\- \*\*Laravel\*\* seguindo padrões “Laravel way”:

&nbsp; - \*\*Form Request\*\* para validação e autorização por endpoint/tela

&nbsp; - \*\*Validators\*\* (regras coesas e reutilizáveis; regras customizadas quando necessário)

&nbsp; - \*\*DTOs\*\* para transportar dados entre camadas (Request → DTO → Action/Service)

&nbsp; - \*\*Actions\*\* como unidade principal de caso de uso (ex: `CreateAppAction`, `RotateSecretAction`)

&nbsp; - \*\*Policies/Gates\*\* para RBAC e autorização

&nbsp; - \*\*Resources/Transformers\*\* (ex: API Resources) para shape consistente de dados enviados ao front

&nbsp; - \*\*Jobs/Queues\*\* para rotinas (healthcheck, snapshots, ingest)

&nbsp; - \*\*Events/Listeners\*\* para auditoria e efeitos colaterais previsíveis (ex: “AppUpdated”)

&nbsp; - \*\*Migrations/Factories/Seeders\*\* para modelagem e ambientes

&nbsp; - \*\*Tests\*\* (feature + unit) cobrindo fluxo crítico e RBAC

\- Observação: não misturar regra de negócio no Controller. Controller é “roteador de intenção”.



\### 1.2 Frontend (Dashboard)

\- \*\*Vue\*\* com \*\*InertiaJS\*\*

\- UI kit: \*\*shadcn-vue\*\* (https://www.shadcn-vue.com/)

\- Estilos: \*\*Tailwind CSS v4\*\*

\- Regras de UI:

&nbsp; - componentes reutilizáveis (layout, tables, dialogs, forms)

&nbsp; - forms integrados com validação do backend (erros por campo via Inertia)

&nbsp; - estados: loading, empty, error, retry

&nbsp; - masking/reveal de secrets com UX explícita e auditável



\## 2) Referências do produto (doc oficial)

\- Soketi docs (base): https://docs.soketi.app/

\- App management drivers: Array / SQL / DynamoDB

\- Métricas Prometheus: endpoint 9601

\- REST/HTTP: porta 6001

\- Traffic redirection: endpoint `/accept-traffic`

\- Webhooks por app

\- Rate limiting e limites de evento/canal/presence

\- Known limitations (para guardrails no UI)



\## 3) Escopo funcional (módulos)

\### 3.1 Dashboard (visão executiva + operação)

\- Resumo do cluster:

&nbsp; - nós online/offline (por cluster)

&nbsp; - estado “aceita tráfego” por nó (via `/accept-traffic`)

&nbsp; - conexões totais (agregado via métricas, se disponíveis)

&nbsp; - top apps por uso (se exposto via métricas/observabilidade)

\- Alertas:

&nbsp; - nó sem healthcheck

&nbsp; - nó com `/accept-traffic` negativo (ou erro)

&nbsp; - falhas recorrentes em webhooks (se o painel registrar deliveries)

&nbsp; - apps sem limites mínimos configurados (política de governança)

\- Links rápidos:

&nbsp; - Apps

&nbsp; - Nós/Clusters

&nbsp; - Políticas de Limites

&nbsp; - Webhooks

&nbsp; - Auditoria



\### 3.2 Gestão de Apps (core)

\#### Lista de Apps

Campos exibidos:

\- id (app id)

\- key

\- status (enabled)

\- flags:

&nbsp; - enable\_client\_messages

&nbsp; - enable\_user\_authentication

\- resumo de limites:

&nbsp; - max\_connections

&nbsp; - rate limiting (backend/client/read)

Ações rápidas:

\- ativar/desativar app (toggle `enabled`)

\- rotacionar secret

\- exportar credenciais (com máscara e governança de permissão)



\#### Detalhe do App

Seções:

1\) Credenciais

&nbsp;  - id / key (visível)

&nbsp;  - secret (mascarado + reveal auditado)

2\) Flags

&nbsp;  - enabled

&nbsp;  - enable\_client\_messages

&nbsp;  - enable\_user\_authentication

3\) Limites e Rate limiting

&nbsp;  - max\_connections

&nbsp;  - limites de eventos/canais/presence (quando suportado por app store)

&nbsp;  - rate limiting: backend/client/read

&nbsp;  - validações: `-1` pode significar “desabilitado” (quando aplicável)

4\) Webhooks do App

&nbsp;  - endpoints

&nbsp;  - headers customizados

&nbsp;  - filtros

&nbsp;  - batching

5\) Operação e Diagnóstico

&nbsp;  - estado do app no app store (persistido)

&nbsp;  - indicadores de uso (runtime/telemetria)

&nbsp;  - histórico de mudanças (audit log)



\### 3.3 Webhooks (confiabilidade)

\- CRUD de webhooks por app

\- Validação de URL e headers

\- Visualização de configurações:

&nbsp; - eventos assinados

&nbsp; - filtros

&nbsp; - batching

\- Observabilidade (no painel):

&nbsp; - deliveries recentes (status, latência, tentativas)

&nbsp; - taxa de erro por webhook

\- Teste operacional:

&nbsp; - disparo de teste (o painel registra o teste; não depender de comportamento não garantido do soketi)



\### 3.4 Clusters e Nós

\#### Clusters

\- CRUD de clusters (nome, ambiente, descrição)

\- Associação de nós

\- Parâmetros de integração (Prometheus/Grafana links)



\#### Nós

Campos:

\- cluster\_id

\- base\_url (host + porta HTTP)

\- tags (ex: zone, role, k8s node pool)

\- status (online/offline)

\- last\_seen\_at

Funcionalidades:

\- Healthcheck periódico (via HTTP)

\- Verificação de aceitação de tráfego (`/accept-traffic`)

\- Exibição do endpoint de métricas (9601) como referência (ideal via Prometheus, não scraping ingênuo)



\### 3.5 Observabilidade / Métricas

Requisitos:

\- Integração com Prometheus (preferencial) OU scraping controlado (fallback)

\- Widgets no dashboard:

&nbsp; - conexões

&nbsp; - novas conexões

&nbsp; - desconexões

&nbsp; - throughput/eventos (se disponível)

\- Links para Grafana (se configurado)



\### 3.6 Políticas de Limites (global x por app)

\- Global (servidor/cluster):

&nbsp; - exibir valores efetivos (conhecidos) do soketi para limites e rate limiting

&nbsp; - checklist de segurança: payload max, canal max, presence max etc.

\- Por App:

&nbsp; - editar overrides quando o backend de app management suportar

Validações:

\- coerência entre política corporativa e valores configurados

\- impedir valores perigosos (ex: payload ilimitado) sem permissão especial



\### 3.7 Segurança e Auditoria

\- RBAC (roles):

&nbsp; - Viewer (read-only)

&nbsp; - Operator (ações operacionais, sem revelar secrets)

&nbsp; - Admin (CRUD + rotação + reveal)

\- Auditoria (imutável):

&nbsp; - quem alterou o quê (diff), quando, origem (UI/API), justificativa (quando exigida)

\- Segredos:

&nbsp; - secret sempre mascarado

&nbsp; - reveal gera evento de auditoria

&nbsp; - rotação gera evento + “versão” (ver seção de rotação)



\## 4) Requisitos não-funcionais

\### 4.1 Segurança

\- Segredos criptografados em repouso (se armazenados pelo painel)

\- Rotas administrativas protegidas (MFA opcional/recomendado)

\- Rate limiting no painel (principalmente endpoints de reveal/rotate)

\- Log de auditoria separado do log de aplicação (quando possível)



\### 4.2 Disponibilidade e Resiliência

\- Healthchecks assíncronos via filas

\- Cache de leitura para dashboards (evitar tempestade de requests)

\- Tolerância a falhas de nós (degradar: mostrar “desconhecido” em vez de travar)



\### 4.3 Performance

\- Paginação e busca em listas de apps/nós/webhooks

\- Agregações via métricas (Prometheus) em vez de polling caro



\### 4.4 Observabilidade do próprio painel

\- logs estruturados

\- métricas internas (jobs, falhas, latência de healthchecks)



\## 5) Integrações com soketi (contratos)

\### 5.1 HTTP/REST

\- Porta padrão: 6001

\- Usos:

&nbsp; - healthcheck

&nbsp; - endpoints administrativos/telemetria (conforme doc)

\- Tráfego:

&nbsp; - endpoint `/accept-traffic` para decidir se o nó recebe novas conexões



\### 5.2 Métricas

\- Endpoint padrão: 9601 (`/metrics`) quando habilitado

\- Preferência por Prometheus como coletor



\### 5.3 App Management (App Store)

O painel deve suportar \*\*pelo menos 1 driver\*\*, com arquitetura para plugar os demais:

\- Array driver (config/arquivo)

\- SQL drivers (MySQL/Postgres via Knex no soketi; no painel via DB direto)

\- DynamoDB



O painel precisa exibir claramente:

\- qual driver está ativo

\- o que é “persistido” (fonte da verdade) vs “observado” (runtime)



\## 6) Modelagem de dados do painel (mínimo)

\### 6.1 Entidades

\- clusters

\- nodes

\- audit\_logs

\- panel\_users (ou integrar com IdP)

\- app\_registry (opcional, depende do driver)

\- webhook\_delivery\_logs (opcional mas recomendado)

\- integrations (Prometheus/Grafana)



\### 6.2 Observação sobre apps

\- Se driver = SQL/DynamoDB: preferir operar direto no backend e manter no painel apenas:

&nbsp; - auditoria

&nbsp; - metadados adicionais (tags, dono, centro de custo)

\- Se driver = Array: painel precisa gerar/atualizar a configuração declarativa e sinalizar necessidade de reload/restart



\## 7) Fluxos críticos (aceite)

\### 7.1 Criar App

\- gera id/key/secret

\- salva no App Store

\- configura flags e limites

\- configura webhooks

\- registra auditoria completa

Critérios:

\- app aparece na listagem

\- credenciais exportáveis com máscara

\- secret não vaza em logs/UI



\### 7.2 Desativar App (Kill switch)

\- toggle `enabled=false`

\- auditoria

Critérios:

\- mudança refletida no App Store

\- UI mostra status atualizado

\- usuário sem permissão não executa



\### 7.3 Rotação de Secret

Objetivo: trocar secret com controle.

Requisitos:

\- gerar novo secret

\- registrar auditoria

\- opcional: suportar “janela de migração” (dupla validação por período) \*\*somente se o App Store/infra suportar\*\*; caso não, documentar como processo operacional (comunicar clientes, cutover controlado)

Critérios:

\- apenas Admin executa

\- reveal do novo secret é controlado



\### 7.4 Verificar nó “aceita tráfego”

\- consultar `/accept-traffic`

\- marcar nó como “recebe novas conexões” ou “drenando”

Critérios:

\- dashboard reflete em tempo razoável

\- falhas de rede viram “desconhecido”, não “offline” imediatamente (histerese)



\### 7.5 Healthcheck do cluster

\- status por nó (HTTP)

\- latência de check

\- última vez visto

Critérios:

\- jobs em fila, com retries

\- UI mostra histórico curto de checks



\## 8) Guardrails (limitações conhecidas)

\- O painel não deve oferecer filtros/parâmetros que o soketi não suporta nos endpoints (ex: certos `info` e filtros em endpoints administrativos).

\- Sempre que algo não for suportado, UI deve:

&nbsp; - esconder controle, ou

&nbsp; - exibir como “não disponível” com explicação.



\## 9) UX / UI (páginas mínimas)

\- Login

\- Dashboard

\- Clusters

&nbsp; - lista + detalhe

\- Nós

&nbsp; - lista + detalhe

\- Apps

&nbsp; - lista + criar + detalhe (tabs: Credenciais / Limites / Webhooks / Auditoria)

\- Webhooks

&nbsp; - visão por app + deliveries

\- Políticas

&nbsp; - global + por app

\- Auditoria

&nbsp; - filtros por usuário/ação/recurso/período



\## 10) Regras de permissão (RBAC)

\- Viewer:

&nbsp; - ver tudo, exceto secrets (sempre mascarado)

\- Operator:

&nbsp; - viewer +

&nbsp; - pode desativar/ativar app

&nbsp; - pode marcar nó como “não receber tráfego” (se existir ação operacional)

\- Admin:

&nbsp; - operator +

&nbsp; - CRUD completo

&nbsp; - rotate secret

&nbsp; - reveal secret (com trilha)



\## 11) Jobs/Rotinas (assíncrono)

\- NodeHealthCheckJob (periódico)

\- MetricsSnapshotJob (se scraping; se Prometheus, apenas consulta sob demanda)

\- WebhookDeliveryIngestJob (se houver callback/coleta)

\- AuditRetentionJob (política de retenção)

\- DriftDetectionJob (opcional; compara App Store vs “cadastro” do painel)



\## 12) Configuração (ambientes)

\- dev/staging/prod

\- múltiplos clusters por ambiente

\- variáveis:

&nbsp; - endpoints base dos nós

&nbsp; - integração com Prometheus

&nbsp; - política de retenção de auditoria e deliveries

&nbsp; - política de rotação (ex: expiração de secret)



\## 13) Critérios de pronto (DoD)

\- 100% das telas mínimas operacionais

\- RBAC aplicado em backend e frontend

\- Auditoria cobrindo mudanças críticas (apps, webhooks, secrets, políticas)

\- Healthchecks assíncronos estáveis

\- Documentação de operação:

&nbsp; - como cadastrar clusters/nós

&nbsp; - como escolher driver do App Store

&nbsp; - como rotacionar secrets com segurança

&nbsp; - como integrar Prometheus/Grafana



\## 14) Backlog em épicos (para execução)

1\) Fundação (auth, RBAC, auditoria, layout Inertia + shadcn-vue + Tailwind v4)

2\) Clusters e Nós (CRUD + healthchecks + accept-traffic)

3\) Apps (CRUD + flags + limites)

4\) Webhooks (CRUD + deliveries)

5\) Observabilidade (Prometheus/Grafana + dashboard)

6\) Políticas globais e governança

7\) Hardening (segurança, retenção, performance, testes)



---

\## Nota final para o agente

\- Não tentar “adivinhar” comportamento não documentado do soketi.

\- Sempre separar claramente:

&nbsp; - o que é configuração persistida (App Store)

&nbsp; - o que é telemetria/estado (runtime)

\- Sem exemplos de código nesta entrega.

