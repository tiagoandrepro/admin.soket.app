# Soketi Admin Panel (Control Plane)

Uma solução completa de **Painel Administrativo (Control Plane)** para gerenciar clusters do [Soketi](https://docs.soketi.app/) (Pusher Protocol v7). Construído com Laravel, Vue 3 (InertiaJS) e shadcn-vue, este painel permite a governança total de aplicações, monitoramento de nós e controle de limites.

## 🚀 Principais Recursos

- **Governança de Apps:** Criação e gestão de Apps com geração automática de ID, Key e Secret.
- **Gestão de Clusters:** Agrupamento lógico de servidores (Nós) por ambiente (Production, Staging, etc.).
- **Monitoramento em Tempo Real:** Dashboard executivo com total de conexões ativas e mensagens trafegadas via Prometheus scraping.
- **Controle de Tráfego:** Ative ou drene o tráfego de nós específicos diretamente pela interface.
- **Segurança Avançada (RBAC):** Controle de acesso baseado em funções (Viewer, Operator, Admin).
- **Trilha de Auditoria:** Log imutável de todas as ações administrativas (quem alterou, o quê e quando).
- **Limites e Rate Limiting:** Configuração granular por App de limites de eventos, conexões e payloads.
- **Webhooks:** Gestão simplificada de webhooks por aplicação.

---

## 🛠️ Stack Tecnológica

- **Backend:** Laravel 12.x (Fortify, Spatie Permission, Horizon, Predis)
- **Frontend:** Vue 3.x + InertiaJS 2.x + Tailwind CSS v4
- **UI Kit:** [shadcn-vue](https://www.shadcn-vue.com/) (Reka UI, Lucide Vue Next)
- **Infraestrutura Requerida:** PHP 8.2+, PostgreSQL/MySQL e Redis.

---

## 📥 Instalação

### 1. Requisitos Prévios
- PHP 8.3+
- Node.js 20+
- Redis Server
- PostgreSQL ou MySQL

### 2. Clonar e Instalar Dependências
```bash
git clone https://github.com/seu-usuario/admin-soketi-app.git
cd admin-soketi-app
composer install
npm install
```

### 3. Configuração do Ambiente
Copie o arquivo `.env.example` para `.env` e configure suas conexões de Banco de Dados e Redis.

**Importante:** Certifique-se de configurar o driver de fila e cache para Redis:
```env
QUEUE_CONNECTION=redis
CACHE_STORE=redis
SESSION_DRIVER=redis
```

### 4. Migrations e Seeders
Execute os comandos para criar a estrutura do banco e o usuário administrador padrão:
```bash
php artisan migrate --seed
```

### 5. Compilar Assets e Iniciar
```bash
# Terminal 1: Vite (Hot Reload)
npm run dev

# Terminal 2: Servidor Laravel
php artisan serve

# Terminal 3: Fila para Healthchecks
php artisan queue:work redis
```

---

## 🔌 Integração com o Soketi

Para que o seu servidor Soketi utilize os dados deste painel, configure o Soketi com as seguintes variáveis de ambiente:

```env
# Gerenciamento via SQL (Banco do Painel)
SOKETI_APP_MANAGER_DRIVER=sql
SOKETI_APP_MANAGER_SQL_DRIVER=postgres # ou mysql
SOKETI_APP_MANAGER_SQL_HOST=127.0.0.1
SOKETI_APP_MANAGER_SQL_DATABASE=soketi
SOKETI_APP_MANAGER_SQL_TABLE=apps

# Observabilidade (Para o Dashboard do Painel ler os dados)
SOKETI_METRICS_ENABLED=true
SOKETI_METRICS_SERVER_PORT=9601

# Escalabilidade (Recomendado)
SOKETI_ADAPTER_DRIVER=redis
SOKETI_CACHE_DRIVER=redis
SOKETI_QUEUE_DRIVER=redis
```

---

## 📖 Como Usar

### Acesso Inicial
- **URL:** `http://localhost:8000`
- **Usuário Padrão:** `admin@soketi.app`
- **Senha:** `password`

### Passos para Configuração de Cluster
1. **Criar um Cluster:** Vá em "Clusters" e crie um novo (ex: "Produção Brasil").
2. **Adicionar um Nó:** Vá em "Nodes", selecione o cluster criado e adicione a URL do seu servidor Soketi (ex: `http://10.0.0.5:6001`).
3. **Criar um App:** Vá em "Applications", dê um nome e salve. O sistema gerará as credenciais.
4. **Gerenciar Limites:** Na aba "Rate Limiting & Safety" do App, defina as travas de segurança conforme a necessidade.

---

## 🛡️ Segurança e Auditoria
O painel registra automaticamente:
- Criação/Edição/Exclusão de Apps, Nós e Clusters.
- **Reveal de Secrets:** Toda vez que um administrador clica em "Reveal" para copiar um secret, um log de auditoria é gerado com o IP e User-Agent.
- **Rotação de Secrets:** A troca de chaves gera um histórico de versão na auditoria.

---

## 📝 Licença
Distribuído sob a licença MIT. Veja `LICENSE` para mais informações.
