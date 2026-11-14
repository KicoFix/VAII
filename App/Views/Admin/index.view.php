<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Models\Quiz[] $quizzes */
/** @var \Framework\Models\Question[] $questions */
/** @var int $selectedQuizId */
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
            <!-- kvízy -->
            <div>
                <div class="d-flex justify-content-between mb-3">
                    <h3>Správa kvízov</h3>
                    <a href="<?= $link->url('admin.createquiz') ?>"
                       class="btn btn-primary">
                        + Pridať kvíz
                    </a>
                </div>
                <!-- SCROLLOVATEĽNÁ TABUĽKA -->
                <div class="scrollable-table">
                    <table class="table table-striped table-bordered">
                        <colgroup>
                            <col style="width: 2.2%;">
                            <col style="width: 8%;">
                            <col style="width: 50%;">
                            <col style="width: 8%;">
                            <col style="width: 7%;">
                        </colgroup>
                        <thead class="table-dark">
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
                                        <img src="<?= $link->asset('images/' . $quiz->getQuizImg()) ?>"
                                             alt="<?= e($quiz->getQuizName()) ?>"
                                             style="display: block; margin: auto; width: 100px; height: 70px; object-fit: cover; border-radius: 6px;">
                                    </td>
                                    <td>
                                        <a href="<?= $link->url('admin.editquiz', ['id' => $quiz->getQuizId()]) ?>"
                                           class="btn btn-primary btn-sm">
                                            Upraviť
                                        </a>
                                        <form method="post"
                                              action="<?= $link->url('admin.deletequiz', ['id' => $quiz->getQuizId()]) ?>"
                                              style="display: inline;"
                                              onsubmit="return confirm('Naozaj chceš vymazať kvíz?');">

                                            <button type="submit" class="btn btn-danger btn-sm">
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

            <!-- otazky -->
            <div>
                <hr class="my-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Správa otázok</h3>
                    <a href="<?= $link->url('admin.createQuestion') ?>"
                       class="btn btn-primary">
                        + Pridať otázku
                    </a>
                </div>

                <!-- FILTER PODĽA KVÍZU -->
                <form method="post" class="mb-3">
                    <label for="quizFilter" class="form-label">
                        Filtrovať otázky podľa kvízu:
                    </label>
                    <div class="d-flex gap-2">
                        <select name="quiz_id"
                                id="quizFilter"
                                class="form-select"
                                style="max-width: 300px;">
                            <option value="0" <?= $selectedQuizId === 0 ? 'selected' : '' ?>>
                                Všetky kvízy
                            </option>

                            <?php foreach ($quizzes as $quiz): ?>
                                <option value="<?= e($quiz->getQuizId()) ?>"
                                        <?= $selectedQuizId === $quiz->getQuizId() ? 'selected' : '' ?>>
                                    <?= e($quiz->getQuizName()) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit" class="btn btn-secondary">
                            Filtrovať
                        </button>

                        <a href="<?= $link->url('admin.index') ?>" class="btn btn-outline-secondary">
                            Zrušiť filter
                        </a>

                    </div>
                </form>

                <!-- SCROLLOVATEĽNÁ TABUĽKA -->
                <div class="scrollable-table">
                    <table class="table table-striped table-bordered mb-0"
                           style="
                               min-width: 1100px;
                               table-layout: fixed;
                               width: 100%;
                           ">
                        <colgroup>
                            <col style="width: 2.2%;">
                            <col style="width: 7%;">
                            <col style="width: 25%;">
                            <col style="width: 8%;">
                            <col style="width: 8%;">
                            <col style="width: 8%;">
                            <col style="width: 8%;">
                            <col style="width: 7%;">
                        </colgroup>

                        <thead class="table-dark" style="position: sticky; top: 0; z-index: 2;">
                            <tr>
                                <th>ID</th>
                                <th>Kategória otázky</th>
                                <th>Otázka</th>
                                <th>Odpoveď A</th>
                                <th>Odpoveď B</th>
                                <th>Odpoveď C</th>
                                <th>Odpoveď D</th>
                                <th>Akcie</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php if (empty($questions)): ?>
                            <tr>
                                <td colspan="8" class="text-center">
                                    Pre vybraný kvíz sa nenašli žiadne otázky.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($questions as $question): ?>
                                <tr>
                                    <td><?= e($question->getQuestionId()) ?></td>
                                    <td>
                                        <?php
                                        $quizName = 'Neznámy kvíz';

                                        foreach ($quizzes as $quiz) {
                                            if ($quiz->getQuizId() === $question->getQuizId()) {
                                                $quizName = $quiz->getQuizName();
                                                break;
                                            }
                                        }
                                        ?>
                                        <?= e($quizName) ?>
                                    </td>
                                    <td style="white-space: normal; overflow-wrap: anywhere;">
                                        <?= e($question->getQuestionText()) ?>
                                    </td>

                                    <?php
                                    $answers = [
                                            'A' => $question->getAnswerA(),
                                            'B' => $question->getAnswerB(),
                                            'C' => $question->getAnswerC(),
                                            'D' => $question->getAnswerD()
                                    ];
                                    ?>

                                    <?php foreach ($answers as $letter => $answer): ?>
                                        <td style="white-space: normal; overflow-wrap: anywhere;">
                                            <span style="
                                                    font-weight: bold;
                                                    color: <?= $question->getCorrectAnswer() === $letter ? '#198754' : '#dc3545' ?>;
                                                    ">
                                                <?= e($answer) ?>
                                            </span>
                                        </td>

                                    <?php endforeach; ?>
                                    <td>
                                        <div class="d-flex flex-row gap-1">
                                            <a href="<?= $link->url('admin.editquestion', ['id' => $question->getQuestionId()]) ?>"
                                               class="btn btn-primary btn-sm">
                                                Upraviť
                                            </a>

                                            <form method="post"
                                                  action="<?= $link->url('admin.deletequestion', ['id' => $question->getQuestionId()]) ?>"
                                                  onsubmit="return confirm('Naozaj chceš vymazať túto otázku?');">

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Vymazať
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>