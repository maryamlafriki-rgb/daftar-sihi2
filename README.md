# Daftar Sihi — Dossier Santé Numérique Enfant v3.0

## 🆕 Corrections v3.0

### Problèmes résolus
1. **SQL Schema** — Ajout rôle `school`, colonnes `status/rejected_reason/approved_by`, table `school_child`, type `account` dans notifications
2. **AuthMiddleware** — Re-fetch BDD à chaque requête (empêche session obsolète), valeur par défaut `pending` au lieu de `approved`
3. **AdminController** — Validation école avant association enfant
4. **AuthController** — Suppression admin ID hardcodé, notification envoyée à tous les admins

## Installation

### 1. Base de données
```bash
mysql -u root -p < database/schema.sql
```

### 2. Configuration
```php
// config/database.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'daftar_sihi');
define('DB_USER', 'root');
define('DB_PASS', 'votre_mot_de_passe');
```

### 3. Serveur web
```bash
# Apache : pointer le DocumentRoot vers public/
# Ou avec PHP built-in :
php -S localhost:8000 -t public/
```

## Comptes de démonstration

| Email | Mot de passe | Rôle | Statut |
|-------|-------------|------|--------|
| admin@daftarsihi.ma | Admin@1234 | Administrateur | ✅ Approuvé |
| staff@daftarsihi.ma | Demo@1234 | Personnel hospitalier | ✅ Approuvé |
| doctor@daftarsihi.ma | Demo@1234 | Médecin | ✅ Approuvé |
| parent@daftarsihi.ma | Demo@1234 | Parent | ✅ Approuvé |
| ecole@daftarsihi.ma | Demo@1234 | École | ✅ Approuvé |
| pending@daftarsihi.ma | Demo@1234 | Parent | ⏳ En attente |

## Architecture

```
daftar-sihi/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php      ✅ Corrigé v3.1
│   │   ├── AdminController.php     ✅ Corrigé v3.1
│   │   ├── SchoolController.php
│   │   ├── ParentController.php
│   │   ├── DoctorController.php
│   │   └── ChildController.php
│   ├── Middleware/
│   │   └── AuthMiddleware.php      ✅ Corrigé v3.1
│   ├── Models/
│   └── Views/
├── config/
├── database/
│   └── schema.sql                  ✅ Corrigé v3.0
└── public/
```

## Rôles et accès

| Rôle | Inscription | Dashboard | Dossiers enfants |
|------|------------|-----------|-----------------|
| Admin | Créé directement | Tous les utilisateurs, validations, écoles | Lecture + écriture |
| Hospital Staff | Par admin | Gestion enfants | Lecture + écriture |
| Médecin | Par admin | Consultations, vaccins | Lecture + écriture |
| Parent | Publique (pending) | Ses enfants | Lecture seule |
| École | Publique (pending) | Enfants associés | Lecture seule |

## Workflow validation compte

```
Inscription → status=pending → Admin approuve/refuse → Notification → Accès accordé/refusé
```
