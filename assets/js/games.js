// Dynamic bubble chat messages
const chatMessages = [
    "Ayo pilih game dan mulai bermain! 🎮",
    "Jangan lupa kumpulkan poin! ⭐",
    "Selesaikan semua level ya! 🏆",
    "Ayo belajar statistik Indonesia! 📊",
    "Kamu pasti bisa! Semangat! 💪"
];

let messageIndex = 0;

function updateChatMessage() {
    const chatText = document.getElementById('dynamic-text');
    if (chatText) {
        chatText.style.opacity = '0';
        setTimeout(() => {
            messageIndex = (messageIndex + 1) % chatMessages.length;
            chatText.textContent = chatMessages[messageIndex];
            chatText.style.opacity = '1';
        }, 300);
    }
}

// Change message every 5 seconds
setInterval(updateChatMessage, 5000);

// Add CSS for text transition
const style = document.createElement('style');
style.textContent = `
    #dynamic-text {
        transition: opacity 0.3s ease;
    }
`;
document.head.appendChild(style);

// Game card animations
const gameCards = document.querySelectorAll('.game-card');

gameCards.forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    
    setTimeout(() => {
        card.style.transition = 'all 0.6s ease-out';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
    }, index * 150);
});

// Add hover sound effect (optional)
gameCards.forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });
});

// Stats counter animation
function animateCounter(element) {
    const target = parseInt(element.textContent);
    let current = 0;
    const increment = target / 50;
    const duration = 1000;
    const stepTime = duration / 50;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, stepTime);
}

// Animate stats on load
window.addEventListener('load', () => {
    const statValues = document.querySelectorAll('.stat-value');
    statValues.forEach((stat, index) => {
        setTimeout(() => {
            animateCounter(stat);
        }, index * 200);
    });
});

// Character emotion change on hover
const characterAvatar = document.querySelector('.character-avatar');
if (characterAvatar) {
    const emotions = ['😊', '😄', '🤩', '😎', '🥳'];
    let currentEmotion = 0;
    
    characterAvatar.addEventListener('click', function() {
        currentEmotion = (currentEmotion + 1) % emotions.length;
        this.textContent = emotions[currentEmotion];
        this.style.transform = 'scale(1.2) rotate(360deg)';
        setTimeout(() => {
            this.style.transform = 'scale(1) rotate(0deg)';
        }, 500);
    });
}

// Tips reveal animation
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateX(0)';
        }
    });
}, { threshold: 0.1 });

const tipsCard = document.querySelector('.tips-card');
if (tipsCard) {
    tipsCard.style.opacity = '0';
    tipsCard.style.transform = 'translateX(-50px)';
    tipsCard.style.transition = 'all 0.8s ease-out';
    observer.observe(tipsCard);
}

// Smooth scroll for navigation
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Particle effect on button hover
const playButtons = document.querySelectorAll('.btn-play');

playButtons.forEach(button => {
    button.addEventListener('mouseenter', function(e) {
        createSparkles(e.target);
    });
});

function createSparkles(element) {
    for (let i = 0; i < 5; i++) {
        const sparkle = document.createElement('div');
        sparkle.style.position = 'absolute';
        sparkle.style.width = '5px';
        sparkle.style.height = '5px';
        sparkle.style.background = 'white';
        sparkle.style.borderRadius = '50%';
        sparkle.style.pointerEvents = 'none';
        sparkle.style.animation = 'sparkle 0.6s ease-out forwards';
        
        const rect = element.getBoundingClientRect();
        sparkle.style.left = rect.left + Math.random() * rect.width + 'px';
        sparkle.style.top = rect.top + Math.random() * rect.height + 'px';
        
        document.body.appendChild(sparkle);
        
        setTimeout(() => sparkle.remove(), 600);
    }
}

// Add sparkle animation
const sparkleStyle = document.createElement('style');
sparkleStyle.textContent = `
    @keyframes sparkle {
        0% {
            transform: scale(0) translate(0, 0);
            opacity: 1;
        }
        100% {
            transform: scale(1) translate(${Math.random() * 50 - 25}px, ${Math.random() * 50 - 25}px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(sparkleStyle);

// Loading indicator
window.addEventListener('load', () => {
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    }, 100);
});

console.log('🎮 Games page loaded!');
console.log('📊 Ready to play!');
