<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack - Registrar Treino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', 'Segoe UI', sans-serif; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background-color: #ffffff; }
        .btn-custom { background-color: #1a1a1a; color: #ffffff; border: none; border-radius: 8px; font-weight: 500; }
        .btn-custom:hover { background-color: #333333; color: #ffffff; }
        .form-control { border-radius: 8px; border: 1px solid #dee2e6; }
        .form-control:focus { box-shadow: none; border-color: #1a1a1a; }
        .navbar-custom { background-color: #1a1a1a; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/treinos/listar">FitTrack</a>
        <div class="ms-auto d-flex align-items-center">
            <span class="text-light me-3 small">Olá, <strong><?= htmlspecialchars($_SESSION['usuario_nome']) ?></strong></span>
            <?php if ($_SESSION['usuario_perfil'] === 'admin'): ?>
                <a href="<?= BASE_URL ?>/admin/treinos" class="btn btn-outline-warning btn-sm me-2">Painel Admin</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/logout" class="btn btn-danger btn-sm px-3">Sair</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h3 class="mb-4 text-center fw-semibold" style="color: #1a1a1a;">Registrar Treino</h3>
            <div class="card card-custom p-4">
                <form action="<?= BASE_URL ?>/treinos/salvar" method="POST">
                    <div class="mb-3">
                        <label for="exercicio" class="form-label text-muted small fw-bold text-uppercase">Exercício</label>
                        <input type="text" class="form-control form-control-lg" id="exercicio" name="exercicio" 
                               placeholder="Ex: Cadeira Abdutora" required minlength="3" maxlength="50">
                    </div>

                    <div class="mb-4">
                        <label for="cargas" class="form-label text-muted small fw-bold text-uppercase">Carga</label>
                        <input type="text" class="form-control form-control-lg" id="cargas" name="cargas" 
                               placeholder="Ex: 50 kg" required maxlength="20">
                    </div>

                    <div class="d-grid mt-2">
                        <button type="submit" class="btn btn-custom btn-lg">Salvar Registro</button>
                    </div>
                </form>
            </div>
            <div class="mt-4 text-center">
                <a href="<?= BASE_URL ?>/treinos/listar" class="text-decoration-none text-muted small">Visualizar histórico completo</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>