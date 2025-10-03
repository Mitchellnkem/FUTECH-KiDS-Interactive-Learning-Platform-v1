// Simple interactive elements for the FUTECH KiDS app
document.addEventListener('DOMContentLoaded', function() {
    // Add animation to feature cards on scroll
    const featureCards = document.querySelectorAll('.feature-card, .game-card, .subject-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });
    
    featureCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(card);
    });
    
    // Simple form validation enhancement
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required]');
            let valid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.borderColor = '#f44336';
                } else {
                    input.style.borderColor = '#e0e0e0';
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    
    // Add some interactive elements to the water cycle diagram
    const cycleSteps = document.querySelectorAll('.cycle-step');
    cycleSteps.forEach(step => {
        step.addEventListener('mouseover', function() {
            this.style.transform = 'scale(1.05)';
            this.style.transition = 'transform 0.3s';
        });
        
        step.addEventListener('mouseout', function() {
            this.style.transform = 'scale(1)';
        });
    });
});