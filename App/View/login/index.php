<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diário de Treinos - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            background-color: #ffffff;
            width: 100%;
            max-width: 400px;
        }
        .btn-custom {
            background-color: #1a1a1a;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-custom:hover {
            background-color: #333333;
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="card card-custom p-4 mx-3">
    <h3 class="mb-4 text-center fw-semibold" style="color: #1a1a1a;">Acesso ao Sistema</h3>
    
    <?php if (isset($_GET['sucesso'])): ?>
        <div class="alert alert-success text-center small py-2 mb-4" role="alert">
            Conta criada com sucesso! Faça seu login.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['erro'])): ?>
        <div class="alert alert-danger text-center small py-2 mb-4" role="alert">
            E-mail ou senha incorretos.
        </div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/login/autenticar" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label text-muted small fw-bold text-uppercase">E-mail</label>
            <input type="email" class="form-control form-control-lg" id="email" name="email" required>
        </div>

        <div class="mb-4">
            <label for="senha" class="form-label text-muted small fw-bold text-uppercase">Senha</label>
            <input type="password" class="form-control form-control-lg" id="senha" name="senha" required>
        </div>

        <div class="d-grid mt-2">
            <button type="submit" class="btn btn-custom btn-lg">Entrar</button>
        </div>
    </form>
    
    <div class="mt-4 text-center">
        <a href="<?= BASE_URL ?>/registrar" class="text-decoration-none text-muted small">Não tem conta? Crie uma agora</a>
    </div>
</div>

</body>
</html>