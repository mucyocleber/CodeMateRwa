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
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $event_type = $_POST['event_type'];
    $max_participants = $_POST['max_participants'] ?: null;
    $registration_url = $_POST['registration_url'];
    $status = $_POST['status'];
    $user_id = $_SESSION['user_id'];
    
    $db->query('INSERT INTO events (user_id, title, description, event_date, location, event_type, max_participants, registration_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $db->bind(1, $user_id);
    $db->bind(2, $title);
    $db->bind(3, $description);
    $db->bind(4, $event_date);
    $db->bind(5, $location);
    $db->bind(6, $event_type);
    $db->bind(7, $max_participants);
    $db->bind(8, $registration_url);
    $db->bind(9, $status);
    
    if ($db->execute()) {
        header('Location: index.php');
        exit();
    } else {
        $message = 'Error creating event.';
    }
}

$page_title = 'Add Event';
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
                        <div class="form-group full-width">
                            <label for="title">Event Title *</label>
                            <input type="text" id="title" name="title" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="event_type">Event Type *</label>
                            <select id="event_type" name="event_type" required>
                                <option value="workshop">Workshop</option>
                                <option value="hackathon">Hackathon</option>
                                <option value="meetup">Meetup</option>
                                <option value="conference">Conference</option>
                                <option value="training">Training</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="event_date">Event Date & Time *</label>
                            <input type="datetime-local" id="event_date" name="event_date" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="location">Location *</label>
                            <input type="text" id="location" name="location" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="max_participants">Max Participants</label>
                            <input type="number" id="max_participants" name="max_participants">
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" rows="5" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="registration_url">Registration URL</label>
                            <input type="url" id="registration_url" name="registration_url">
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="upcoming">Upcoming</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Event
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