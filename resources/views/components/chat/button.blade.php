<!-- AI Chat Widget -->
<div id="ai-chat-widget" class="fixed bottom-6 right-6 z-50">
    <!-- Chat Button -->
    <button id="chat-toggle-button" class="w-14 h-14 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center">
        <i class="fas fa-robot text-white text-xl"></i>
    </button>
</div>

<!-- Chat Window -->
<div id="chat-window" class="fixed bottom-24 right-6 w-80 bg-white rounded-lg shadow-xl border hidden">
    <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-t-lg p-4 text-white">
        <div class="flex justify-between items-center">
            <div class="font-bold">AI Assistant</div>
            <button id="chat-close-button" class="text-white">✕</button>
        </div>
    </div>
    
    <div id="chat-messages" class="p-4 h-64 overflow-y-auto">
        <div class="text-sm text-gray-600">
            <p>Hello! How can I help with your startup today?</p>
        </div>
    </div>
    
    <div class="border-t p-4">
        <div class="flex">
            <input type="text" id="chat-input" placeholder="Type your question..." class="flex-1 border rounded-l-lg px-3 py-2">
            <button id="chat-send-button" class="bg-green-500 text-white px-4 rounded-r-lg">Send</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('chat-toggle-button');
    const chatWindow = document.getElementById('chat-window');
    const closeBtn = document.getElementById('chat-close-button');
    const sendBtn = document.getElementById('chat-send-button');
    const chatInput = document.getElementById('chat-input');
    const chatMessages = document.getElementById('chat-messages');
    
    toggleBtn.addEventListener('click', () => {
        chatWindow.classList.toggle('hidden');
    });
    
    closeBtn.addEventListener('click', () => {
        chatWindow.classList.add('hidden');
    });
    
    sendBtn.addEventListener('click', sendMessage);
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });
    
    function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;
        
        // Add user message
        const userMsg = document.createElement('div');
        userMsg.className = 'mb-2 text-right';
        userMsg.innerHTML = `<div class="inline-block bg-blue-100 rounded-lg px-3 py-2">${message}</div>`;
        chatMessages.appendChild(userMsg);
        
        chatInput.value = '';
        
        // Simulate AI response
        setTimeout(() => {
            const aiResponse = getAIResponse(message);
            const aiMsg = document.createElement('div');
            aiMsg.className = 'mb-2';
            aiMsg.innerHTML = `<div class="inline-block bg-gray-100 rounded-lg px-3 py-2">${aiResponse}</div>`;
            chatMessages.appendChild(aiMsg);
            
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }, 500);
    }
    
    function getAIResponse(message) {
        const lowerMsg = message.toLowerCase();
        
        if (lowerMsg.includes('fund') || lowerMsg.includes('money')) {
            return "Consider bootstrapping, angel investors, or VC funding based on your stage.";
        } else if (lowerMsg.includes('idea') || lowerMsg.includes('validate')) {
            return "Talk to potential customers and build an MVP to validate your idea.";
        } else if (lowerMsg.includes('pitch')) {
            return "Focus on problem, solution, market size, and traction in your pitch deck.";
        } else {
            return "I'm here to help with startup questions! Try asking about funding, validation, or business plans.";
        }
    }
});
</script>
