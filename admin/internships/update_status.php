<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$db = new Database();

if (isset($_GET['id'], $_GET['type'], $_GET['status'])) {
    $id = (int)$_GET['id'];
    $type = $_GET['type'];
    $status = $_GET['status'];
    
    if ($type == 'payment' && in_array($status, ['Verified', 'Rejected'])) {
        $db->query('UPDATE internship_applications SET payment_status = :status, payment_verified_at = NOW() WHERE id = :id');
        $db->bind(':status', $status);
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            // Auto-update application status when payment is verified
            if ($status == 'Verified') {
                $db->query('UPDATE internship_applications SET application_status = "Under Review" WHERE id = :id');
                $db->bind(':id', $id);
                $db->execute();
            }
            header('Location: view.php?id=' . $id . '&updated=payment');
        } else {
            header('Location: view.php?id=' . $id . '&error=update_failed');
        }
    } 
    elseif ($type == 'application' && in_array($status, ['Accepted', 'Rejected'])) {
        $db->query('UPDATE internship_applications SET application_status = :status, reviewed_at = NOW() WHERE id = :id');
        $db->bind(':status', $status);
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            header('Location: view.php?id=' . $id . '&updated=application');
        } else {
            header('Location: view.php?id=' . $id . '&error=update_failed');
        }
    } else {
        header('Location: view.php?id=' . $id . '&error=invalid_request');
    }
} else {
    header('Location: index.php');
}
exit;
?>