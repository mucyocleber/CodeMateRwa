<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../index.php');
    exit();
}

$db = new Database();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $slug = strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9 ]/', '', $name)));
    $description = $_POST['description'];
    $short_description = $_POST['short_description'];
    $icon = $_POST['icon'];
    $features = $_POST['features'];
    $technologies = $_POST['technologies'];
    $status = $_POST['status'];
    $sort_order = $_POST['sort_order'];
    
    $db->query('INSERT INTO services (name, slug, description, short_description, icon, features, technologies, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $db->bind(1, $name);
    $db->bind(2, $slug);
    $db->bind(3, $description);
    $db->bind(4, $short_description);
    $db->bind(5, $icon);
    $db->bind(6, $features);
    $db->bind(7, $technologies);
    $db->bind(8, $status);
    $db->bind(9, $sort_order);
    
    if ($db->execute()) {
        header('Location: index.php');
        exit();
    } else {
        $message = 'Error creating service.';
    }
}

$page_title = 'Add Service';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - CodeMateRwa Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include '../includes/header.php'; ?>
        
        <div class="content">
            <?php if ($message): ?>
                <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Service Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="icon">Icon Class *</label>
                            <input type="text" id="icon" name="icon" placeholder="fas fa-code" required>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="short_description">Short Description *</label>
                            <input type="text" id="short_description" name="short_description" required>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="description">Full Description *</label>
                            <textarea id="description" name="description" rows="5" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="features">Features (comma separated)</label>
                            <textarea id="features" name="features" rows="3"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="technologies">Technologies (comma separated)</label>
                            <textarea id="technologies" name="technologies" rows="3"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="sort_order">Sort Order</label>
                            <input type="number" id="sort_order" name="sort_order" value="0">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Service
                        </button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>