<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$page_title = 'Add Internship Application';
$db = new Database();

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $db->query('INSERT INTO internship_applications (
            full_name, email, phone, date_of_birth, gender,
            school_name, school_level, school_combination, current_gpa, expected_graduation,
            emergency_contact_name, emergency_contact_phone, emergency_contact_relationship,
            province, district, sector, cell,
            preferred_track, preferred_duration, preferred_start_date,
            programming_languages, frameworks_known, computer_skills, github_profile, portfolio_url,
            previous_internships, motivation_letter,
            payment_amount, payment_method, payment_phone, payment_reference, payment_screenshot,
            payment_status, application_status, admin_notes, entry_source
        ) VALUES (
            :full_name, :email, :phone, :date_of_birth, :gender,
            :school_name, :school_level, :school_combination, :current_gpa, :expected_graduation,
            :emergency_contact_name, :emergency_contact_phone, :emergency_contact_relationship,
            :province, :district, :sector, :cell,
            :preferred_track, :preferred_duration, :preferred_start_date,
            :programming_languages, :frameworks_known, :computer_skills, :github_profile, :portfolio_url,
            :previous_internships, :motivation_letter,
            :payment_amount, :payment_method, :payment_phone, :payment_reference, :payment_screenshot,
            :payment_status, :application_status, :admin_notes, :entry_source
        )');
        
        // Bind all parameters
        $db->bind(':full_name', $_POST['full_name']);
        $db->bind(':email', $_POST['email']);
        $db->bind(':phone', $_POST['phone']);
        $db->bind(':date_of_birth', $_POST['date_of_birth']);
        $db->bind(':gender', $_POST['gender']);
        $db->bind(':school_name', $_POST['school_name']);
        $db->bind(':school_level', $_POST['school_level']);
        $db->bind(':school_combination', $_POST['school_combination']);
        $db->bind(':current_gpa', $_POST['current_gpa'] ?? null);
        $db->bind(':expected_graduation', $_POST['expected_graduation'] ?? null);
        $db->bind(':emergency_contact_name', $_POST['emergency_contact_name']);
        $db->bind(':emergency_contact_phone', $_POST['emergency_contact_phone']);
        $db->bind(':emergency_contact_relationship', $_POST['emergency_contact_relationship']);
        $db->bind(':province', $_POST['province']);
        $db->bind(':district', $_POST['district']);
        $db->bind(':sector', $_POST['sector']);
        $db->bind(':cell', $_POST['cell']);
        $db->bind(':preferred_track', $_POST['preferred_track']);
        $db->bind(':preferred_duration', $_POST['preferred_duration']);
        $db->bind(':preferred_start_date', $_POST['preferred_start_date']);
        
        // Handle JSON fields
        $programming_languages = !empty($_POST['programming_languages']) ? json_encode(explode(',', $_POST['programming_languages'])) : null;
        $frameworks_known = !empty($_POST['frameworks_known']) ? json_encode(explode(',', $_POST['frameworks_known'])) : null;
        
        $db->bind(':programming_languages', $programming_languages);
        $db->bind(':frameworks_known', $frameworks_known);
        $db->bind(':computer_skills', $_POST['computer_skills'] ?: null);
        $db->bind(':github_profile', $_POST['github_profile'] ?: null);
        $db->bind(':portfolio_url', $_POST['portfolio_url'] ?: null);
        $db->bind(':previous_internships', $_POST['previous_internships'] ?? null);
        $db->bind(':motivation_letter', $_POST['motivation_letter']);
        $db->bind(':payment_amount', $_POST['payment_amount'] ?: 30000.00);
        $db->bind(':payment_method', $_POST['payment_method']);
        $db->bind(':payment_phone', $_POST['payment_phone'] ?? null);
        $db->bind(':payment_reference', $_POST['payment_reference'] ?? null);
        $db->bind(':payment_screenshot', 'uploads/payments/placeholder.jpg'); // Placeholder
        $db->bind(':payment_status', $_POST['payment_status']);
        $db->bind(':application_status', $_POST['application_status']);
        $db->bind(':admin_notes', $_POST['admin_notes'] ?: null);
        $db->bind(':entry_source', 'Admin');
        
        if ($db->execute()) {
            $success = true;
        } else {
            $error = 'Failed to create application';
        }
    } catch (Exception $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="main-content">
    <div class="max-w-4xl mx-auto p-4 sm:p-6">
        <!-- Header -->
        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-2xl p-6 mb-6 border border-purple-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">Add Internship Application</h1>
                        <p class="text-slate-600">Create a new internship application manually</p>
                    </div>
                </div>
                <a href="index.php" class="inline-flex items-center px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back
                </a>
            </div>
        </div>

        <?php if ($success): ?>
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-green-800 font-medium">Application created successfully!</p>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-red-800 font-medium"><?php echo htmlspecialchars($error); ?></p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" class="space-y-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Personal Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Full Name *</label>
                        <input type="text" name="full_name" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Email *</label>
                        <input type="email" name="email" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Phone *</label>
                        <input type="tel" name="phone" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Date of Birth *</label>
                        <input type="date" name="date_of_birth" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Gender *</label>
                        <select name="gender" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Academic Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">School Name *</label>
                        <input type="text" name="school_name" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">School Level *</label>
                        <select name="school_level" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <option value="">Select Level</option>
                            <option value="L3">L3</option>
                            <option value="L4">L4</option>
                            <option value="L5">L5</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">School Combination *</label>
                        <select name="school_combination" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <option value="">Select Combination</option>
                            <option value="Software Development">Software Development</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Web Development">Web Development</option>
                            <option value="Mobile App Development">Mobile App Development</option>
                            <option value="Database Management">Database Management</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Current GPA</label>
                        <input type="number" step="0.01" min="0" max="4" name="current_gpa" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Emergency Contact</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Contact Name *</label>
                        <input type="text" name="emergency_contact_name" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Contact Phone *</label>
                        <input type="tel" name="emergency_contact_phone" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Relationship *</label>
                        <select name="emergency_contact_relationship" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <option value="">Select Relationship</option>
                            <option value="Parent">Parent</option>
                            <option value="Guardian">Guardian</option>
                            <option value="Sibling">Sibling</option>
                            <option value="Relative">Relative</option>
                            <option value="Friend">Friend</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Address -->
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Address Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Province *</label>
                        <input type="text" name="province" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">District *</label>
                        <input type="text" name="district" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Sector *</label>
                        <input type="text" name="sector" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Cell *</label>
                        <input type="text" name="cell" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                </div>
            </div>

            <!-- Internship Preferences -->
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Internship Preferences</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Preferred Track *</label>
                        <select name="preferred_track" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <option value="">Select Track</option>
                            <option value="Frontend Development">Frontend Development</option>
                            <option value="Backend Development">Backend Development</option>
                            <option value="Full-Stack Development">Full-Stack Development</option>
                            <option value="Mobile App Development">Mobile App Development</option>
                            <option value="Database Development">Database Development</option>
                            <option value="DevOps Engineering">DevOps Engineering</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Duration *</label>
                        <select name="preferred_duration" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <option value="">Select Duration</option>
                            <option value="1 Month">1 Month</option>
                            <option value="2 Months">2 Months</option>
                            <option value="3 Months">3 Months</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Start Date *</label>
                        <input type="date" name="preferred_start_date" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                </div>
            </div>

            <!-- Skills -->
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Skills & Experience</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Programming Languages (comma-separated)</label>
                        <input type="text" name="programming_languages" placeholder="JavaScript, PHP, Python" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Frameworks (comma-separated)</label>
                        <input type="text" name="frameworks_known" placeholder="React, Laravel, Node.js" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Computer Skills</label>
                        <textarea name="computer_skills" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">GitHub Profile</label>
                            <input type="url" name="github_profile" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Portfolio URL</label>
                            <input type="url" name="portfolio_url" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Motivation Letter -->
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Motivation Letter</h2>
                <textarea name="motivation_letter" rows="6" required placeholder="Why do you want to join this internship program?" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"></textarea>
            </div>

            <!-- Payment & Status -->
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Payment & Status</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Payment Amount</label>
                        <input type="number" name="payment_amount" value="30000" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Payment Method *</label>
                        <select name="payment_method" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <option value="">Select Method</option>
                            <option value="Mobile Money">Mobile Money</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Cash">Cash</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Payment Status *</label>
                        <select name="payment_status" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <option value="Pending">Pending</option>
                            <option value="Verified">Verified</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Application Status *</label>
                        <select name="application_status" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <option value="Payment Pending">Payment Pending</option>
                            <option value="Under Review">Under Review</option>
                            <option value="Accepted">Accepted</option>
                            <option value="Rejected">Rejected</option>
                            <option value="Waitlisted">Waitlisted</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Admin Notes</label>
                    <textarea name="admin_notes" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"></textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="index.php" class="px-6 py-3 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors">Cancel</a>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-600 text-white rounded-lg hover:from-purple-600 hover:to-indigo-700 transition-all duration-200 font-semibold">
                    Create Application
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>