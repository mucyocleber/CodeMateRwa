
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - AI Training</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-bg: #f4f7f6;
            --secondary-bg: #ffffff;
            --primary-text: #333;
            --accent-color: #0c7489;
            --accent-hover: #13505b;
        }
        body {
            background-color: var(--primary-bg);
            color: var(--primary-text);
            font-family: 'Inter', sans-serif;
        }
        .btn-primary {
            background-color: var(--accent-color);
            color: white;
        }
        .btn-primary:hover {
            background-color: var(--accent-hover);
        }
        .admin-nav a.active {
            background-color: var(--accent-color);
            color: white;
        }
    </style>
</head>
<body>

    <!-- Admin Navigation -->
    <nav class="bg-white shadow-md mb-8">
        <div class="container mx-auto px-6 py-3">
            <div class="flex justify-between items-center">
                <h1 class="text-xl font-bold text-gray-800">Admin Panel</h1>
                <div class="admin-nav flex space-x-4">
                    <a href="/admin/services.html" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100">Services</a>
                    <a href="/admin/ai.html" class="active px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100">AI Training</a>
                    <a href="/admin/portfolio.html" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100">Portfolio</a>
                    <a href="/admin/applicants.html" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100">Applicants</a>
                    <a href="/admin/contact.html" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6 lg:p-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">AI Knowledge Base</h2>
            <p class="text-gray-600 mb-6">Paste all the information you want the AI to know into the box below. The AI will use this text as its sole source of knowledge to answer user questions. Remember to click save after making changes.</p>
            <form id="ai-training-form">
                <div class="mb-4">
                    <textarea id="knowledge-base" rows="20" class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-accent-color" placeholder="Paste your knowledge base content here..."></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" id="save-knowledge-btn" class="btn btn-primary font-bold py-2 px-4 rounded-lg">Save Knowledge Base</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://www.gstatic.com/firebasejs/8.10.0/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.0/firebase-database.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const firebaseConfig = {
              apiKey: "AIzaSyBUaR16zzqjm0A_VAQUMAhxMSklQtz06h4",
              authDomain: "codemate-65ca1.firebaseapp.com",
              databaseURL: "https://codemate-65ca1-default-rtdb.firebaseio.com",
              projectId: "codemate-65ca1",
              storageBucket: "codemate-65ca1.firebasestorage.app",
              messagingSenderId: "510137292285",
              appId: "1:510137292285:web:ffd293e2d263e9700f7594",
              measurementId: "G-MTL9PP9FQ1"
            };
            firebase.initializeApp(firebaseConfig);
            const db = firebase.database();

            const knowledgeBaseTextarea = document.getElementById('knowledge-base');
            const trainingForm = document.getElementById('ai-training-form');
            const saveBtn = document.getElementById('save-knowledge-btn');

            const knowledgeRef = db.ref('aiKnowledgeBase/content');

            // Fetch and display existing knowledge
            const loadKnowledge = async () => {
                try {
                    const snapshot = await knowledgeRef.once('value');
                    const data = snapshot.val();
                    if (data) {
                        knowledgeBaseTextarea.value = data;
                    }
                } catch (error) {
                    console.error("Error loading knowledge base:", error);
                    alert("Could not load knowledge base from Firebase.");
                }
            };

            // Save new knowledge
            trainingForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                saveBtn.disabled = true;
                saveBtn.textContent = 'Saving...';

                try {
                    await knowledgeRef.set(knowledgeBaseTextarea.value);
                    alert('AI Knowledge Base updated successfully!');
                } catch (error) {
                    console.error("Error saving knowledge base:", error);
                    alert("Error: " + error.message);
                } finally {
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Save Knowledge Base';
                }
            });

            // Initial load
            loadKnowledge();
        });
    </script>

</body>
</html>
