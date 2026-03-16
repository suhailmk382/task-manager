# AI-Driven Operational Task Management (AOTM) v2.0

A high-performance, enterprise-grade Task Management System engineered with **Laravel 11**, **Inertia.js (Vue 3)**, and **Google Gemini 2.5 Flash**. This platform implements a robust **Clean Architecture** to orchestrate AI-driven insights with low-latency reactivity.


### System Sequence Diagram
```mermaid
sequenceDiagram
    participant User
    participant Controller
    participant Service
    participant AI_Service
    participant Queue
    participant DB

    User->>Controller: POST /tasks (Store)
    Controller->>Service: handleTaskCreation(data)
    Service->>DB: persistTask(initial_state)
    Service->>Queue: dispatch(AnalyzeTaskAI)
    Controller-->>User: 302 Redirect (Index)
    
    Note over Queue, AI_Service: Background Execution
    Queue->>AI_Service: analyze(content)
    AI_Service->>DB: updateTask(ai_insights)
    DB-->>User: Reactive Refresh (Vue 3)
```

### Dependency Graph (Clean Architecture)
```mermaid
graph TD
    UI[Vue 3 Components] --> Inertia[Inertia.js]
    Inertia --> Controllers[Controllers]
    Controllers --> Services[Business Services]
    Services --> Repositories[Repository Interfaces]
    Repositories --> Eloquent[Eloquent Implementations]
    Eloquent --> DB[(SQLite/MySQL)]
    Services --> AIService[Gemini AI Interface]
```

---

## 📂 Enhanced Directives Structure

```bash
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Thin controllers (Delegating logic to Services)
│   │   ├── Requests/         # Form-level validation (Strict typing)
│   │   └── Resources/        # Fragmented data transformation (API/Inertia)
│   ├── Services/             # Domain logic & Service orchestration
│   ├── Repositories/
│   │   ├── Contracts/        # Abstract data access (IoC)
│   │   └── Eloquent/         # ORM-specific implementations
│   ├── Jobs/                 # High-throughput background processing
│   ├── Enums/                # Backed Enums for Status/Priority consistency
│   └── Providers/            # Repository & Gateway bindings
```

---

## 🤖 Neural Intelligence Engine (Gemini 2.5)

The integration utilizes **Structured Output** and **In-Context Learning** to turn raw descriptions into actionable intelligence.

### Technical Implementation of AIService
- **Model**: `gemini-2.5-flash` (Optimized for low-latency/high-throughput)
- **Response Schema**: Enforced at the LLM level using `response_mime_type: application/json`.
- **Eisenhower Heuristics**: The prompt assigns tasks into quadrants (Urgent/Important) to determine `ai_priority`.

### AI Context Awareness
The prompt dynamically injects operational metadata:
```php
$contextString = collect($context)
    ->map(fn($v, $k) => "- " . ucfirst($k) . ": " . $v)
    ->implode("\n");
```
This allows the AI to understand not just *what* the task is, but *when* it is due and *who* is assigned, leading to more accurate priority estimation.

---

## 🔒 Security & Performance Engineering

### High-Performance Strategies
- **Queue Drivers**: Redis-ready Job architecture for handling peak AI request loads.
- **Eloquent Optimization**: Strict `select()` constraints and repository-level filtering to minimize memory usage.
- **Vite/JIT**: Tailwind CSS Just-In-Time compilation ensuring sub-100ms LCP on the frontend.

### Security Hardening
- **RBAC (Role-Based Access Control)**: Strictly enforced via Laravel Policies.
- **Atomic Transactions**: `DB::transaction()` blocks in the Service layer ensure data integrity even if AI dispatch fails.
- **Escaping & CSRF**: Automated CSRF injection via Inertia and strict XSS protection for AI-generated summaries.

---

## 🛠️ Tactical Deployment

### Environment Configuration
| Key | Purpose | Required |
|-----|---------|----------|
| `GEMINI_API_KEY` | Access to Neural Engine | YES |
| `QUEUE_CONNECTION` | Background job driver | recommended: `database` or `redis` |
| `DB_CONNECTION` | Persistence engine | `sqlite` by default |

### Setup Workflow
```bash
# 1. Dependency Ingestion
composer install && npm install

# 2. Schema Provisioning
php artisan migrate:fresh --seed

# 3. High-Priority Processing (Keep this terminal active)
php artisan queue:work --tries=3
```

