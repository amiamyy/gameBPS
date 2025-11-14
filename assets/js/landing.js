// Bubble Chat Animation
const chatMessages = [
    "Halo! Aku Data-kun! 👋",
    "Yuk belajar statistik! 📊",
    "Indonesia punya data menarik! 🇮🇩",
    "Ayo main dan belajar! 🎮",
    "Raih skor tertinggi! 🏆"
];

let currentMessageIndex = 0;

function changeChatMessage() {
    const chatText = document.getElementById('chat-text');
    if (chatText) {
        chatText.style.opacity = '0';
        
        setTimeout(() => {
            currentMessageIndex = (currentMessageIndex + 1) % chatMessages.length;
            chatText.textContent = chatMessages[currentMessageIndex];
            chatText.style.opacity = '1';
        }, 300);
    }
}

// Change message every 4 seconds
setInterval(changeChatMessage, 4000);

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add parallax effect on scroll
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const parallaxElements = document.querySelectorAll('.floating-icon');
    
    parallaxElements.forEach((element, index) => {
        const speed = (index + 1) * 0.5;
        element.style.transform = `translateY(${scrolled * speed}px)`;
    });
});

// Animate on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all feature cards
document.querySelectorAll('.feature-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = 'all 0.6s ease-out';
    observer.observe(card);
});

// Add hover effect to character
const character = document.querySelector('.character');
if (character) {
    character.addEventListener('mouseenter', () => {
        document.querySelector('.character-face').textContent = '😄';
    });
    
    character.addEventListener('mouseleave', () => {
        document.querySelector('.character-face').textContent = '😊';
    });
}

// Add click effect to play button
const playButton = document.querySelector('.btn-play');
if (playButton) {
    playButton.addEventListener('click', function(e) {
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = 'scale(1)';
        }, 150);
    });
}

// Particle effect on mouse move (optional enhancement)
document.addEventListener('mousemove', (e) => {
    // Throttle the particle creation
    if (Math.random() > 0.98) {
        createParticle(e.pageX, e.pageY);
    }
});

function createParticle(x, y) {
    const particle = document.createElement('div');
    particle.style.position = 'absolute';
    particle.style.left = x + 'px';
    particle.style.top = y + 'px';
    particle.style.width = '5px';
    particle.style.height = '5px';
    particle.style.background = 'rgba(255, 255, 255, 0.6)';
    particle.style.borderRadius = '50%';
    particle.style.pointerEvents = 'none';
    particle.style.zIndex = '9999';
    particle.style.animation = 'particleFade 1s ease-out forwards';
    
    document.body.appendChild(particle);
    
    setTimeout(() => {
        particle.remove();
    }, 1000);
}

// Add CSS for particle animation
const style = document.createElement('style');
style.textContent = `
    @keyframes particleFade {
        0% {
            opacity: 1;
            transform: translate(0, 0) scale(1);
        }
        100% {
            opacity: 0;
            transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px) scale(0);
        }
    }
    
    .bubble-chat p {
        transition: opacity 0.3s ease;
    }
`;
document.head.appendChild(style);

// Loading animation
window.addEventListener('load', () => {
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    }, 100);
});

console.log('🎮 BPS Game Edukasi loaded successfully!');
console.log('📊 Ready to learn about Indonesian statistics!');
