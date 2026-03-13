<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test AI Chat - CodeMateRwa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #0c7489;
            text-align: center;
        }
        .instructions {
            background: #e6f7f3;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .test-button {
            background: #0c7489;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            display: block;
            margin: 20px auto;
        }
        .test-button:hover {
            background: #13505b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>AI Chat Test Page</h1>
        
        <div class="instructions">
            <h3>🤖 AI Chat Widget Test</h3>
            <p>This page is for testing the AI chat functionality. You should see a chat button in the bottom-right corner of the page.</p>
            
            <h4>How to test:</h4>
            <ol>
                <li>Look for the chat button (🤖) in the bottom-right corner</li>
                <li>Click on it to open the chat window</li>
                <li>Type a message and press Enter or click Send</li>
                <li>The AI should respond based on the knowledge base content</li>
            </ol>
            
            <h4>Sample questions to try:</h4>
            <ul>
                <li>"What services do you offer?"</li>
                <li>"How can I contact CodeMateRwa?"</li>
                <li>"What are your business hours?"</li>
                <li>"Tell me about your web development services"</li>
            </ul>
        </div>
        
        <button class="test-button" onclick="openChat()">Open Chat Widget</button>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="admin/ai-training.php" style="color: #0c7489;">Go to Admin AI Training</a> | 
            <a href="index.php" style="color: #0c7489;">Back to Homepage</a>
        </div>
    </div>

    <!-- Include AI Chat Widget -->
    <?php include 'includes/ai-chat-widget.php'; ?>
    
    <script>
        function openChat() {
            const chatButton = document.getElementById('chat-button');
            if (chatButton) {
                chatButton.click();
            } else {
                alert('Chat widget not found. Please check if the widget is properly loaded.');
            }
        }
    </script>
</body>
</html>