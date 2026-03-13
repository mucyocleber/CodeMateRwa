<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Edit FAQ';
$db = new Database();

$id = (int)($_GET['id'] ?? 0);
$errors = [];

// Get FAQ
$db->query('SELECT * FROM faqs WHERE id = :id');
$db->bind(':id', $id);
$faq = $db->single();

if (!$faq) {
    header('Location: index.php?error=FAQ not found');
    exit;
}

if ($_POST) {
    $question = trim($_POST['question'] ?? '');
    $answer = trim($_POST['answer'] ?? '');
    $category = $_POST['category'] ?? 'general';
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Validation
    if (empty($question)) $errors[] = 'Question is required';
    if (empty($answer)) $errors[] = 'Answer is required';
    
    if (empty($errors)) {
        try {
            $db->query('UPDATE faqs SET question = :question, answer = :answer, category = :category, sort_order = :sort_order, is_active = :is_active WHERE id = :id');
            $db->bind(':question', $question);
            $db->bind(':answer', $answer);
            $db->bind(':category', $category);
            $db->bind(':sort_order', $sort_order);
            $db->bind(':is_active', $is_active);
            $db->bind(':id', $id);
            
            if ($db->execute()) {
                header('Location: index.php?success=FAQ updated successfully');
                exit;
            } else {
                $errors[] = 'Failed to update FAQ';
            }
        } catch (Exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
} else {
    // Pre-fill form with existing data
    $_POST = $faq;
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="content-area">
        <!-- Page Header -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 mb-1">Edit FAQ</h1>
                    <p class="text-slate-600">Update frequently asked question</p>
                </div>
                <a href="index.php" class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to FAQs
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="p-6">
                <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <svg class="w-5 h-5 text-red-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-red-800 mb-2">Please fix the following errors:</h3>
                            <ul class="text-sm text-red-700 list-disc list-inside">
                                <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <!-- Question -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Question *</label>
                        <input type="text" name="question" value="<?php echo htmlspecialchars($_POST['question'] ?? ''); ?>" 
                               placeholder="Enter the frequently asked question..."
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <!-- Answer -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Answer *</label>
                        <textarea name="answer" rows="6" 
                                  placeholder="Enter the detailed answer..."
                                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required><?php echo htmlspecialchars($_POST['answer'] ?? ''); ?></textarea>
                    </div>

                    <!-- Category and Sort Order -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                            <select name="category" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="general" <?php echo ($_POST['category'] ?? 'general') === 'general' ? 'selected' : ''; ?>>General</option>
                                <option value="services" <?php echo ($_POST['category'] ?? 'general') === 'services' ? 'selected' : ''; ?>>Services</option>
                                <option value="pricing" <?php echo ($_POST['category'] ?? 'general') === 'pricing' ? 'selected' : ''; ?>>Pricing</option>
                                <option value="technical" <?php echo ($_POST['category'] ?? 'general') === 'technical' ? 'selected' : ''; ?>>Technical</option>
                                <option value="partnership" <?php echo ($_POST['category'] ?? 'general') === 'partnership' ? 'selected' : ''; ?>>Partnership</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Sort Order</label>
                            <input type="number" name="sort_order" value="<?php echo htmlspecialchars($_POST['sort_order'] ?? '0'); ?>" 
                                   min="0" placeholder="0"
                                   class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-slate-500 mt-1">Lower numbers appear first</p>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" <?php echo ($_POST['is_active'] ?? 1) ? 'checked' : ''; ?>
                               class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                        <label for="is_active" class="ml-2 text-sm font-medium text-slate-700">Active (visible on website)</label>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end gap-3 pt-6 border-t border-slate-200">
                        <a href="index.php" class="px-6 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Update FAQ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.main-content { background-color: #f8fafc; min-height: 100vh; padding: 0.75rem; }
.content-area { max-width: 800px; margin: 0 auto; }
</style>

<?php include '../includes/notification.php'; ?>
<?php include '../includes/footer.php'; ?>