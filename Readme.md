# Gestione TO DO List API REST - Symfony 7 + Api Platform

Questo progetto implementa un **sistema di crud task** con **API REST in Symfony** sfruttando **Api Platform**.

---

## Architettura del Progetto

- **Symfony 7.3 (backend + API REST)**
  - Espone endpoint REST sotto `/api/task` per gestire il CRUD di una to do list da effettuare.
  - Utilizza Doctrine ORM per interfacciarsi con il database.
  - Entità principali:
    - `User`: id, email, roles,
    - `Task`: id, title, description, status, createdAt, updatedAt


---

## Descrizione

All'interno della parte iniziale della pagina di documentazione api /api sono suggerite le credenziali per l'utente di test ["demo@example.com"/"password"] che serve a effettuare il test sulle rotte con metodo POST e PATCH tramite autenticazione in JWT. Per comodità ho utilizzato Docker soltanto per la configurazione del db lasciando i miei file di configurazione .env per evitare di doverlo riconfigurare, ma sarà quindi necessario installare queste dipendenze ed eseguire i passaggi sotto per avviare il progetto in locale


---

## Requisiti

- **PHP 8.2+**
- **Composer**
- **Symfony CLI**
- **MySQL 8.0**
- **Docker**


---

## Setup e Configurazione

### 1. Clona il repo

```bash
git clone https://github.com/FrancescoCerofolini/test-task-api.git
cd test-task-api
```

### 2. Installa le dipendenze

```bash
composer install
```

### 3. Configura il database

* Crea il database:

```bash
bin/console doctrine:database:create
bin/console doctrine:database:create --env=test
bin/console doctrine:schema:create
bin/console doctrine:schema:create --env=test
```

### 4. Aggiorna il db

```bash
bin/console doctrine:schema:update --dump-sql  --force
bin/console doctrine:schema:update --dump-sql  --force --env=test
```

### 5. Carica le fixtures con i dati di test

```bash
bin/console doctrine:fixtures:load
bin/console doctrine:fixtures:load --env=test
```


### 6. Crea le chiavi JWT per autenticazione

```bash
bin/console lexik:jwt:generate-keypair
```


### 6. Avvia il server di sviluppo

Con Symfony CLI:

```bash
symfony serve -d
```
Connettendoti al link http:127.0.0.1:8000 sarà disponibile una piattaforma online dove poter testare gli endpoint

### 7. Esegui i test

```bash
bin/phpunit tests/TaskApiTest.php
```

Puoi anche eseguire un test specifico:

```bash
bin/phpunit tests/TaskApiTest.php --filter="testGetTasksPublicEndpoint"
```
### 8. Esegui phpstan per la correzione e la pulizia del codice

```bash
./vendor/bin/phpstan 
