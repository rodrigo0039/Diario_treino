<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo - Treinos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .badge-user { background-color: #e9ecef; color: #1a1a1a; font-weight: 600; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4 fw-semibold">Relatório Geral de Atividades</h3>
    <div class="card card-custom overflow-hidden">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Usuário</th>
                    <th>Exercício</th>
                    <th>Carga</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($treinos as $treino): ?>
                <tr>
                    <td><span class="badge badge-user p-2"><?= htmlspecialchars($treino['nome_usuario']) ?></span></td>
                    <td><?= htmlspecialchars($treino['exercicio']) ?></td>
                    <td><?= htmlspecialchars($treino['cargas']) ?></td>
                    <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($treino['data_registro'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>