<?php
session_start();


if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: index.php");
    exit();
}

// Pull flash errors/old input from session then clear them
$form_errors = $_SESSION['form_errors'] ?? [];
$form_old    = $_SESSION['form_old']    ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Product – Yan's Pizza</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        .admin-form-page {
            min-height: 100vh;
            background: var(--dark-brown);
            padding: 40px;
            display: flex;
            justify-content: center;
        }
        .admin-form-card {
            background: #2C1A0E;
            border: 1px solid rgba(200,136,42,0.25);
            border-radius: 12px;
            padding: 36px 40px;
            width: 100%;
            max-width: 520px;
            height: fit-content;
        }
        .admin-form-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: #FFF8EE;
            margin-bottom: 28px;
        }
        .admin-form-card label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #8A7060;
            margin-bottom: 6px;
            margin-top: 18px;
        }
        .admin-form-card label:first-of-type { margin-top: 0; }
        .admin-form-card input,
        .admin-form-card textarea {
            width: 100%;
            padding: 10px 14px;
            background: #1E1108;
            border: 1px solid rgba(200,136,42,0.3);
            border-radius: 5px;
            color: #EDD9BB;
            font-family: 'Lato', sans-serif;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
        }
        .admin-form-card input.input-error {
            border-color: #C0392B;
        }
        .admin-form-card input:focus,
        .admin-form-card textarea:focus {
            border-color: var(--accent-gold);
        }
        .admin-form-card textarea {
            height: 80px;
            resize: vertical;
        }
        .admin-form-card button {
            width: 100%;
            margin-top: 24px;
            padding: 13px;
            background: var(--accent-gold);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            font-family: 'Lato', sans-serif;
            transition: background 0.2s;
        }
        .admin-form-card button:hover { background: #E8A84A; }
        .back-link {
            display: inline-block;
            color: #8A7060;
            font-size: 13px;
            text-decoration: none;
            margin-bottom: 20px;
        }
        .back-link:hover { color: #E8A84A; }
        .error-box {
            background: rgba(192,57,43,0.12);
            border: 1px solid rgba(192,57,43,0.35);
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 20px;
        }
        .error-box p {
            color: #E74C3C;
            font-size: 13px;
            margin: 0 0 4px;
            line-height: 1.5;
        }
        .error-box p:last-child { margin-bottom: 0; }
        .field-hint {
            font-size: 11px;
            color: #5A4535;
            margin-top: 4px;
        }
        /* Category suggestion datalist */
        input[list]::-webkit-calendar-picker-indicator { display: none; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Yan's Pizza</h2>
    <div class="nav-links">
        <a href="products.php">Menu</a>
        <a href="orderAdmin.php">Customer Orders</a>
        <a href="create.php">+ Add Product</a>
        <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['user']['name']) ?>)</a>
    </div>
</div>

<div class="admin-form-page">
    <div class="admin-form-card">
        <a href="products.php" class="back-link">← Back to Menu</a>
        <h2>Add New Product</h2>

        <?php if(!empty($form_errors)): ?>
        <div class="error-box">
            <?php foreach($form_errors as $err): ?>
            <p>⚠️ <?= htmlspecialchars($err) ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form action="store.php" method="POST" novalidate>
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name"
                   placeholder="e.g. Pepperoni Pizza"
                   value="<?= htmlspecialchars($form_old['name'] ?? '') ?>"
                   class="<?= in_array('Product name is required.', $form_errors) ? 'input-error' : '' ?>"
                   required>

            <label for="description">Description</label>
            <textarea id="description" name="description"
                      placeholder="e.g. Classic pepperoni with mozzarella..."><?= htmlspecialchars($form_old['description'] ?? '') ?></textarea>

            <label for="price">Price (₱)</label>
            <input type="number" step="0.01" min="0" id="price" name="price"
                   placeholder="0.00"
                   value="<?= htmlspecialchars($form_old['price'] ?? '') ?>"
                   class="<?= in_array('A valid price is required (must be 0 or greater).', $form_errors) ? 'input-error' : '' ?>"
                   required>

            <label for="category">Category</label>
            <?php
            // Pull existing categories so admin can pick from them or type a new one
            $cat_result = mysqli_query($conn, "SELECT DISTINCT category FROM products ORDER BY category");
            ?>
            <input type="text" id="category" name="category"
                   placeholder="e.g. Pizza, Drinks, Sides"
                   list="category-list"
                   value="<?= htmlspecialchars($form_old['category'] ?? '') ?>"
                   class="<?= in_array('Category is required.', $form_errors) ? 'input-error' : '' ?>"
                   required>
            <datalist id="category-list">
                <?php while($cat = mysqli_fetch_assoc($cat_result)): ?>
                <option value="<?= htmlspecialchars($cat['category']) ?>">
                <?php endwhile; ?>
            </datalist>
            <div class="field-hint">Tip: Type a new category name or pick an existing one from the list.</div>

            <label for="stock">Stock</label>
            <input type="number" min="0" id="stock" name="stock"
                   placeholder="0"
                   value="<?= htmlspecialchars($form_old['stock'] ?? '') ?>"
                   class="<?= in_array('Stock must be a whole number (0 or greater).', $form_errors) ? 'input-error' : '' ?>"
                   required>

            <button type="submit">Save Product</button>
        </form>
    </div>
</div>

</body>
</html>