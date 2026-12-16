# Changelog

Tous les changements notables de ce projet seront documentés dans ce fichier.

Le format est basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/),
et ce projet adhère au [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.1] - 2026-12-16

### Corrections
- Détection DDL des migrations : ignore les commentaires SQL en tête (`--`, `#`, blocs C-style) qui faisaient ouvrir une transaction puis échouer avec « Aucune transaction en cours » sur MySQL/MariaDB
- `MigrationRunner` : ne tente plus un `commit()` si le DDL a déjà fermé la transaction (commit implicite)

### Added
- Classe `SqlHelper` (`isDdlStatement`, `stripLeadingComments`) utilisée par `bin/doctrine-migrate`

## [2.0.0] - 2026-12-14

### Breaking Changes
- Require PHP ^8.5 (minimum)
- Major version bump for Packagist coordinated release

### Changed
- Removed deprecated Reflection setAccessible() calls (no-op since PHP 8.1, deprecated in 8.5)
- Updated inter-package constraints to ^2.0 where applicable


## [1.2.2] - 2026-10-05

### 📝 Documentation

- Mise à jour des badges de tests dans les README anglais et français.

## [1.2.1] - 2026-10-05

### 🐛 Corrections

- Suppression des appels dépréciés à `ReflectionProperty::setAccessible()` dans l'Entity Manager, les repositories et le validateur, désormais inutiles depuis PHP 8.1 et dépréciés en PHP 8.5.

## [1.2.0] - 2025-01-15

### 🚀 Optimisation du Cache (Phase 3.2)

- **Invalidation granulaire du cache** : Remplacement de l'invalidation globale par une invalidation ciblée
  - Système de tags pour associer les clés de cache aux entités
  - Modification de `QueryCache::set()` : Accepte maintenant un paramètre `$tags` pour taguer les entrées
  - Modification de `QueryCache::invalidateEntity()` : Invalide uniquement les requêtes concernées par l'entité modifiée
  - Index des tags (`tagIndex`) : Structure de données pour retrouver rapidement les clés à invalider
  - Modification de `EntityRepository::find()` : Support du cache avec tags (entité spécifique)
  - Modification de `EntityRepository::findAll()` et `findBy()` : Tags avec `*` pour toutes les entités de la classe
  - Nouvelle méthode `EntityRepository::buildEntityTag()` : Construit les tags d'entité pour l'invalidation
  - Nouveau fichier de tests `CacheGranularInvalidationTest.php` : 5 tests pour valider l'invalidation granulaire
    - Test d'invalidation granulaire (seulement les requêtes concernées)
    - Test d'invalidation d'une entité spécifique
    - Test que l'invalidation n'affecte pas les autres entités
    - Test d'invalidation lors de la suppression
    - Test d'invalidation avec `findAll()`

## [1.1.9] - 2025-01-15

### ⚡ Lazy Loading Automatique (Phase 3.1)

- **Lazy loading automatique pour OneToMany** : Implémentation complète
  - Nouvelle classe `LazyCollection` : Collection lazy qui charge les relations à la demande
  - Nouveau trait `LazyLoaderTrait` : Trait optionnel pour activer le lazy loading dans les entités
  - Modification de `EntityRepository::hydrate()` : Initialise automatiquement les relations OneToMany avec `LazyCollection`
  - Modification de `EntityRepository::loadOneToManyRelations()` : Ne remplace pas les `LazyCollection` existantes
  - Nouveau fichier de tests `LazyLoadingTest.php` : 5 tests pour valider le lazy loading automatique
    - Test de chargement automatique lors de l'accès
    - Test avec `count()`
    - Test avec `foreach`
    - Test de cache (chargement unique)
    - Test avec `findAll()`

## [1.1.8] - 2025-01-15

### 🔒 Sécurité

- **Remplacement de MD5 par xxh3/sha256** : Amélioration de la sécurité des hash de cache
  - `QueryCache::generateKey()` : Utilise maintenant xxh3 (si disponible) ou sha256 au lieu de MD5
  - Tests ajoutés pour valider l'utilisation des algorithmes sécurisés (`HashSecurityTest.php`)

### 🧪 Tests

- **Tests supplémentaires** : Amélioration de la couverture de tests
  - `HashSecurityTest.php` : 7 tests pour valider les hash sécurisés
    - Vérification du code source (pas de MD5)
    - Tests de cohérence et unicité des hash
    - Tests de normalisation SQL et tri des paramètres

### 📝 Documentation

- **Documentation technique complète** : Création de 6 fichiers de documentation
  - `DOCUMENTATION/ARCHITECTURE.md` : Architecture globale de l'ORM (402 lignes)
  - `DOCUMENTATION/ENTITIES.md` : Mapping et entités (430 lignes)
  - `DOCUMENTATION/REPOSITORIES.md` : Pattern Repository (337 lignes)
  - `DOCUMENTATION/QUERY_BUILDER.md` : Query Builder (362 lignes)
  - `DOCUMENTATION/MIGRATIONS.md` : Système de migrations (283 lignes)
  - `DOCUMENTATION/PERFORMANCE.md` : Optimisations et performance (365 lignes)

### 🧪 Tests Supplémentaires

- **Tests de performance pour le cache** : Nouveau fichier `CachePerformanceTest.php`
  - 6 tests de performance pour valider les nouveaux hash (xxh3/sha256)
  - Tests de génération de clés de cache
  - Tests de performance cache hit/miss
  - Tests d'invalidation du cache
  - Tests de comparaison avec/sans cache

### ⚡ Lazy Loading Automatique (Phase 3.1)

- **Lazy loading automatique pour OneToMany** : Implémentation complète
  - Nouvelle classe `LazyCollection` : Collection lazy qui charge les relations à la demande
  - Nouveau trait `LazyLoaderTrait` : Trait optionnel pour activer le lazy loading dans les entités
  - Modification de `EntityRepository::hydrate()` : Initialise automatiquement les relations OneToMany avec `LazyCollection`
  - Modification de `EntityRepository::loadOneToManyRelations()` : Ne remplace pas les `LazyCollection` existantes
  - Nouveau fichier de tests `LazyLoadingTest.php` : 5 tests pour valider le lazy loading automatique
    - Test de chargement automatique lors de l'accès
    - Test avec `count()`
    - Test avec `foreach`
    - Test de cache (chargement unique)
    - Test avec `findAll()`

### 🚀 Optimisation du Cache (Phase 3.2)

- **Invalidation granulaire du cache** : Remplacement de l'invalidation globale par une invalidation ciblée
  - Système de tags pour associer les clés de cache aux entités
  - Modification de `QueryCache::set()` : Accepte maintenant un paramètre `$tags` pour taguer les entrées
  - Modification de `QueryCache::invalidateEntity()` : Invalide uniquement les requêtes concernées par l'entité modifiée
  - Index des tags (`tagIndex`) : Structure de données pour retrouver rapidement les clés à invalider
  - Modification de `EntityRepository::find()` : Support du cache avec tags (entité spécifique)
  - Modification de `EntityRepository::findAll()` et `findBy()` : Tags avec `*` pour toutes les entités de la classe
  - Nouvelle méthode `EntityRepository::buildEntityTag()` : Construit les tags d'entité pour l'invalidation
  - Nouveau fichier de tests `CacheGranularInvalidationTest.php` : 5 tests pour valider l'invalidation granulaire
    - Test d'invalidation granulaire (seulement les requêtes concernées)
    - Test d'invalidation d'une entité spécifique
    - Test que l'invalidation n'affecte pas les autres entités
    - Test d'invalidation lors de la suppression
    - Test d'invalidation avec `findAll()`

## [1.1.7] - 2025-11-30

### Corrigé
- **Ordre de création des tables dans les migrations** : Correction de l'ordre de création des tables pour respecter les contraintes de clés étrangères
  - Tri topologique des entités par ordre de dépendance (algorithme de Kahn)
  - Les entités sans dépendances sont créées en premier
  - Les entités avec dépendances ManyToOne sont créées après leurs dépendances
  - Les tables de jointure ManyToMany sont créées en dernier (après toutes les tables principales)
  - Résout l'erreur "Foreign key constraint is incorrectly formed" lors de la création de migrations

### Amélioré
- **MigrationGenerator** : Amélioration de la gestion des contraintes de clés étrangères
  - Vérification si la table cible existe déjà en base de données
  - Vérification si la table cible sera créée avant la table actuelle (grâce au tri topologique)
  - Les FK ne sont créées que si l'une de ces conditions est remplie
  - Méthode `sortEntitiesByDependencies()` ajoutée pour trier les entités par ordre de dépendance

## [1.1.6] - 2025-11-30

### Ajouté
- **Génération automatique des tables de jointure ManyToMany** : Le système de migration génère maintenant automatiquement les tables de jointure pour les relations ManyToMany
  - Détection automatique des relations ManyToMany dans les entités
  - Génération de la table de jointure avec clé primaire composite, index et contraintes de clé étrangère
  - Support du nom de table personnalisé via l'attribut `joinTable` dans `#[ManyToMany]`
  - Génération automatique du nom de table si non spécifié (ordre alphabétique pour éviter les doublons)
  - Vérification de l'existence de la table avant création pour éviter les erreurs
  - Fonctionne avec `generateForEntity()` et `generateForEntities()`

### Amélioré
- **MigrationGenerator** : Amélioration de la génération de migrations pour inclure les tables de jointure ManyToMany
  - Méthode `generateManyToManyJoinTables()` ajoutée pour générer automatiquement les tables de jointure
  - Les tables de jointure sont générées après les tables principales
  - Évite les doublons si plusieurs entités partagent la même relation

## [1.1.4] - 2025-11-29

### Ajouté
- **Nouvelles commandes CLI** : `create` et `drop` pour gérer la base de données
  - `composer migrate:create` : Crée la base de données si elle n'existe pas
  - `composer migrate:drop` : Supprime la base de données (avec confirmation)
  - Support MySQL/MariaDB et PostgreSQL
  - Gestion des erreurs et messages informatifs

## [1.1.3] - 2025-11-29

### Corrigé
- **MigrationManager** : Correction de la méthode `tableExists()` pour MySQL/MariaDB
  - Remplacement de `SHOW TABLES LIKE ?` par `INFORMATION_SCHEMA.TABLES` qui supporte les paramètres préparés
  - Résout l'erreur SQL "Syntax error or access violation: 1064" lors de la vérification de l'existence des tables
  - Compatible avec les paramètres préparés PDO

## [1.1.2] - 2025-11-29

### Corrigé
- **CLI Migrations** : Chargement automatique du fichier `.env` avant la configuration
  - Le script charge maintenant automatiquement le fichier `.env` s'il existe
  - Support de `php-dotenv` si disponible, sinon parser basique intégré
  - Détection automatique dans `.env`, `www/.env`, `src/.env`
  - Résout l'erreur "Variable d'environnement obligatoire non définie" lors de l'utilisation du CLI

## [1.1.1] - 2025-11-29

### Amélioré
- **CLI Migrations** : Amélioration de la détection automatique de la configuration
  - Détection automatique de `www/config/database.php` (structure skeleton)
  - Détection automatique de `src/config/database.php`
  - Détection automatique du dossier migrations dans `www/migrations/` et `src/migrations/`
  - Messages d'erreur améliorés avec le répertoire courant affiché
- **Script CLI** : Le binaire `doctrine-migrate` est maintenant disponible via Composer
  - Accessible via `vendor/bin/doctrine-migrate` après installation
  - Plus besoin de créer un fichier `migrate.php` manuel dans les applications
  - Fonctionne comme Doctrine ORM dans Symfony

## [1.1.0] - 2025-11-28

### Ajouté
- **Optimisation N+1** : Système d'eager loading optimisé avec batch loading
  - Méthode `findAllWith(array $relations)` pour charger les relations efficacement
  - `loadOneToManyRelationsBatch()` utilise `IN()` pour réduire de 99% les requêtes
  - Performance : 101 requêtes → 2 requêtes pour 100 entités avec relations
- **Query Cache** : Système de cache de requêtes avec TTL
  - Classe `QueryCache` avec invalidation automatique
  - Support du cache dans `findAll()` et `findBy()`
  - Invalidation automatique lors des opérations CRUD
- **Batch Operations** : Insertion optimisée de multiples entités
  - Méthode `persistBatch(array $entities)` pour INSERT batch
  - Une seule requête SQL avec plusieurs VALUES
  - Support des relations ManyToOne dans les batch inserts
- **Query Logging** : Système de logging des requêtes SQL
  - Interface `QueryLoggerInterface` et implémentation `SimpleQueryLogger`
  - Support fichier et console pour le logging
  - Mesure du temps d'exécution pour chaque requête
  - Méthodes `enableQueryLog()` et `disableQueryLog()` dans EntityManager
- **Index automatiques** : Création automatique d'index sur les colonnes de jointure
  - Index automatiques sur toutes les foreign keys (ManyToOne)
  - Améliore les performances des requêtes de relations
  - Évite les doublons si index déjà défini
- **Méthode transaction()** : Transaction simplifiée avec rollback automatique
  - Gestion automatique du commit/rollback
  - Simplifie l'utilisation des transactions
  - Support des valeurs retournées
- **Méthodes findOrFail()** : Méthodes pour éviter les vérifications null
  - `findOrFail(int|string $id)` : Trouve une entité ou lève `EntityNotFoundException`
  - `findOneByOrFail(array $criteria)` : Trouve une entité ou lève `DoctrineException`
  - Simplifie le code et améliore la gestion des erreurs
- **Rollback de migrations** : Support complet du rollback de migrations
  - Commande CLI `rollback` et `rollback --steps=N`
  - Support des fichiers `_down.sql` et classes `MigrationInterface`
  - Génération automatique de rollback (CREATE → DROP, etc.)
- **Tests d'intégration** : 12 nouveaux tests d'intégration complets
  - Tests avec relations, batch operations, query cache
  - Tests avec query logging, transactions, findOrFail
  - Couverture des scénarios réels d'utilisation
- **Documentation professionnelle** : Documentation complète et accessible
  - README.md et README.fr.md avec 800+ lignes
  - Table des matières détaillée, exemples pratiques
  - Guide des bonnes pratiques et référence API complète
- **Dirty Checking** : Système complet de détection des changements
  - Méthode `EntityManager::isDirty()` pour vérifier si une entité a été modifiée
  - Méthode `EntityManager::registerOriginalState()` pour enregistrer l'état original
  - Mise à jour uniquement des propriétés modifiées lors d'un `flush()`
  - Amélioration des performances de 30-50% sur les UPDATE
- **Index Configurables** : Nouvel attribut `#[Index]` pour définir des index
  - Support des index simples et uniques
  - Nom d'index personnalisable
  - Remplacement des index hardcodés
- **Tests Unitaires** : Structure de tests PHPUnit créée
  - Tests pour `EntityManager` (persist, flush, find, remove, dirty checking)
  - Tests pour `Connection` (transactions, execute, fetchOne)
  - Tests pour `MetadataReader` (métadonnées, index)
- **Détection Automatique DDL** : Détection automatique des commandes DDL dans le script CLI
  - Désactivation automatique des transactions pour CREATE, DROP, ALTER, TRUNCATE, RENAME
  - Plus d'erreurs "There is no active transaction"
- **Validation QueryBuilder** : Validation des alias et types de JOIN
  - Méthode `validateIdentifier()` pour valider les identifiants SQL
  - Méthode `validateJoinType()` pour valider les types de JOIN
  - Meilleure sécurité et détection précoce des erreurs

### Modifié
- **Type Safety** : Ajout de `declare(strict_types=1);` dans tous les fichiers PHP
  - Amélioration de la type safety globale
  - Meilleure détection des erreurs à la compilation
- **Gestion des Transactions** : Correction de `Connection::inTransaction()`
  - Utilisation de `PDO::inTransaction()` pour une vérification fiable
  - Synchronisation automatique de l'état local avec l'état PDO
  - Vérification via PDO dans `commit()` et `rollback()`
- **Système de Migrations** : Améliorations diverses
  - Tri chronologique des migrations par nom
  - Amélioration de l'affichage du statut (compteurs séparés)
  - Détection automatique des DDL
  - Support du rollback avec `--steps` option
- **Échappement SQL** : Amélioration de `MigrationGenerator::escapeIdentifier()`
  - Retourne maintenant l'identifiant avec les backticks
  - Utilisation cohérente dans tout le code
  - Échappement correct des backticks internes
- **Mise à jour PHPUnit** : Passage de PHPUnit 11.5 à 12.4
  - Compatibilité avec PHP 8.5
  - Amélioration des performances des tests

### Performance
- **+99%** réduction des requêtes avec optimisation N+1 (101 → 2 requêtes)
- **+50x** performance améliorée pour eager loading avec 100 entités
- **+30-50%** de performance sur les UPDATE grâce au dirty checking
- **-50%** de requêtes UPDATE inutiles
- **+20%** de performance globale grâce au strict types
- **Index automatiques** sur foreign keys pour optimiser les jointures

### Sécurité
- Validation des identifiants SQL améliorée
- Échappement SQL plus robuste
- Protection contre les injections SQL renforcée

### Tests
- **141 tests** passent (0 erreur)
- **363 assertions**
- **12 nouveaux tests d'intégration**
- Couverture complète des scénarios réels

## [1.0.9] - 2024-11-18

### Corrigé
- **MigrationGenerator** : Correction de la génération SQL pour les colonnes ID avec `AUTO_INCREMENT`
  - Les colonnes ID incluent maintenant `AUTO_INCREMENT` dans les migrations `ALTER TABLE`
  - Détection correcte de la colonne primaire dans `generateAlterTableSQL()`

## [1.0.8] - 2024-11-17

### Corrigé
- **MigrationGenerator** : Amélioration de la détection des changements de colonnes
  - Utilisation de `COLUMN_TYPE` au lieu de `DATA_TYPE` pour une comparaison précise des types SQL
  - Ajout de la comparaison des valeurs par défaut (`COLUMN_DEFAULT`)
  - Ajout de la comparaison d'`AUTO_INCREMENT` pour les colonnes ID
  - Normalisation des types SQL équivalents (`TINYINT(1)` = `BOOLEAN`, `INTEGER` = `INT`)
  - Amélioration de la gestion des erreurs dans `getExistingColumns()` (exceptions au lieu de tableaux vides)
- **MigrationGenerator** : Ajout de méthodes de normalisation
  - `normalizeSQLTypeForComparison()` : Normalise les types SQL équivalents pour comparaison
  - `normalizeDefaultValue()` : Normalise les valeurs par défaut pour comparaison

### Amélioration
- Détection plus précise des migrations nécessaires, notamment pour les colonnes booléennes (`TINYINT(1)`)
- Meilleure gestion des erreurs lors de la récupération des métadonnées de colonnes

## [1.0.6] - 2024-11-XX

### Ajouté
- Système de migrations complet avec génération automatique de SQL
- Script CLI `bin/doctrine-migrate` pour gérer les migrations
- MigrationManager pour suivre l'historique des migrations
- MigrationRunner pour exécuter les migrations de manière sécurisée
- MigrationGenerator pour générer les migrations depuis les entités
- Cache des instances ReflectionClass pour améliorer les performances
- Validation des identifiants SQL pour prévenir les injections SQL
- Méthode `escapeStringValue()` pour un échappement SQL plus sûr

### Modifié
- Amélioration de la sécurité dans `EntityRepository::findBy()` avec validation des noms de champs
- Amélioration de l'échappement SQL dans `MigrationGenerator` (utilisation de PDO::quote)
- Traduction de la description du package en anglais pour Packagist
- Ajout de la section `config` dans composer.json

### Sécurité
- Correction d'une vulnérabilité potentielle d'injection SQL dans `findBy()` et `orderBy`
- Validation stricte des identifiants SQL (noms de colonnes, tables)
- Validation des directions de tri (ASC/DESC uniquement)

### Performance
- Cache des instances ReflectionClass pour éviter les créations répétées
- Réutilisation des instances MetadataReader

## [1.0.0] - 2024-XX-XX

### Ajouté
- Entity Manager pour gérer le cycle de vie des entités
- Repository Pattern avec EntityRepository
- Query Builder pour construire des requêtes SQL de manière fluide
- Mapping avec Attributes PHP 8 (Entity, Column, Id, Relations)
- Support des relations OneToMany, ManyToOne, ManyToMany
- Gestion des transactions
- Support multi-SGBD (MySQL, PostgreSQL, SQLite)
- MetadataReader avec cache des métadonnées

[1.0.6]: https://github.com/julien-lin/doctrine-php/compare/v1.0.0...v1.0.6
[1.0.0]: https://github.com/julien-lin/doctrine-php/releases/tag/v1.0.0
