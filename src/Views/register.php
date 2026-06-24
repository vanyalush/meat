<div class="container auth-page">
    <h1 class="page-title">Регистрация</h1>

    <form class="auth-form" id="registerForm" novalidate>
        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">

        <div class="form-row">
            <div class="form-group">
                <label>Фамилия *</label>
                <input type="text" name="surname" value="<?= e(($old ?? [])['surname'] ?? '') ?>" autocomplete="family-name">
                <span class="field-error" data-field="surname"><?= e(($errors ?? [])['surname'] ?? '') ?></span>
            </div>
            <div class="form-group">
                <label>Имя *</label>
                <input type="text" name="name" value="<?= e(($old ?? [])['name'] ?? '') ?>" autocomplete="given-name">
                <span class="field-error" data-field="name"><?= e(($errors ?? [])['name'] ?? '') ?></span>
            </div>
        </div>

        <div class="form-group">
            <label>Отчество</label>
            <input type="text" name="patronymic" value="<?= e(($old ?? [])['patronymic'] ?? '') ?>">
            <span class="field-error" data-field="patronymic"><?= e(($errors ?? [])['patronymic'] ?? '') ?></span>
        </div>

        <div class="form-group">
            <label>Логин *</label>
            <input type="text" name="login" value="<?= e(($old ?? [])['login'] ?? '') ?>" autocomplete="username">
            <span class="field-error" data-field="login"><?= e(($errors ?? [])['login'] ?? '') ?></span>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" value="<?= e(($old ?? [])['email'] ?? '') ?>" autocomplete="email">
            <span class="field-error" data-field="email"><?= e(($errors ?? [])['email'] ?? '') ?></span>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Пароль *</label>
                <input type="password" name="password" autocomplete="new-password">
                <span class="field-error" data-field="password"><?= e(($errors ?? [])['password'] ?? '') ?></span>
            </div>
            <div class="form-group">
                <label>Повторите пароль *</label>
                <input type="password" name="password_repeat" autocomplete="new-password">
                <span class="field-error" data-field="password_repeat"><?= e(($errors ?? [])['password_repeat'] ?? '') ?></span>
            </div>
        </div>

        <div class="form-group form-check">
            <label>
                <input type="checkbox" name="rules" <?= !empty(($old ?? [])['rules']) ? 'checked' : '' ?>>
                Я принимаю правила регистрации
            </label>
            <span class="field-error" data-field="rules"><?= e(($errors ?? [])['rules'] ?? '') ?></span>
        </div>

        <button type="submit" class="btn btn-primary btn-full">Зарегистрироваться</button>

        <p class="auth-alt">Уже есть аккаунт? <a href="/login">Войти</a></p>
    </form>
</div>
