<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Models\Quiz[] $quizzes */
?>

<main>
    <section class="intro" aria-labelledby="intro-title">
        <p class="eyebrow">Vedomosti v hre</p>
        <h1 id="intro-title">Zahrajte si kvíz podľa svojej chuti</h1>
        <p>
            Vyberte si kategóriu, odpovedzte na otázky a porovnajte svoje skóre
            s ostatnými hráčmi.
        </p>
    </section>

    <section
            class="category-section page-width"
            id="kategorie"
            aria-labelledby="categories-title"
    >
        <div class="section-heading">
            <div>
                <p class="eyebrow">Vyberte si kategóriu</p>
                <h2 id="categories-title">Dostupné kvízy</h2>
            </div>
            <span class="section-note"><?php echo count($quizzes); ?> kvízov</span>
        </div>
        <div class="quiz-grid">
            <?php if (empty($quizzes)): ?>
                <p>Zatiaľ nie sú dostupné žiadne kvízy.</p>
            <?php else: ?>
                <?php foreach ($quizzes as $quiz): ?>
                    <article class="quiz-card">
                        <div class="card-topline">
                            <span class="category-icon icon-blue" aria-hidden="true">⌘</span>
                        </div>
                        <h3><?= e($quiz->getQuizName()) ?></h3>
                        <p class="card-description">
                            <?= e($quiz->getQuizDescription()) ?>
                        </p>
                        <div class=""
                             role="img"
                             aria-label="Obrázok ku kvízu">
                            <?php if (!empty($quiz->getQuizImg())): ?>
                                <img
                                        style="width: 325px; height: 325px; object-fit: cover;"
                                        src="<?= $link->asset('images/' . $quiz->getQuizImg()) ?>"
                                        alt="<?= e($quiz->getQuizName()) ?>"
                                >
                            <?php else: ?>
                            <?php endif; ?>
                        </div>
                        <section class="leaderboard" aria-label="Najlepší hráči">
                            <h4>Najlepší hráči</h4>
                            <p>Rebríček hráčov bude čoskoro dostupný.</p>
                        </section>
                        <a class="primary-button"
                           href="<?= $link->url('quiz.index', ['id' => $quiz->getQuizId()]) ?>">
                            Spustiť kvíz <span aria-hidden="true">→</span>
                        </a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>