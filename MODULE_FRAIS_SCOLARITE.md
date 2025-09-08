# Module de Suivi et Gestion des Frais de Scolarité

## Description
Ce module permet aux administrateurs de gérer les frais de scolarité et de suivre les paiements des élèves.

## Fonctionnalités

### 1. Gestion des Types de Frais
- **Créer des types de frais** : Inscription, trimestres, transport, cantine, etc.
- **Définir les montants** pour chaque type de frais
- **Activer/Désactiver** les frais selon les besoins
- **Organiser par année scolaire** et trimestre

### 2. Enregistrement des Paiements
- **Enregistrer un paiement** pour un élève spécifique
- **Choisir le type de frais** concerné
- **Saisir le montant payé** et la date
- **Ajouter des références** et moyens de paiement
- **Gérer les statuts** : payé, en attente, annulé

### 3. Suivi et Rapports
- **Suivi par classe** : Voir tous les élèves d'une classe avec leurs paiements
- **Suivi par élève** : Détail des paiements pour chaque élève
- **Statistiques globales** : Total attendu, payé, restant
- **Progression des paiements** avec graphiques

## Structure de la Base de Données

### Table `frais_scolarites`
- `id` : Identifiant unique
- `libelle` : Nom du type de frais (ex: "Inscription", "Trimestre 1")
- `montant` : Montant en FCFA
- `annee_scolaire` : Année scolaire (ex: "2024-2025")
- `trimestre` : Trimestre concerné (optionnel)
- `description` : Description détaillée
- `actif` : Statut actif/inactif
- `created_at`, `updated_at` : Timestamps

### Table `paiements`
- `id` : Identifiant unique
- `user_id` : ID de l'élève (clé étrangère vers users)
- `frais_scolarite_id` : ID du type de frais (clé étrangère)
- `montant` : Montant payé
- `date` : Date du paiement
- `reference` : Référence du paiement (optionnel)
- `moyen_paiement` : Moyen utilisé (Espèces, Virement, etc.)
- `statut` : Statut du paiement (payé, en_attente, annulé)
- `created_at`, `updated_at` : Timestamps

## Routes Disponibles

### Frais Scolaires
- `GET /admin/frais` : Liste des frais scolaires
- `GET /admin/frais/create` : Formulaire de création
- `POST /admin/frais` : Enregistrer un nouveau frais
- `GET /admin/frais/{id}` : Détail d'un frais
- `GET /admin/frais/{id}/edit` : Formulaire d'édition
- `PUT /admin/frais/{id}` : Mettre à jour un frais
- `DELETE /admin/frais/{id}` : Supprimer un frais
- `PATCH /admin/frais/{id}/toggle` : Activer/Désactiver un frais

### Paiements
- `GET /admin/paiements` : Liste des paiements
- `GET /admin/paiements/create` : Formulaire de création
- `POST /admin/paiements` : Enregistrer un nouveau paiement
- `GET /admin/paiements/{id}/edit` : Formulaire d'édition
- `PUT /admin/paiements/{id}` : Mettre à jour un paiement
- `DELETE /admin/paiements/{id}` : Supprimer un paiement

### Suivi et Statistiques
- `GET /admin/paiements/suivi-classe` : Suivi par classe
- `GET /admin/paiements/suivi-eleve` : Suivi par élève
- `GET /admin/paiements/statistiques` : Statistiques globales

## Installation et Configuration

### 1. Exécuter les Migrations
```bash
php artisan migrate
```

### 2. Exécuter les Seeders
```bash
php artisan db:seed --class=FraisScolariteSeeder
```

### 3. Accéder au Module
- Connectez-vous en tant qu'administrateur
- Allez dans le menu admin
- Cliquez sur "Frais Scolaires" ou "Paiements"

## Utilisation

### Créer un Type de Frais
1. Aller dans **Admin > Frais Scolaires**
2. Cliquer sur **"Nouveau Frais"**
3. Remplir le formulaire :
   - Libellé (ex: "Inscription")
   - Montant en FCFA
   - Année scolaire
   - Trimestre (optionnel)
   - Description
4. Cliquer sur **"Enregistrer"**

### Enregistrer un Paiement
1. Aller dans **Admin > Paiements**
2. Cliquer sur **"Nouveau Paiement"**
3. Remplir le formulaire :
   - Sélectionner l'élève
   - Choisir le type de frais
   - Saisir le montant payé
   - Choisir la date
   - Ajouter référence et moyen de paiement
4. Cliquer sur **"Enregistrer le Paiement"**

### Consulter les Suivis
1. **Suivi par Classe** : Voir tous les élèves d'une classe avec leurs paiements
2. **Suivi par Élève** : Détail des paiements pour chaque élève
3. **Statistiques** : Vue d'ensemble avec graphiques

## Exemples de Données

### Types de Frais Typiques
- **Inscription** : 50 000 FCFA (annuel)
- **Trimestre 1** : 75 000 FCFA
- **Trimestre 2** : 75 000 FCFA
- **Trimestre 3** : 75 000 FCFA
- **Transport** : 25 000 FCFA (annuel)
- **Cantine** : 30 000 FCFA (annuel)

### Moyens de Paiement
- Espèces
- Virement bancaire
- Chèque
- Mobile Money

## Notes Importantes

1. **Sécurité** : Seuls les administrateurs peuvent accéder à ce module
2. **Validation** : Tous les champs obligatoires sont validés
3. **Historique** : Les paiements ne sont jamais supprimés définitivement
4. **Flexibilité** : Les frais peuvent être activés/désactivés selon les besoins
5. **Rapports** : Possibilité d'exporter les données (fonctionnalité future)

## Support et Maintenance

Pour toute question ou problème :
1. Vérifier les logs Laravel
2. S'assurer que les migrations sont à jour
3. Vérifier les permissions des utilisateurs
4. Contacter l'équipe de développement
