<!-- AI Chat Widget -->
<div id="ai-chat-widget">
    <!-- Chat Button -->
    <div id="chat-button" class="chat-button">
        <span class="chat-icon">🤖</span>
        <span class="chat-text">Chat with us</span>
    </div>
    
    <!-- Chat Window -->
    <div id="chat-window" class="chat-window">
        <div class="chat-header">
            <div class="chat-header-info">
                <div class="chat-avatar">🤖</div>
                <div class="chat-header-text">
                    <div class="chat-title">CodeMateRwa AI</div>
                    <div class="chat-status">• Online</div>
                </div>
            </div>
            <div class="chat-controls">
                <button id="clear-chat" class="clear-chat" title="Clear Chat">🗑️</button>
                <button id="close-chat" class="close-chat">×</button>
            </div>
        </div>
        
        <div id="chat-messages" class="chat-messages">
            <div class="message ai-message">
                <div class="message-avatar">🤖</div>
                <div class="message-content">
                    Hello! We're CodeMateRwa's AI assistant. We're here to help you learn about our services, projects, and how we can support your development needs. What would you like to know?
                </div>
            </div>
        </div>
        
        <div class="chat-input-container">
            <input type="text" id="chat-input" placeholder="Type your message..." maxlength="500">
            <button id="send-message" class="send-button">
                <span class="send-icon">➤</span>
            </button>
        </div>
    </div>
</div>

<style>
#ai-chat-widget {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

.chat-button {
    background: linear-gradient(135deg, #0c7489 0%, #13505b 100%);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 15px 20px;
    cursor: pointer;
    box-shadow: 0 8px 32px rgba(12, 116, 137, 0.3);
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.chat-button:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 12px 40px rgba(12, 116, 137, 0.4);
}

.chat-icon {
    font-size: 20px;
    animation: bounce 2s infinite;
}

.chat-text {
    font-weight: 600;
    font-size: 14px;
    white-space: nowrap;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-5px); }
    60% { transform: translateY(-3px); }
}

.chat-window {
    position: absolute;
    bottom: 80px;
    right: 0;
    width: 400px;
    height: 600px;
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(25px);
    border-radius: 24px;
    box-shadow: 0 25px 80px rgba(0, 0, 0, 0.2), 0 0 0 1px rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    display: none;
    flex-direction: column;
    overflow: hidden;
    animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    transform-origin: bottom right;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.chat-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.chat-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

.chat-header-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.chat-avatar {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.chat-title {
    font-weight: 600;
    font-size: 16px;
}

.chat-status {
    font-size: 12px;
    opacity: 0.8;
}

.chat-controls {
    display: flex;
    gap: 8px;
    align-items: center;
}

.close-chat,
.clear-chat {
    background: none;
    border: none;
    color: white;
    font-size: 20px;
    cursor: pointer;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    position: relative;
    z-index: 2;
}

.close-chat:hover,
.clear-chat:hover {
    background: rgba(255, 255, 255, 0.15);
    transform: scale(1.1);
}

.clear-chat {
    font-size: 16px;
}

.close-chat {
    font-size: 24px;
}

.chat-messages {
    flex: 1;
    padding: 24px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 16px;
    scroll-behavior: smooth;
    background: linear-gradient(to bottom, rgba(248,250,252,0.5), rgba(241,245,249,0.3));
}

.message {
    display: flex;
    gap: 12px;
    max-width: 85%;
    animation: messageSlideIn 0.3s ease-out;
}

@keyframes messageSlideIn {
    from {
        opacity: 0;
        transform: translateY(15px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.ai-message {
    align-self: flex-start;
}

.user-message {
    align-self: flex-end;
    flex-direction: row-reverse;
}

.message-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}

.ai-message .message-avatar {
    background: #e6f7f3;
}

.user-message .message-avatar {
    background: #0c7489;
    color: white;
    font-weight: 600;
}

.message-content {
    background: #f8fafc;
    padding: 14px 18px;
    border-radius: 20px;
    font-size: 14px;
    line-height: 1.5;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    position: relative;
    word-wrap: break-word;
}

.ai-message .message-content {
    background: linear-gradient(135deg, #e0f2fe 0%, #e1f5fe 100%);
    border-color: #81d4fa;
    box-shadow: 0 4px 12px rgba(33, 150, 243, 0.1);
}

.user-message .message-content {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
}

.typing-indicator {
    display: flex;
    gap: 6px;
    padding: 16px 20px;
    align-items: center;
}

.typing-dot {
    width: 10px;
    height: 10px;
    background: #667eea;
    border-radius: 50%;
    animation: typing 1.4s infinite ease-in-out;
    box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
}

.typing-dot:nth-child(2) { animation-delay: 0.2s; }
.typing-dot:nth-child(3) { animation-delay: 0.4s; }

@keyframes typing {
    0%, 60%, 100% { 
        transform: translateY(0) scale(1); 
        opacity: 0.7;
    }
    30% { 
        transform: translateY(-12px) scale(1.2); 
        opacity: 1;
    }
}

.chat-input-container {
    padding: 24px;
    border-top: 1px solid rgba(226, 232, 240, 0.5);
    display: flex;
    gap: 12px;
    background: rgba(248, 250, 252, 0.9);
    backdrop-filter: blur(10px);
}

#chat-input {
    flex: 1;
    padding: 14px 20px;
    border: 2px solid #e2e8f0;
    border-radius: 30px;
    outline: none;
    font-size: 14px;
    background: white;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

#chat-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    transform: translateY(-1px);
}

#chat-input:focus {
    border-color: #0c7489;
}

.send-button {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.send-button:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.send-button:active {
    transform: translateY(0) scale(0.95);
}

.send-button:hover {
    background: #13505b;
    transform: scale(1.05);
}

.send-button:disabled {
    background: #94a3b8;
    cursor: not-allowed;
    transform: none;
}

.send-icon {
    font-size: 16px;
}

/* Mobile Responsive */
@media (max-width: 480px) {
    #ai-chat-widget {
        bottom: 15px;
        right: 15px;
    }
    
    .chat-window {
        width: calc(100vw - 30px);
        height: 70vh;
        bottom: 70px;
        right: -15px;
    }
    
    .chat-button {
        padding: 12px 16px;
    }
    
    .chat-text {
        display: none;
    }
}

/* Scrollbar Styling */
.chat-messages::-webkit-scrollbar {
    width: 4px;
}

.chat-messages::-webkit-scrollbar-track {
    background: transparent;
}

.chat-messages::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 2px;
}

.chat-messages::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatButton = document.getElementById('chat-button');
    const chatWindow = document.getElementById('chat-window');
    const closeChat = document.getElementById('close-chat');
    const chatInput = document.getElementById('chat-input');
    const sendButton = document.getElementById('send-message');
    const chatMessages = document.getElementById('chat-messages');
    
    let isOpen = false;
    let chatHistory = [];
    
    // Load chat history from localStorage
    function loadChatHistory() {
        const saved = localStorage.getItem('codematerwa_chat_history');
        if (saved) {
            chatHistory = JSON.parse(saved);
            chatMessages.innerHTML = '';
            chatHistory.forEach(msg => {
                addMessageToDOM(msg.text, msg.sender, false);
            });
            scrollToBottom();
        }
    }
    
    // Save chat history to localStorage
    function saveChatHistory() {
        localStorage.setItem('codematerwa_chat_history', JSON.stringify(chatHistory));
    }
    
    // Auto-scroll to bottom
    function scrollToBottom() {
        setTimeout(() => {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }, 100);
    }
    
    // Toggle chat window
    chatButton.addEventListener('click', function() {
        if (isOpen) {
            closeChatWindow();
        } else {
            openChatWindow();
        }
    });
    
    closeChat.addEventListener('click', closeChatWindow);
    
    function openChatWindow() {
        chatWindow.style.display = 'flex';
        isOpen = true;
        chatInput.focus();
        scrollToBottom();
    }
    
    function closeChatWindow() {
        chatWindow.style.display = 'none';
        isOpen = false;
    }
    
    // Send message
    function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;
        
        // Add user message
        addMessage(message, 'user');
        chatInput.value = '';
        
        // Show typing indicator
        showTypingIndicator();
        
        // Send to AI
        const currentPath = window.location.pathname;
        const isInSubfolder = currentPath.includes('/admin/') || currentPath.includes('/users/') || currentPath.includes('/articles/') || currentPath.includes('/events/') || currentPath.includes('/projects/');
        const apiPath = isInSubfolder ? '../ai-chat.php' : 'ai-chat.php';
        
        fetch(apiPath, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            hideTypingIndicator();
            if (data.success && data.response) {
                addMessageWithTyping(data.response, 'ai');
            } else {
                const errorMsg = data.error || 'Sorry, we encountered an error. Please try again.';
                addMessageWithTyping(errorMsg, 'ai');
            }
        })
        .catch(error => {
            hideTypingIndicator();
            console.error('AI Chat Error:', error);
            addMessageWithTyping('Sorry, we are experiencing technical difficulties. Please try again later.', 'ai');
        });
    }
    
    sendButton.addEventListener('click', sendMessage);
    
    chatInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
    
    // Add message with typing animation
    function addMessageWithTyping(text, sender) {
        if (sender === 'ai') {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender}-message`;
            
            const avatar = document.createElement('div');
            avatar.className = 'message-avatar';
            avatar.textContent = '🤖';
            
            const content = document.createElement('div');
            content.className = 'message-content';
            
            messageDiv.appendChild(avatar);
            messageDiv.appendChild(content);
            chatMessages.appendChild(messageDiv);
            
            // Typing animation
            let i = 0;
            const speed = 30;
            function typeWriter() {
                if (i < text.length) {
                    content.textContent += text.charAt(i);
                    i++;
                    setTimeout(typeWriter, speed);
                    scrollToBottom();
                } else {
                    // Save to history after typing is complete
                    chatHistory.push({ text: text, sender: sender, timestamp: Date.now() });
                    saveChatHistory();
                }
            }
            typeWriter();
            scrollToBottom();
        } else {
            addMessage(text, sender);
        }
    }
    
    // Add message to DOM
    function addMessageToDOM(text, sender, animate = true) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${sender}-message`;
        
        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.textContent = sender === 'ai' ? '🤖' : 'U';
        
        const content = document.createElement('div');
        content.className = 'message-content';
        content.textContent = text;
        
        messageDiv.appendChild(avatar);
        messageDiv.appendChild(content);
        
        if (animate) {
            messageDiv.style.opacity = '0';
            messageDiv.style.transform = 'translateY(20px)';
        }
        
        chatMessages.appendChild(messageDiv);
        
        if (animate) {
            setTimeout(() => {
                messageDiv.style.transition = 'all 0.3s ease';
                messageDiv.style.opacity = '1';
                messageDiv.style.transform = 'translateY(0)';
            }, 50);
        }
        
        scrollToBottom();
    }
    
    // Add message (for user messages)
    function addMessage(text, sender) {
        addMessageToDOM(text, sender, true);
        
        // Save to history
        chatHistory.push({ text: text, sender: sender, timestamp: Date.now() });
        saveChatHistory();
    }
    
    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'message ai-message';
        typingDiv.id = 'typing-indicator';
        
        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.textContent = '🤖';
        
        const content = document.createElement('div');
        content.className = 'message-content typing-indicator';
        content.innerHTML = '<div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>';
        
        typingDiv.appendChild(avatar);
        typingDiv.appendChild(content);
        
        chatMessages.appendChild(typingDiv);
        scrollToBottom();
    }
    
    function hideTypingIndicator() {
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }
    
    // Clear chat history (optional function)
    window.clearChatHistory = function() {
        localStorage.removeItem('codematerwa_chat_history');
        chatHistory = [];
        chatMessages.innerHTML = '<div class="message ai-message"><div class="message-avatar">🤖</div><div class="message-content">Hello! We\'re CodeMateRwa\'s AI assistant. We\'re here to help you learn about our services, projects, and how we can support your development needs. What would you like to know?</div></div>';
    };
    
    // Clear chat functionality
    document.getElementById('clear-chat').addEventListener('click', function() {
        if (confirm('Are you sure you want to clear the chat history?')) {
            clearChatHistory();
        }
    });
    
    // Load chat history on page load
    loadChatHistory();
    
    // Close chat when clicking outside
    document.addEventListener('click', function(e) {
        if (isOpen && !chatWindow.contains(e.target) && !chatButton.contains(e.target)) {
            closeChatWindow();
        }
    });
});
</script>