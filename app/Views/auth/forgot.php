<?php $serverError = session('error'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña · Actas</title>
    <meta name="theme-color" content="#16203a">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= base_url('assets/icons/favicon-48.png') ?>?v=20260615b">
    <?= $this->include("partials/pwa_head") ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --navy:#16203a; --navy-deep:#0d1528; --gold:#c9a24b; --gold-dark:#8a6a24; --gold-btn:#b0883a; --err:#b42318; }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh; margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #1f2937;
            background:
                radial-gradient(1200px 600px at 15% -10%, rgba(201,162,75,.18), transparent 60%),
                radial-gradient(900px 500px at 110% 110%, rgba(201,162,75,.10), transparent 55%),
                linear-gradient(160deg, var(--navy) 0%, var(--navy-deep) 100%);
            display: flex; align-items: center; justify-content: center; padding: 56px 20px 24px;
        }
        .auth-card {
            position: relative; width: 100%; max-width: 420px;
            background: #fff; border-radius: 22px; padding: 60px 28px 26px;
            box-shadow: 0 24px 60px rgba(0,0,0,.45); border: 1px solid rgba(255,255,255,.06);
        }
        .brand-badge {
            position: absolute; top: -42px; left: 50%; transform: translateX(-50%);
            width: 84px; height: 84px; border-radius: 24px; background: #fff;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 12px 28px rgba(13,21,40,.22); border: 1px solid rgba(201,162,75,.45);
        }
        .brand-badge img { width: 58px; height: 58px; }
        .auth-title { font-weight: 800; color: var(--navy); font-size: 1.35rem; margin: 0 0 4px; }
        .auth-sub { color: #4b5563; font-size: .9rem; margin: 0; }

        /* Pasos: qué va a pasar */
        .steps { list-style: none; padding: 0; margin: 0; display: grid; gap: 10px; counter-reset: paso; }
        .steps li { display: flex; gap: 10px; align-items: flex-start; font-size: .8rem; color: #374151; line-height: 1.4; }
        .steps li::before {
            counter-increment: paso; content: counter(paso);
            flex: 0 0 22px; height: 22px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            background: rgba(201,162,75,.18); color: var(--gold-dark); font-weight: 700; font-size: .78rem;
        }

        .field { margin-bottom: 18px; }
        .form-label { font-weight: 600; font-size: .86rem; color: #374151; margin-bottom: 2px; }
        .hint { display: block; color: #6b7280; font-size: .8rem; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-wrap .bi {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: var(--gold-dark); pointer-events: none;
        }
        .form-control {
            font: inherit; font-size: max(1rem, 1em); min-height: 48px;
            padding-left: 42px; border-radius: 12px; border-color: #9ca3af;
        }
        .form-control:focus { border-color: var(--gold); box-shadow: 0 0 0 .22rem rgba(201,162,75,.25); }
        .form-control:focus-visible { outline: 2px solid var(--navy); outline-offset: 2px; }

        /* Validación solo tras interactuar (:user-invalid) */
        .error-msg { display: none; color: var(--err); font-size: .82rem; margin-top: 6px; }
        :is(.form-control:user-invalid, .form-control.user-invalid-fallback, .form-control[data-server-error]) {
            border-color: var(--err); background-color: #fef3f2;
        }
        :is(.form-control:user-invalid, .form-control.user-invalid-fallback) ~ .error-msg { display: block; }

        .btn-gold {
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-btn) 100%);
            color: var(--navy); font-weight: 700; border: none; min-height: 48px; border-radius: 12px;
            box-shadow: 0 8px 20px rgba(201,162,75,.35); transition: transform .15s, box-shadow .15s;
        }
        .btn-gold:hover { transform: translateY(-1px); box-shadow: 0 12px 26px rgba(201,162,75,.45); color: var(--navy); }
        .btn-gold:focus-visible { outline: 3px solid var(--navy); outline-offset: 2px; }
        .btn-gold:disabled { opacity: .75; transform: none; color: var(--navy); }
        @media (prefers-reduced-motion: reduce) { .btn-gold { transition: none; } .btn-gold:hover { transform: none; } }

        .back-link {
            display: inline-flex; align-items: center; gap: 6px; min-height: 44px; padding: 0 6px;
            color: var(--gold-dark); font-size: .88rem; font-weight: 600; text-decoration: none;
        }
        .back-link:hover { text-decoration: underline; }
        .help-note {
            margin-top: 18px; padding: 12px 14px; border-radius: 12px; background: #f8fafc;
            border: 1px solid #e5e7eb; font-size: .8rem; color: #4b5563; line-height: 1.45;
        }
        .help-note .bi { color: var(--gold-dark); }
        .help-title { font-size: .84rem; font-weight: 700; color: var(--navy); margin: 0 0 10px; }
        .visually-hidden:where(:not(:focus-within, :active)) {
            position: absolute !important; clip-path: inset(50%) !important; overflow: hidden !important;
            width: 1px !important; height: 1px !important; margin: -1px !important;
            padding: 0 !important; border: 0 !important; white-space: nowrap !important;
        }
    </style>
</head>
<body>
    <main class="auth-card">
        <div class="brand-badge">
            <img src="<?= base_url('assets/icons/entrega-05.png') ?>" alt="Actas">
        </div>

        <div class="text-center mb-4">
            <h1 class="auth-title" id="forgot-title">¿Olvidaste tu contraseña?</h1>
            <p class="auth-sub">Escribe tu correo y te enviaremos un enlace para crear una nueva.</p>
        </div>

        <?php if ($serverError): ?>
            <div class="alert alert-danger py-2 small d-flex gap-2" role="alert" id="server-error">
                <i class="bi bi-exclamation-triangle-fill" role="img" aria-label="Error"></i>
                <span><?= esc($serverError) ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('password/forgot') ?>" method="post" id="forgot-form" aria-labelledby="forgot-title">
            <?= csrf_field() ?>
            <div class="field">
                <label class="form-label" for="email">Correo electrónico</label>
                <span class="hint" id="email-hint">Ejemplo: nombre@dominio.com</span>
                <div class="input-wrap">
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?= esc(old('email')) ?>"
                           autocomplete="username" spellcheck="false" enterkeyhint="send"
                           maxlength="190" required autofocus
                           aria-describedby="email-hint<?= $serverError ? ' server-error' : '' ?>"
                           aria-invalid="<?= $serverError ? 'true' : 'false' ?>"
                           <?= $serverError ? 'data-server-error' : '' ?>
                           data-error="email-error">
                    <div id="email-error" class="error-msg">
                        <i class="bi bi-x-circle-fill" role="img" aria-label="Error"></i>
                        Escribe un correo válido, por ejemplo nombre@dominio.com.
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-gold w-100" id="forgot-submit">
                <span class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true"></span>
                <span class="btn-label">Enviar enlace de recuperación</span>
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= base_url('login') ?>" class="back-link">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver a iniciar sesión
            </a>
        </div>

        <section class="help-note" aria-labelledby="next-title">
            <h2 class="help-title" id="next-title"><i class="bi bi-info-circle me-1" aria-hidden="true"></i>¿Qué sigue?</h2>
            <ol class="steps">
                <li>Revisa tu bandeja de entrada y también la carpeta de spam o correo no deseado.</li>
                <li>Abre el enlace dentro de la próxima hora; después vence y tendrás que pedir otro.</li>
                <li>Si ya no usas ese correo, pide al administrador de Actas que lo actualice.</li>
            </ol>
        </section>
    </main>

    <div aria-live="polite" class="visually-hidden" id="announcer"></div>

    <script>
    (function () {
        var form = document.getElementById('forgot-form');
        var input = document.getElementById('email');
        var btn = document.getElementById('forgot-submit');
        var announcer = document.getElementById('announcer');
        var supportsUserInvalid = CSS.supports('selector(:user-invalid)');
        var touched = false;

        // Enlaza el mensaje de error en aria-describedby solo mientras se muestra.
        function linkError(shown) {
            var ids = (input.getAttribute('aria-describedby') || '').split(/\s+/)
                .filter(function (id) { return id && id !== 'email-error'; });
            if (shown) ids.push('email-error');
            input.setAttribute('aria-describedby', ids.join(' '));
        }

        function isUserInvalid() {
            return supportsUserInvalid ? input.matches(':user-invalid') : (touched && !input.validity.valid);
        }

        function sync(announce) {
            var invalid = isUserInvalid();
            if (!supportsUserInvalid) input.classList.toggle('user-invalid-fallback', invalid);
            if (invalid || !input.hasAttribute('data-server-error')) {
                input.setAttribute('aria-invalid', invalid ? 'true' : 'false');
            }
            linkError(invalid);
            if (invalid && announce) {
                announcer.textContent = '';
                setTimeout(function () { announcer.textContent = 'Correo electrónico: escribe un correo válido, por ejemplo nombre@dominio.com.'; }, 500);
            }
        }

        input.addEventListener('input', function () {
            // Al corregir, se retira el error que vino del servidor.
            if (input.hasAttribute('data-server-error')) {
                input.removeAttribute('data-server-error');
                input.setAttribute('aria-invalid', 'false');
                var ids = (input.getAttribute('aria-describedby') || '').split(/\s+/)
                    .filter(function (id) { return id && id !== 'server-error'; });
                input.setAttribute('aria-describedby', ids.join(' '));
            }
            if (touched) sync(false);
        });
        input.addEventListener('blur', function () {
            if (input.value !== '') touched = true;
            sync(true);
        });
        input.addEventListener('invalid', function () { touched = true; sync(false); });

        // Evita el doble envío: se desactiva solo después de un envío válido.
        form.addEventListener('submit', function () {
            if (!form.checkValidity()) return;
            btn.disabled = true;
            btn.querySelector('.spinner-border').classList.remove('d-none');
            btn.querySelector('.btn-label').textContent = 'Enviando…';
        });
        // Si el usuario vuelve con el botón Atrás (bfcache), reactivar el botón.
        window.addEventListener('pageshow', function () {
            btn.disabled = false;
            btn.querySelector('.spinner-border').classList.add('d-none');
            btn.querySelector('.btn-label').textContent = 'Enviar enlace de recuperación';
        });
    })();
    </script>
</body>
</html>
