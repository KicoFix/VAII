
<?php

/** @var string|null $error */
/** @var string|null $success */
/** @var Framework\Support\LinkGenerator $link */
?>

<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">
                    <h5 class="card-title text-center">Registrácia</h5>
                    <?php if (!empty($error)): ?>
                        <div class="text-center text-danger mb-3">
                            <?= e($error) ?>
                        </div>
                    <?php endif; ?>
                    <form method="post" action="<?= $link->url('auth.register') ?>">
                        <div class="mb-3">
                            <label for="username" class="form-label">Používateľské meno</label>
                            <input
                                type="text"
                                name="username"
                                id="username"
                                class="form-control"
                                minlength="3"
                                maxlength="50"
                                required
                                autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Heslo</label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                minlength="8"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirm" class="form-label">Potvrdenie hesla</label>
                            <input
                                type="password"
                                name="password_confirm"
                                id="password_confirm"
                                class="form-control"
                                minlength="8"
                                required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary" type="submit">
                                Zaregistrovať sa
                            </button>
                        </div>
                    </form>
                    <hr>
                    <p class="text-center mb-0">
                        Už máš účet?
                        <a href="<?= $link->url('auth.login') ?>">Prihlás sa</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
