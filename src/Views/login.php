<div class="container auth-page">
    <h1 class="page-title">Вход</h1>

    <form class="auth-form" method="POST" action="/login">
        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">

        <?php if (!empty(($errors ?? [])['general'])): ?>
            <div class="form-error-box"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <div class="form-group">
            <label>Логин</label>
            <input type="text" name="login" value="<?= e(($old ?? [])['login'] ?? '') ?>" autocomplete="username" autofocus>
            <?php if (!empty(($errors ?? [])['login'])): ?>
                <span class="field-error"><?= e($errors['login']) ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password" autocomplete="current-password">
            <?php if (!empty(($errors ?? [])['password'])): ?>
                <span class="field-error"><?= e($errors['password']) ?></span>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary btn-full">Войти</button>

        <p class="auth-alt">Нет аккаунта? <a href="/register">Зарегистрироваться</a></p>
    </form>
</div>
