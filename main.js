// Navbar shadow on scroll
window.addEventListener('scroll', () => {
    const nav = document.getElementById('navbar');
    if (window.scrollY > 50) {
        nav.classList.add('scrolled');
    } else {
        nav.classList.remove('scrolled');
    }
});

// Quiz Logic
document.addEventListener('DOMContentLoaded', () => {
    const quizForm = document.getElementById('quizForm');
    if (quizForm) {
        const questions = document.querySelectorAll('.question-card');
        const progressBar = document.querySelector('.progress-bar');
        const nextBtns = document.querySelectorAll('.next-btn');
        const prevBtns = document.querySelectorAll('.prev-btn');
        let currentIdx = 0;

        function updateQuizUI() {
            questions.forEach((q, i) => {
                q.classList.toggle('active', i === currentIdx);
            });
            const progress = ((currentIdx + 1) / questions.length) * 100;
            progressBar.style.width = `${progress}%`;
        }

        nextBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Validate if option selected
                const currentQuestion = questions[currentIdx];
                const selected = currentQuestion.querySelector('input[type="radio"]:checked');
                
                if (!selected) {
                    alert('Please select an option to continue.');
                    return;
                }

                if (currentIdx < questions.length - 1) {
                    currentIdx++;
                    updateQuizUI();
                }
            });
        });

        prevBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                if (currentIdx > 0) {
                    currentIdx--;
                    updateQuizUI();
                }
            });
        });

        // Click anywhere on option card to select
        const optionCards = document.querySelectorAll('.option-btn');
        optionCards.forEach(card => {
            card.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                
                // Remove selected class from siblings
                const parent = this.parentElement;
                parent.querySelectorAll('.option-btn').forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
            });
        });

        updateQuizUI();
    }
});
