<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Models\Quiz[] $quizzes */
?>

<div class="container-fluid">

    <div class="row">
        <div class="col">
            <h2>Quiz Arena - Administrácia</h2>
            <p>
                Welcome,
                <strong><?= e($user->getName()) ?></strong>!
            </p>
            <hr>
            <div class="d-flex justify-content-between mb-3">
                <h3>Správa kvízov</h3>
                <a href="<?= $link->url('admin.create') ?>"
                   class="btn btn-primary">
                    + Pridať kvíz
                </a>
            </div>
            <table class="table table-striped table-bordered">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Názov kvízu</th>
                    <th>Popis</th>
                    <th>Obrázok</th>
                    <th>Akcie</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($quizzes)): ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            Zatiaľ neboli vytvorené žiadne kvízy.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($quizzes as $quiz): ?>
                        <tr>
                            <td>
                                <?= e($quiz->getQuizId()) ?>
                            </td>
                            <td>
                                <?= e($quiz->getQuizName()) ?>
                            </td>
                            <td>
                                <?= e($quiz->getQuizDescription()) ?>
                            </td>
                            <td>
                                <?= e($quiz->getQuizImg()) ?>
                            </td>
                            <td>
                                <a href="<?= $link->url('admin.edit', ['id' => $quiz->getQuizId()]) ?>"
                                   class="btn btn-primary">
                                    Upraviť
                                </a>
                                <form method="post"
                                      action="<?= $link->url('admin.delete', ['id' => $quiz->getQuizId()]) ?>"
                                      style="display: inline;"
                                      onsubmit="return confirm('Naozaj chceš vymazať kvíz?');">

                                    <button type="submit" class="btn btn-danger">
                                        Vymazať
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>