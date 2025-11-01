<?php
session_start();
require 'config.php';



$message = "";
$editMode = false;
$productToEdit = [];

// Handle product actions (add, edit, delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $imageUrl = $_POST['image_url'];
        $stockQuantity = $_POST['stock_quantity'];
        $categoryId = $_POST['category_id'];

        $stmt = $pdo->prepare("INSERT INTO products (`NAME`, description, price, image_url, stock_quantity, category_id) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $description, $price, $imageUrl, $stockQuantity, $categoryId])) {
            $message = "Produit ajouté avec succès.";
        } else {
            $message = "Erreur lors de l'ajout du produit.";
        }
    } elseif (isset($_POST['edit_product'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $imageUrl = $_POST['image_url'];
        $stockQuantity = $_POST['stock_quantity'];
        $categoryId = $_POST['category_id'];

        $stmt = $pdo->prepare("UPDATE products SET `NAME` = ?, description = ?, price = ?, image_url = ?, stock_quantity = ?, category_id = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $price, $imageUrl, $stockQuantity, $categoryId, $id])) {
            $message = "Produit modifié avec succès.";
        } else {
            $message = "Erreur lors de la modification du produit.";
        }
    } elseif (isset($_POST['delete_product'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt->execute([$id])) {
            $message = "Produit supprimé avec succès.";
        } else {
            $message = "Erreur lors de la suppression du produit.";
        }
    }
}

// Check for edit mode
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editMode = true;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $productToEdit = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$productToEdit) {
        $editMode = false;
    }
}

// Fetch all products and categories
$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration des produits</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #333;
            font-size: 2em;
        }

        .logout-btn {
            background-color: #dc3545;
            color: #fff;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #c82333;
        }

        .form-container, .products-table {
            background-color: #f9f9f9;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 1px solid #e0e0e0;
        }

        h2 {
            color: #555;
            text-align: center;
            margin-top: 0;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        form label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #666;
        }

        form input, form textarea, form select {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }

        form input:focus, form textarea:focus, form select:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #218838;
        }

        .cancel-btn {
            background-color: #6c757d;
            margin-left: 10px;
        }

        .cancel-btn:hover {
            background-color: #5a6268;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #e0e0e0;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f8f8f8;
        }

        .actions {
            display: flex;
            gap: 5px;
        }

        .actions button {
            padding: 8px 12px;
            font-size: 0.9em;
        }

        .edit-btn {
            background-color: #007bff;
        }

        .edit-btn:hover {
            background-color: #0056b3;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        .message {
            text-align: center;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Administration des produits</h1>
    </div>

    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <h2><?php echo $editMode ? "Modifier un produit" : "Ajouter un nouveau produit"; ?></h2>
        <form method="post" action="admin.php">
            <?php if ($editMode): ?>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($productToEdit['id']); ?>">
            <?php endif; ?>

            <label for="name">Nom du produit:</label>
            <input type="text" id="name" name="name"
                   value="<?php echo htmlspecialchars($productToEdit['NAME'] ?? ''); ?>" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description"
                      rows="4"><?php echo htmlspecialchars($productToEdit['description'] ?? ''); ?></textarea>

            <label for="price">Prix:</label>
            <input type="number" id="price" name="price" step="0.01"
                   value="<?php echo htmlspecialchars($productToEdit['price'] ?? ''); ?>" required>

            <label for="image_url">URL de l'image:</label>
            <input type="text" id="image_url" name="image_url"
                   value="<?php echo htmlspecialchars($productToEdit['image_url'] ?? ''); ?>">

            <label for="stock_quantity">Quantité en stock:</label>
            <input type="number" id="stock_quantity" name="stock_quantity"
                   value="<?php echo htmlspecialchars($productToEdit['stock_quantity'] ?? ''); ?>" required>

            <label for="category_id">Catégorie:</label>
            <select id="category_id" name="category_id">
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo htmlspecialchars($category['id']); ?>" <?php echo ($productToEdit['category_id'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['NAME']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div style="display: flex; gap: 10px; margin-top: 15px;">
                <button type="submit" name="<?php echo $editMode ? "edit_product" : "add_product"; ?>">
                    <?php echo $editMode ? "Modifier le produit" : "Ajouter le produit"; ?>
                </button>
                <?php if ($editMode): ?>
                    <a href="admin.php" style="text-decoration: none;">
                        <button type="button" class="cancel-btn">Annuler</button>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="products-table">
        <h2>Liste des produits</h2>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Catégorie</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['id']); ?></td>
                    <td><img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="Product Image"
                             style="width: 50px; height: auto;"></td>
                    <td><?php echo htmlspecialchars($product['NAME']); ?></td>
                    <td>$<?php echo htmlspecialchars($product['price']); ?></td>
                    <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                    <td><?php echo htmlspecialchars($product['stock_quantity']); ?></td>
                    <td class="actions">
                        <a href="admin.php?action=edit&id=<?php echo htmlspecialchars($product['id']); ?>">
                            <button class="edit-btn">Modifier</button>
                        </a>
                        <form method="post" action="admin.php"
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit?');">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">
                            <input type="hidden" name="delete_product">
                            <button type="submit" class="delete-btn">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>