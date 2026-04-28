<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>FitTrack - Criar Conta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card card-custom p-4">
                    <h4 class="text-center mb-4 fw-semibold">Nova Conta</h4>
                    <form action="<?= BASE_URL ?>/usuarios/salvar" method="POST">
                        
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">NOME</label>
                            <input type="text" name="nome" class="form-control form-control-lg" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">E-MAIL</label>
                            <input type="email" name="email" class="form-control form-control-lg" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">SENHA</label>
                            <input type="password" name="senha" class="form-control form-control-lg" required>
                        </div>

                        <?php if (isset($_SESSION['usuario_perfil']) && $_SESSION['usuario_perfil'] === 'admin'): ?>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">PERFIL DE ACESSO</label>
                                <select name="perfil" class="form-select form-select-lg">
                                    <option value="comum">Usuário Comum</option>
                                    <option value="admin">Administrador</option>
                                </select>
                            </div>
                        <?php else: ?>
                            <input type="hidden" name="perfil" value="comum">
                        <?php endif; ?>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-dark btn-lg">Cadastrar</button>
                        </div>
                    </form>
                    
                    <div class="mt-3 text-center">
                        <a href="<?= BASE_URL ?>/login" class="text-decoration-none text-muted small">Voltar para o login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>