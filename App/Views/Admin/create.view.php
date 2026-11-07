<?php

/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="container mt-4">

    <h2>Pridať nový kvíz</h2>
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
            <label for="quiz_name" class="form-label">
                Názov kvízu
            </label>
            <input
                type="text"
                name="quiz_name"
                id="quiz_name"
                class="form-control"
                placeholder="Napr. Informatika"
                maxlength="50"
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
                placeholder="Krátky popis kvízu..."
                required
            ></textarea>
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
                placeholder="napr. informatika.png"
            >
        </div>
        <button type="submit" class="btn btn-primary">
            Uložiť kvíz
        </button>
        <a href="<?= $link->url('admin.index') ?>"
           class="btn btn-secondary">
            Späť
        </a>
    </form>
</div>