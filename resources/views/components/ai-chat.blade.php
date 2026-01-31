<!-- AI Chat Widget - Simple Version -->
<div id="ai-chat-widget" class="fixed bottom-6 right-6 z-50">
    <button id="ai-chat-button" 
            class="w-14 h-14 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center animate-bounce">
        <i class="fas fa-robot text-white text-xl"></i>
    </button>
</div>

<div id="ai-chat-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute bottom-20 right-6 w-80 bg-white rounded-lg shadow-2xl">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white p-4 rounded-t-lg">
            <div class="flex justify-between items-center">
                <div class="font-bold">AI Assistant</div>
                <button id="ai-chat-close" class="text-white">✕</button>
            </div>
        </div>
        
        <div id="ai-chat-messages" class="h-64 overflow-y-auto p-4">
            <div class="text-sm text-gray-600">Hello! Ask me anything about startups.</div>
        </div>
        
        <div class="border-t p-3">
            <div class="flex">
                <input type="text" id="ai-chat-input" placeholder="Type question..." class="flex-1 border rounded-l-lg px-3 py-2">
                <button id="ai-chat-send" class="bg-green-500 text-white px-4 rounded-r-lg">Send</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const button = document.getElementById('ai-chat-button');
    const modal = document.getElementById('ai-chat-modal');
    const close = document.getElementById('ai-chat-close');
    const send = document.getElementById('ai-chat-send');
    const input = document.getElementById('ai-chat-input');
    const messages = document.getElementById('ai-chat-messages');
    
    button.addEventListener('click', () => modal.classList.remove('hidden'));
    close.addEventListener('click', () => modal.classList.add('hidden'));
    
    send.addEventListener('click', sendMessage);
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });
    
    function sendMessage() {
        const text = input.value.trim();
        if (!text) return;
        
        // Add user message
        addMessage(text, 'user');
        input.value = '';
        
        // AI response
        setTimeout(() => {
            const response = getAIResponse(text);
            addMessage(response, 'ai');
        }, 500);
    }
    
    function addMessage(text, sender) {
        const div = document.createElement('div');
        div.className = 'mb-2 ' + (sender === 'user' ? 'text-right' : 'text-left');
        div.innerHTML = `<div class="inline-block ${sender === 'user' ? 'bg-blue-100' : 'bg-gray-100'} rounded-lg px-3 py-2">${text}</div>`;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }
    
    function getAIResponse(text) {
        if (text.includes('idea')) return "Validate with customer interviews first!";
        if (text.includes('fund')) return "Consider bootstrapping or angel investors.";
        if (text.includes('pitch')) return "Focus on problem, solution, and traction.";
        return "I can help with startup questions! Try asking about ideas or funding.";
    }
});
</script>
