<?php
session_start();

if (isset($_SESSION['profile_incomplete'])) {
    unset($_SESSION['profile_incomplete']);
}

echo json_encode(['success' => true]);
?>