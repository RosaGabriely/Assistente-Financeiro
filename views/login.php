<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Assistant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="login-card">
        <div class="logo">
            $
        </div>
       <h3 class="text-center mt-3">
        FinancialAssistant
       </h3>

       <p class="text-center small-text">
        Seu assistente financeiro pessoal.
       </p>

       <form action="login.php" method="POST">


        <div class="mb-3">

            <label class="form-label">
                Email
            </label>

            <input 
            type="email"
            class="form-control"
            placeholder="Digite seu email"
            name="email"
            required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Senha
            </label>

            <input 
            type="password"
            class="form-control"
            placeholder="Digite sua senha"
            name="senha"
            required>

        </div>
    <button class="btn btn-login w-100">
            Entrar
        </button>


    </form>


    <div class="text-center mt-3">

        <small>
            Ainda não possui conta?
            <a href="cadastro.php" class="text-success">
                Criar conta
            </a>
        </small>

    </div>


</div>


</body>
</html>