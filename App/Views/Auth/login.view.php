<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">
                    <h4 class="card-title text-center">Ak si chcete zahrať, musíte sa prihlásiť</h4>
                    <div class="text-center text-danger mb-3">
                        <?= e($message ?? null) ?>
                    </div>
                    <form class="form-signin" method="post" action="<?= $link->url("login") ?>">
                        <div class="form-label-group mb-3">
                            <label for="username" class="form-label">Meno</label>
                            <input name="username" type="text" id="username" class="form-control" placeholder="Meno"
                                   required autofocus>
                        </div>

                        <div class="form-label-group mb-3">
                            <label for="password" class="form-label">Heslo</label>
                            <input name="password" type="password" id="password" class="form-control"
                                   placeholder="Heslo" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary" type="submit" name="submit">Prihlásiť sa
                            </button>
                        </div>
                    </form>
                    <hr>
                    <p class="text-center mb-0">
                        Ešte nemáš účet?
                        <a href="<?= $link->url('auth.register') ?>">Zaregistruj sa</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
