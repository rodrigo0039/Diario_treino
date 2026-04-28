<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diário de Treinos - Histórico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', 'Segoe UI', sans-serif; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background-color: #ffffff; }
        .table th { background-color: #1a1a1a; color: #ffffff; border: none; font-weight: 500; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px; }
        .table td { vertical-align: middle; color: #4a4a4a; }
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
        <div class="col-md-8">
            <h3 class="mb-4 text-center fw-semibold" style="color: #1a1a1a;">Histórico de Treinos</h3>
            
            <div class="card card-custom overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Data e Hora</th>
                                <th>Exercício</th>
                                <th>Carga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($treinos)): ?>
                                <?php foreach ($treinos as $treino): ?>
                                    <tr>
                                        <td class="ps-4 text-muted small">
                                            <?= date('d/m/Y H:i', strtotime($treino['data_registro'])) ?>
                                        </td>
                                        <td class="fw-medium">
                                            <?= htmlspecialchars($treino['exercicio']) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($treino['cargas']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-5">
                                        Nenhum treino registrado ainda. Comece a treinar!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-4 text-center">
                <a href="<?= BASE_URL ?>/treinos/cadastrar" class="btn btn-outline-dark px-4 py-2 rounded-pill fw-medium">Registrar Novo Treino</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>