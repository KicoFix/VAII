<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Question $question */
/** @var \App\Models\Quiz[] $quizzes */
?>

<div class="container mt-4">
    <h2>Upraviť otázku</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Kvíz</label>
            <select name="quiz_id" class="form-select" required>
                <?php foreach ($quizzes as $quiz): ?>
                    <option value="<?= e($quiz->getQuizId()) ?>"
                        <?= $question->getQuizId() == $quiz->getQuizId() ? 'selected' : '' ?>>
                        <?= e($quiz->getQuizName()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Text otázky</label>
            <textarea name="question_text" class="form-control" required><?= e($question->getQuestionText()) ?></textarea>
        </div>

        <?php foreach (['a', 'b', 'c', 'd'] as $letter): ?>
            <div class="mb-3">
                <label class="form-label">Odpoveď <?= strtoupper($letter) ?></label>
                <input type="text"
                       name="answer_<?= $letter ?>"
                       class="form-control"
                       value="<?= e(match ($letter) {
                           'a' => $question->getAnswerA(),
                           'b' => $question->getAnswerB(),
                           'c' => $question->getAnswerC(),
                           'd' => $question->getAnswerD()
                       }) ?>"
                       required>
            </div>
        <?php endforeach; ?>

        <div class="mb-3">
            <label class="form-label">Správna odpoveď</label>
            <select name="correct_answer" class="form-select" required>
                <?php foreach (['A', 'B', 'C', 'D'] as $answer): ?>
                    <option value="<?= $answer ?>"
                        <?= $question->getCorrectAnswer() === $answer ? 'selected' : '' ?>>
                        <?= $answer ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Uložiť zmeny
        </button>

        <a href="<?= $link->url('admin.index') ?>" class="btn btn-secondary">
            Späť
        </a>
    </form>
</div>