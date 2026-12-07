<section class="card error-card">
    <div class="card-body">
        <h1><?= e($data['title'] ?? 'Error') ?></h1>
        <p><?= e($data['message'] ?? 'Ocurrió un problema.') ?></p>
        <div class="app-actions">
            <a>
                <form action="index.php?route=logout" method="post" class="nav-logout">
                    <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                    <button type="submit" class="btn btn-primary">Cerrar sesión</button>
                </form>
            </a>
            <a class="btn btn-outline" href="diagnostico.php">Diagnóstico local</a>
        </div>
    </div>
</section>