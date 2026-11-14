<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Quiz[] $quizzes */
?>

<div class="container mt-4">
    <h2>Pridať novú otázku</h2>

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
                <option value="">Vyber kvíz</option>

                <?php foreach ($quizzes as $quiz): ?>
                    <option value="<?= e($quiz->getQuizId()) ?>">
                        <?= e($quiz->getQuizName()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Text otázky</label>
            <textarea name="question_text"
                      class="form-control"
                      maxlength="250"
                      required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Odpoveď A</label>
            <input type="text" name="answer_a"
                   maxlength="50"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Odpoveď B</label>
            <input type="text" name="answer_b"
                   maxlength="50"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Odpoveď C</label>
            <input type="text" name="answer_c"
                   maxlength="50"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Odpoveď D</label>
            <input type="text" name="answer_d"
                   maxlength="50"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Správna odpoveď</label>

            <select name="correct_answer" class="form-select" required>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Uložiť otázku
        </button>

        <a href="<?= $link->url('admin.index') ?>"
           class="btn btn-secondary">
            Späť
        </a>

    </form>
</div>