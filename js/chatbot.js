class Chatbot {
    constructor() {
        this.initialize();
        this.messageHistory = [];
    }

    initialize() {
        // Tạo các phần tử HTML cho chatbot
        this.createChatbotElements();
        
        // Thêm các event listeners
        this.addEventListeners();
        
        // Khởi tạo tin nhắn chào mừng
        this.addBotMessage("Xin chào! Tôi là trợ lý ảo của Top 1 Đặt Sân. Tôi có thể giúp gì cho bạn?", [
            "Hướng dẫn đặt sân",
            "Xem giá sân",
            "Cách thanh toán",
            "Chính sách hủy sân"
        ]);
    }

    createChatbotElements() {
        // Container chính
        this.container = document.createElement('div');
        this.container.className = 'chat-bot-container';
        
        // Nút chatbot
        this.button = document.createElement('div');
        this.button.className = 'chat-bot-button';
        this.button.innerHTML = '<i class="fas fa-comments chat-bot-icon"></i>';
        
        // Cửa sổ chat
        this.window = document.createElement('div');
        this.window.className = 'chat-bot-window';
        this.window.innerHTML = `
            <div class="chat-bot-header">
                <div class="chat-bot-title">
                    <i class="fas fa-robot"></i>
                    <span>Trợ lý Top 1 Đặt Sân</span>
                </div>
                <div class="chat-bot-close">&times;</div>
            </div>
            <div class="chat-bot-messages"></div>
            <div class="chat-bot-input">
                <input type="text" placeholder="Nhập câu hỏi của bạn...">
                <button><i class="fas fa-paper-plane"></i></button>
            </div>
        `;
        
        // Thêm vào DOM
        this.container.appendChild(this.button);
        this.container.appendChild(this.window);
        document.body.appendChild(this.container);
        
        // Lưu trữ các phần tử thường xuyên sử dụng
        this.messagesContainer = this.window.querySelector('.chat-bot-messages');
        this.input = this.window.querySelector('input');
        this.sendButton = this.window.querySelector('button');
    }

    addEventListeners() {
        // Mở/đóng cửa sổ chat
        this.button.addEventListener('click', () => this.toggleWindow());
        this.window.querySelector('.chat-bot-close').addEventListener('click', () => this.toggleWindow());
        
        // Gửi tin nhắn
        this.sendButton.addEventListener('click', () => this.handleUserInput());
        this.input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') this.handleUserInput();
        });
    }

    toggleWindow() {
        this.window.classList.toggle('active');
        if (this.window.classList.contains('active')) {
            this.input.focus();
        }
    }

    handleUserInput() {
        const message = this.input.value.trim();
        if (message) {
            this.addUserMessage(message);
            this.processUserMessage(message);
            this.input.value = '';
        }
    }

    addUserMessage(message) {
        const messageElement = document.createElement('div');
        messageElement.className = 'chat-message user-message';
        messageElement.innerHTML = `<div class="message-content">${message}</div>`;
        this.messagesContainer.appendChild(messageElement);
        this.scrollToBottom();
        this.messageHistory.push({ type: 'user', content: message });
    }

    addBotMessage(message, quickReplies = []) {
        // Hiển thị typing indicator
        this.showTypingIndicator();
        
        // Delay để tạo hiệu ứng đang nhập
        setTimeout(() => {
            // Xóa typing indicator
            this.hideTypingIndicator();
            
            const messageElement = document.createElement('div');
            messageElement.className = 'chat-message bot-message';
            
            let html = `<div class="message-content">${message}</div>`;
            
            if (quickReplies.length > 0) {
                html += `
                    <div class="quick-replies">
                        ${quickReplies.map(reply => `
                            <div class="quick-reply">${reply}</div>
                        `).join('')}
                    </div>
                `;
            }
            
            messageElement.innerHTML = html;
            this.messagesContainer.appendChild(messageElement);
            
            // Thêm event listeners cho quick replies
            if (quickReplies.length > 0) {
                messageElement.querySelectorAll('.quick-reply').forEach(reply => {
                    reply.addEventListener('click', () => {
                        this.handleQuickReply(reply.textContent);
                    });
                });
            }
            
            this.scrollToBottom();
            this.messageHistory.push({ type: 'bot', content: message, quickReplies });
        }, 1000);
    }

    showTypingIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'chat-message bot-message typing-indicator';
        indicator.innerHTML = `
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        `;
        this.messagesContainer.appendChild(indicator);
        this.scrollToBottom();
    }

    hideTypingIndicator() {
        const indicator = this.messagesContainer.querySelector('.typing-indicator');
        if (indicator) {
            indicator.remove();
        }
    }

    scrollToBottom() {
        this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
    }

    handleQuickReply(reply) {
        this.addUserMessage(reply);
        this.processUserMessage(reply);
    }

    processUserMessage(message) {
        message = message.toLowerCase();
        
        // Xử lý các câu hỏi thường gặp
        if (message.includes('hướng dẫn đặt sân')) {
            this.addBotMessage(
                "Để đặt sân, bạn có thể làm theo các bước sau:\n" +
                "1. Chọn sân bạn muốn đặt từ danh sách\n" +
                "2. Chọn ngày và giờ phù hợp\n" +
                "3. Điền thông tin cá nhân\n" +
                "4. Chọn phương thức thanh toán\n" +
                "5. Xác nhận đặt sân",
                ["Xem giá sân", "Cách thanh toán"]
            );
        }
        else if (message.includes('giá') || message.includes('phí')) {
            this.addBotMessage(
                "Giá sân phụ thuộc vào:\n" +
                "- Loại sân (5, 7, 11 người)\n" +
                "- Thời gian đặt (ngày/đêm)\n" +
                "- Thời lượng thuê\n\n" +
                "Bạn có thể xem giá chi tiết trong phần thông tin của từng sân.",
                ["Hướng dẫn đặt sân", "Chính sách hủy sân"]
            );
        }
        else if (message.includes('thanh toán')) {
            this.addBotMessage(
                "Chúng tôi hỗ trợ 2 hình thức thanh toán:\n" +
                "1. Thanh toán qua VNPAY\n" +
                "2. Thanh toán qua ví điện tử\n\n" +
                "Bạn có thể nạp tiền vào ví điện tử để thanh toán nhanh chóng hơn.",
                ["Hướng dẫn đặt sân", "Chính sách hủy sân"]
            );
        }
        else if (message.includes('hủy sân') || message.includes('huỷ sân')) {
            this.addBotMessage(
                "Chính sách hủy sân như sau:\n" +
                "- Hủy trước 24h: Hoàn tiền 100%\n" +
                "- Hủy trước 12h: Hoàn tiền 50%\n" +
                "- Hủy dưới 12h: Không hoàn tiền\n\n" +
                "Vui lòng liên hệ với chúng tôi sớm nhất có thể nếu bạn cần hủy sân.",
                ["Hướng dẫn đặt sân", "Cách thanh toán"]
            );
        }
        else {
            this.addBotMessage(
                "Xin lỗi, tôi chưa hiểu rõ câu hỏi của bạn. Bạn có thể chọn một trong những chủ đề sau:",
                ["Hướng dẫn đặt sân", "Xem giá sân", "Cách thanh toán", "Chính sách hủy sân"]
            );
        }
    }
}

// Khởi tạo chatbot khi trang web đã load xong
document.addEventListener('DOMContentLoaded', () => {
    new Chatbot();
}); 