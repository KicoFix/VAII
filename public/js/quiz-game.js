
class QuizGame {
    constructor() {
        // Načítanie otázok z JSON v HTML
        const dataElement = document.getElementById('quiz-data');

        if (!dataElement) {
            return;
        }

        this.questions = JSON.parse(dataElement.textContent);

        // Premenné hry
        this.currentQuestion = 0;
        this.score = 0;
        this.selectedAnswer = null;

        // HTML elementy
        this.currentScore = document.getElementById('current-score');
        this.questionTitle = document.getElementById('question-title');
        this.questionNumber = document.getElementById('question-number');
        this.answerButtons = document.querySelectorAll('.answer-button');
        this.confirmButton = document.getElementById('confirm-answer');
        this.feedback = document.getElementById('answer-feedback');
        this.progressBar = document.getElementById('progress-bar');
        this.progressTrack = document.getElementById('progress-track');
        this.gameSection = document.getElementById('quiz-game');
        this.resultsSection = document.getElementById('quiz-results');
        this.finalScore = document.getElementById('final-score');
        this.restartButton = document.getElementById('restart-quiz');

        // Pripojenie udalostí
        this.answerButtons.forEach(button => {
            button.addEventListener('click', () => {
                this.selectAnswer(button);
            });
        });

        this.confirmButton.addEventListener('click', () => {
            if (this.selectedAnswer === null) {
                this.feedback.textContent = 'Najprv vyberte odpoveď.';
                return;
            }

            if (this.confirmButton.dataset.checked === 'true') {
                this.nextQuestion();
            } else {
                this.checkAnswer();
            }
        });

        this.restartButton.addEventListener('click', () => {
            this.restart();
        });

        // Spustenie hry
        this.showQuestion();
    }

    // Zobrazenie aktuálnej otázky
    showQuestion() {
        const question = this.questions[this.currentQuestion];
        this.selectedAnswer = null;
        this.questionTitle.textContent = question.text;
        this.questionNumber.textContent = `Otázka ${this.currentQuestion + 1} z ${this.questions.length}`;
        this.feedback.textContent = 'Vyberte odpoveď a pokračujte.';
        this.answerButtons.forEach(button => {
            const letter = button.dataset.answer;
            button.querySelector('.answer-text').textContent = question.answers[letter];
            button.classList.remove('selected', 'correct', 'incorrect');
            button.disabled = false;
            button.setAttribute('aria-pressed', 'false');
        });

        this.confirmButton.disabled = false;
        this.confirmButton.dataset.checked = 'false';
        this.confirmButton.textContent = 'Potvrdiť odpoveď →';
        this.updateProgress();
    }

    // Výber odpovede používateľom
    selectAnswer(button) {
        if (this.selectedAnswer !== null) {
            this.answerButtons.forEach(item => {
                item.classList.remove('selected');
                item.setAttribute('aria-pressed', 'false');
            });
        }

        this.selectedAnswer = button.dataset.answer;
        button.classList.add('selected');
        button.setAttribute('aria-pressed', 'true');
    }

    // Kontrola správnosti odpovede
    checkAnswer() {
        if (this.selectedAnswer === null) {
            this.feedback.textContent = 'Najprv vyberte odpoveď.';
            return;
        }

        const question = this.questions[this.currentQuestion];
        const isCorrect = this.selectedAnswer === question.correctAnswer;

        if (isCorrect) {
            this.score++;
            this.feedback.textContent = 'Správna odpoveď! Získavate 1 bod.';
        } else {
            this.feedback.textContent = `Nesprávna odpoveď. Správne je ${question.correctAnswer}.`;
        }
        this.currentScore.textContent = this.score;

        this.answerButtons.forEach(button => {
            button.disabled = true;
            if (button.dataset.answer === question.correctAnswer) {
                button.classList.add('correct');
            } else if (button.dataset.answer === this.selectedAnswer) {
                button.classList.add('incorrect');
            }
        });

        this.confirmButton.textContent =
            this.currentQuestion === this.questions.length - 1
                ? 'Zobraziť výsledok'
                : 'Ďalšia otázka →';

        this.confirmButton.dataset.checked = 'true';
    }

    // Prechod na ďalšiu otázku
    nextQuestion() {
        this.currentQuestion++;

        if (this.currentQuestion < this.questions.length) {
            this.confirmButton.onclick = null;
            this.showQuestion();
        } else {
            this.showResults();
        }
    }

    // Aktualizácia ukazovateľa postupu
    updateProgress() {
        const progress =
            (this.currentQuestion / this.questions.length) * 100;

        this.progressBar.style.width = `${progress}%`;
        this.progressTrack.setAttribute(
            'aria-valuenow',
            this.currentQuestion
        );
    }

    // Zobrazenie konečného výsledku
    showResults() {
        this.gameSection.hidden = true;
        this.resultsSection.hidden = false;

        this.progressBar.style.width = '100%';

        this.finalScore.textContent =
            `Získali ste ${this.score} z ${this.questions.length} bodov.`;
    }

    // Opätovné spustenie kvízu
    restart() {
        this.currentQuestion = 0;
        this.score = 0;
        this.selectedAnswer = null;
        this.resultsSection.hidden = true;
        this.gameSection.hidden = false;
        this.confirmButton.onclick = null;
        this.showQuestion();
    }
}

// Spustenie hry po načítaní HTML dokumentu
document.addEventListener('DOMContentLoaded', () => {
    new QuizGame();
});