<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Quiz $quiz */
?>

<div class="container mt-4">

    <h2>Upraviť kvíz</h2>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label for="quiz_name" class="form-label">
                Názov kvízu
            </label>
            <input
                type="text"
                name="quiz_name"
                id="quiz_name"
                class="form-control"
                maxlength="50"
                value="<?= e($quiz->getQuizName()) ?>"
                required
            >
        </div>
        <div class="mb-3">
            <label for="quiz_description" class="form-label">
                Popis kvízu
            </label>
            <textarea
                name="quiz_description"
                id="quiz_description"
                class="form-control"
                rows="4"
                maxlength="250"
                required
            ><?= e($quiz->getQuizDescription()) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="quiz_img" class="form-label">
                Obrázok
            </label>
            <input
                type="text"
                name="quiz_img"
                id="quiz_img"
                class="form-control"
                maxlength="50"
                value="<?= e($quiz->getQuizImg()) ?>"
            >
        </div>
        <button type="submit" class="btn btn-primary">
            Uložiť zmeny
        </button>
        <a href="<?= $link->url('admin.index') ?>"
           class="btn btn-secondary">
            Späť
        </a>
    </form>
</div>