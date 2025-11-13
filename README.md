# Documentation API Products

## 📚 Vue d'ensemble

API REST complète pour la gestion de produits avec opérations CRUD.

**Base URL:** `http://localhost:8000/api/products`

---

## 🔗 Endpoints

### 1. Liste tous les produits

**GET** `/api/products`

Récupère la liste complète des produits.

**Réponse (200 OK):**

```json
{
    "success": true,
    "count": 3,
    "data": [
        {
            "id": 1,
            "name": "Produit A",
            "price": 19.99,
            "in_stock": true,
            "description": "Produit de test A"
        }
    ]
}
```

**Exemple cURL:**

```bash
curl -X GET http://localhost:8000/api/products
```

---

### 2. Récupère un produit

**GET** `/api/products/{id}`

Récupère un produit spécifique par son ID.

**Paramètres:**

-   `id` (integer, path) - ID du produit

**Réponse (200 OK):**

```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Produit A",
        "price": 19.99,
        "in_stock": true,
        "description": "Produit de test A"
    }
}
```

**Réponse (404 Not Found):**

```json
{
    "success": false,
    "message": "Produit non trouvé"
}
```

**Exemple cURL:**

```bash
curl -X GET http://localhost:8000/api/products/1
```

---

### 3. Crée un produit

**POST** `/api/products`

Crée un nouveau produit.

**Body (JSON):**

```json
{
    "name": "Nouveau produit",
    "price": 39.99,
    "in_stock": true,
    "description": "Description du produit"
}
```

**Champs requis:**

-   `name` (string) - Nom du produit
-   `price` (float) - Prix du produit

**Champs optionnels:**

-   `in_stock` (boolean, default: true) - Disponibilité en stock
-   `description` (string, default: "") - Description du produit

**Réponse (201 Created):**

```json
{
    "success": true,
    "message": "Produit créé avec succès",
    "data": {
        "id": 4,
        "name": "Nouveau produit",
        "price": 39.99,
        "in_stock": true,
        "description": "Description du produit"
    }
}
```

**Réponse (400 Bad Request):**

```json
{
    "success": false,
    "message": "Le nom et le prix sont requis"
}
```

**Exemple cURL:**

```bash
curl -X POST http://localhost:8000/api/products \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Nouveau produit",
    "price": 39.99,
    "in_stock": true,
    "description": "Description du produit"
  }'
```

---

### 4. Met à jour un produit (complet)

**PUT** `/api/products/{id}`

Met à jour complètement un produit existant. Tous les champs doivent être fournis.

**Paramètres:**

-   `id` (integer, path) - ID du produit

**Body (JSON):**

```json
{
    "name": "Produit modifié",
    "price": 24.99,
    "in_stock": false,
    "description": "Nouvelle description"
}
```

**Champs requis:**

-   `name` (string) - Nom du produit
-   `price` (float) - Prix du produit

**Réponse (200 OK):**

```json
{
    "success": true,
    "message": "Produit mis à jour avec succès",
    "data": {
        "id": 1,
        "name": "Produit modifié",
        "price": 24.99,
        "in_stock": false,
        "description": "Nouvelle description"
    }
}
```

**Exemple cURL:**

```bash
curl -X PUT http://localhost:8000/api/products/1 \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Produit modifié",
    "price": 24.99,
    "in_stock": false,
    "description": "Nouvelle description"
  }'
```

---

### 5. Met à jour un produit (partiel)

**PATCH** `/api/products/{id}`

Met à jour partiellement un produit. Seuls les champs fournis sont modifiés.

**Paramètres:**

-   `id` (integer, path) - ID du produit

**Body (JSON):**

```json
{
    "price": 24.99
}
```

**Champs optionnels (au moins un requis):**

-   `name` (string)
-   `price` (float)
-   `in_stock` (boolean)
-   `description` (string)

**Réponse (200 OK):**

```json
{
    "success": true,
    "message": "Produit partiellement mis à jour",
    "data": {
        "id": 1,
        "name": "Produit A",
        "price": 24.99,
        "in_stock": true,
        "description": "Produit de test A"
    }
}
```

**Exemple cURL:**

```bash
curl -X PATCH http://localhost:8000/api/products/1 \
  -H "Content-Type: application/json" \
  -d '{"price": 24.99}'
```

---

### 6. Supprime un produit

**DELETE** `/api/products/{id}`

Supprime un produit existant.

**Paramètres:**

-   `id` (integer, path) - ID du produit

**Réponse (200 OK):**

```json
{
    "success": true,
    "message": "Produit supprimé avec succès",
    "data": {
        "id": 1,
        "name": "Produit A",
        "price": 19.99,
        "in_stock": true,
        "description": "Produit de test A"
    }
}
```

**Exemple cURL:**

```bash
curl -X DELETE http://localhost:8000/api/products/1
```

---

### 7. Recherche de produits

**GET** `/api/products/search`

Recherche des produits par nom/description et filtre par disponibilité.

**Query Parameters:**

-   `q` (string, optional) - Terme de recherche (nom ou description)
-   `in_stock` (boolean, optional) - Filtre par disponibilité

**Réponse (200 OK):**

```json
{
    "success": true,
    "count": 2,
    "data": [
        {
            "id": 1,
            "name": "Produit A",
            "price": 19.99,
            "in_stock": true,
            "description": "Produit de test A"
        }
    ]
}
```

**Exemples cURL:**

```bash
# Recherche par terme
curl -X GET "http://localhost:8000/api/products/search?q=Produit"

# Filtre par disponibilité
curl -X GET "http://localhost:8000/api/products/search?in_stock=true"

# Combinaison
curl -X GET "http://localhost:8000/api/products/search?q=Produit&in_stock=true"
```

---

## 📊 Codes de statut HTTP

| Code | Description           |
| ---- | --------------------- |
| 200  | Succès                |
| 201  | Ressource créée       |
| 400  | Requête invalide      |
| 404  | Ressource non trouvée |

---

## 🧪 Collection Postman

**Import rapide:**

1. Ouvrir Postman
2. Importer une nouvelle collection
3. Utiliser l'URL de base: `http://localhost:8000/api/products`
4. Créer les requêtes selon les endpoints ci-dessus

---

## 📝 Notes

-   Les données sont stockées en mémoire statique (reset au redémarrage)
-   Pour une API de production, utiliser Doctrine avec une base de données
-   Les IDs sont auto-incrémentés
-   Tous les endpoints retournent du JSON
-   Content-Type: `application/json` requis pour POST/PUT/PATCH

---

## 🔧 Tester avec HTTPie

```bash
# Liste
http GET localhost:8000/api/products

# Créer
http POST localhost:8000/api/products name="Test" price=19.99

# Mettre à jour
http PATCH localhost:8000/api/products/1 price=29.99

# Supprimer
http DELETE localhost:8000/api/products/1
```
