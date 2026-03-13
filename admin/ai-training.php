<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';

$page_title = 'AI Training';
$db = new Database();

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_knowledge') {
    $knowledge_content = $_POST['knowledge_content'] ?? '';
    
    try {
        // Check if knowledge base record exists
        $db->query('SELECT id FROM ai_knowledge_base LIMIT 1');
        $existing = $db->single();
        
        if ($existing) {
            // Update existing record
            $db->query('UPDATE ai_knowledge_base SET content = :content, updated_at = NOW() WHERE id = :id');
            $db->bind(':content', $knowledge_content);
            $db->bind(':id', $existing['id']);
        } else {
            // Insert new record
            $db->query('INSERT INTO ai_knowledge_base (content, created_at, updated_at) VALUES (:content, NOW(), NOW())');
            $db->bind(':content', $knowledge_content);
        }
        
        if ($db->execute()) {
            $success = 'AI Knowledge Base updated successfully!';
        } else {
            $error = 'Failed to update knowledge base.';
        }
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Get current knowledge base content
$current_content = '';
try {
    $db->query('SELECT content FROM ai_knowledge_base ORDER BY updated_at DESC LIMIT 1');
    $result = $db->single();
    if ($result) {
        $current_content = $result['content'];
    }
} catch (Exception $e) {
    // Table might not exist yet, we'll create it
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="content-area">
        <!-- Header -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">AI Training</h1>
                    <p class="text-slate-600">Manage the AI knowledge base for customer support</p>
                </div>
                <a href="dashboard.php" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors text-sm">
                    ← Back to Dashboard
                </a>
            </div>
        </div>

        <!-- Notifications -->
        <?php if ($success): ?>
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
            <div class="flex items-center">
                <span class="text-green-500 mr-2">✓</span>
                <?php echo htmlspecialchars($success); ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
            <div class="flex items-center">
                <span class="text-red-500 mr-2">✗</span>
                <?php echo htmlspecialchars($error); ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- AI Knowledge Base Form -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">AI Knowledge Base</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Enter all the information you want the AI to know. The AI will use this content to answer customer questions on your website.
                </p>
            </div>
            
            <form method="POST" class="p-6">
                <input type="hidden" name="action" value="update_knowledge">
                
                <div class="mb-6">
                    <label for="knowledge_content" class="block text-sm font-medium text-slate-700 mb-2">
                        Knowledge Base Content
                    </label>
                    <textarea 
                        id="knowledge_content" 
                        name="knowledge_content" 
                        rows="20" 
                        class="w-full p-4 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-vertical"
                        placeholder="Enter your company information, services, policies, FAQs, and any other information the AI should know to help customers..."
                    ><?php echo htmlspecialchars($current_content); ?></textarea>
                    <p class="text-xs text-slate-500 mt-2">
                        💡 Tip: Include information about your services, pricing, contact details, company policies, and frequently asked questions.
                    </p>
                </div>

                <div class="flex justify-end">
                    <button 
                        type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors"
                    >
                        💾 Save Knowledge Base
                    </button>
                </div>
            </form>
        </div>

        <!-- Usage Instructions -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mt-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-3">How to Use AI Training</h3>
            <div class="space-y-2 text-sm text-blue-800">
                <p><strong>1. Add Your Content:</strong> Paste all relevant information about your company, services, and policies in the text area above.</p>
                <p><strong>2. Save Changes:</strong> Click "Save Knowledge Base" to update the AI's knowledge.</p>
                <p><strong>3. Test the AI:</strong> Visit your website and use the chat widget to test how the AI responds to customer questions.</p>
                <p><strong>4. Update Regularly:</strong> Keep the knowledge base current by updating it whenever you have new services, policies, or information.</p>
            </div>
        </div>
    </div>
</div>

<style>
.main-content { 
    background-color: #f8fafc; 
    min-height: 100vh; 
    padding: 0.75rem; 
}
.content-area { 
    max-width: 1200px; 
    margin: 0 auto; 
}
</style>

<?php include 'includes/footer.php'; ?>