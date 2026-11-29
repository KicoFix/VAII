
<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Quiz $quiz */
/** @var \App\Models\Question[] $questions */

$quizData = [];

foreach ($questions as $question) {
    $quizData[] = [
            'text' => $question->getQuestionText(),
            'answers' => [
                    'A' => $question->getAnswerA(),
                    'B' => $question->getAnswerB(),
                    'C' => $question->getAnswerC(),
                    'D' => $question->getAnswerD(),
            ],
            'correctAnswer' => $question->getCorrectAnswer()
    ];
}
?>

<main class="play-area">

    <a class="back-link" href="<?= $link->url('home.index') ?>">
        ← <span>Späť na výber kvízov</span>
    </a>

    <div class="quiz-heading">
        <p class="eyebrow">Kategória kvízu</p>
        <h1><?= htmlspecialchars($quiz->getQuizName()) ?></h1>
        <p>Odpovedzte na otázky a získajte čo najviac bodov.</p>
    </div>

    <section class="question-card" id="quiz-game">

        <div class="question-meta">
            <span id="question-number"></span>
            <span class="points-label">
                Body: <strong id="current-score">0</strong>
            </span>
        </div>

        <div class="progress-track"
             id="progress-track"
             role="progressbar"
             aria-valuemin="0"
             aria-valuemax="<?= count($questions) ?>"
             aria-valuenow="0">
            <span id="progress-bar"></span>
        </div>

        <h2 id="question-title"></h2>

        <fieldset class="answer-options" id="answer-options">
            <legend style="width: 100%;">Vyberte jednu odpoveď:</legend>

            <?php foreach (['A', 'B', 'C', 'D'] as $letter): ?>
                <button class="answer-button"
                        type="button"
                        data-answer="<?= $letter ?>">
                    <span class="answer-letter"><?= $letter ?></span>
                    <span class="answer-text"></span>
                </button>
            <?php endforeach; ?>
        </fieldset>

        <p id="answer-feedback" class="answer-hint" aria-live="polite">
            Vyberte odpoveď a pokračujte.
        </p>

        <div class="question-actions">
            <button id="confirm-answer" class="skip-button" type="button">
                Potvrdiť odpoveď →
            </button>
        </div>

    </section>

    <section id="quiz-results" class="question-card" hidden>
        <h2>Kvíz dokončený!</h2>
        <p id="final-score"></p>

        <button id="restart-quiz" class="skip-button" type="button">
            Zahrať znova
        </button>
    </section>

    <script id="quiz-data" type="application/json"><?=
        json_encode(
                $quizData,
                JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        )
        ?></script>

</main>

<script src="<?= $link->asset('js/quiz-game.js') ?>" defer></script>