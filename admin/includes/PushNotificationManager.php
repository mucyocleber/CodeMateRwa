<?php
class PushNotificationManager {
    private $db;
    private $vapidPublicKey = 'BEl62iUYgUivxIkv69yViEuiBIa40HI0DLLuxazjqAKHSr3txbueJHHieurqDOh_gEsHQVJyr5_7VMMVwG4WkOM';
    private $vapidPrivateKey = 'UzxN9RADzuGiCzRBRR61NpWH6lE6eQ0q2B6WUVuMjak';
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function saveSubscription($adminId, $subscription) {
        $endpoint = $subscription['endpoint'];
        $p256dh = $subscription['keys']['p256dh'];
        $auth = $subscription['keys']['auth'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        // Check if subscription already exists
        $this->db->query('SELECT id FROM push_subscriptions WHERE admin_id = :admin_id AND endpoint = :endpoint');
        $this->db->bind(':admin_id', $adminId);
        $this->db->bind(':endpoint', $endpoint);
        
        if (!$this->db->single()) {
            $this->db->query('INSERT INTO push_subscriptions (admin_id, endpoint, p256dh_key, auth_key, user_agent) VALUES (:admin_id, :endpoint, :p256dh, :auth, :user_agent)');
            $this->db->bind(':admin_id', $adminId);
            $this->db->bind(':endpoint', $endpoint);
            $this->db->bind(':p256dh', $p256dh);
            $this->db->bind(':auth', $auth);
            $this->db->bind(':user_agent', $userAgent);
            return $this->db->execute();
        }
        return true;
    }
    
    public function sendNotificationToAdmin($adminId, $title, $message, $type = 'info') {
        // Save to database
        $this->db->query('INSERT INTO admin_notifications (admin_id, title, message, type) VALUES (:admin_id, :title, :message, :type)');
        $this->db->bind(':admin_id', $adminId);
        $this->db->bind(':title', $title);
        $this->db->bind(':message', $message);
        $this->db->bind(':type', $type);
        $this->db->execute();
        
        // Get push subscriptions for this admin
        $this->db->query('SELECT * FROM push_subscriptions WHERE admin_id = :admin_id');
        $this->db->bind(':admin_id', $adminId);
        $subscriptions = $this->db->resultSet();
        
        foreach ($subscriptions as $subscription) {
            $this->sendPushNotification($subscription, $title, $message);
        }
    }
    
    public function sendNotificationToAllAdmins($title, $message, $type = 'info') {
        // Save to database for all admins
        $this->db->query('INSERT INTO admin_notifications (admin_id, title, message, type) VALUES (NULL, :title, :message, :type)');
        $this->db->bind(':title', $title);
        $this->db->bind(':message', $message);
        $this->db->bind(':type', $type);
        $this->db->execute();
        
        // Get all push subscriptions
        $this->db->query('SELECT * FROM push_subscriptions');
        $subscriptions = $this->db->resultSet();
        
        foreach ($subscriptions as $subscription) {
            $this->sendPushNotification($subscription, $title, $message);
        }
    }
    
    private function sendPushNotification($subscription, $title, $message) {
        $payload = json_encode([
            'title' => $title,
            'message' => $message,
            'url' => '/admin/dashboard.php'
        ]);
        
        $headers = [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($payload),
        ];
        
        // Simple push without VAPID for now (works for testing)
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $subscription['endpoint']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $result = curl_exec($ch);
        curl_close($ch);
        
        return $result;
    }
    
    public function getVapidPublicKey() {
        return $this->vapidPublicKey;
    }
}
?>