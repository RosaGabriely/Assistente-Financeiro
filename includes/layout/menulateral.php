<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar"
    style="background:#0F172A;">

    <!-- Logo -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center"
        href="?pg=pgdashboard">

        <div class="sidebar-brand-icon">
            <i class="bi bi-wallet2 text-success" style="font-size:2rem;"></i>
        </div>

        <div class="sidebar-brand-text mx-2 text-white">
            FinControl
        </div>

    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="?pg=pgdashboard">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Financeiro
    </div>

    <!-- Receitas -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse"
        data-target="#collapseReceitas"
        aria-expanded="true"
        aria-controls="collapseReceitas">
        <i class="bi bi-cash-coin"></i>
        <span>Receitas</span>
    </a>
    <div id="collapseReceitas" class="collapse"
        data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">
                Gestão de Receitas
            </h6>
            <a class="collapse-item" href="?pg=pgcadreceitas">Nova Receita</a>
            <a class="collapse-item" href="?pg=pglistareceitas">Listar Receitas</a>
            <a class="collapse-item" href="?pg=pgcategoriareceita">Categorias </a>
        </div>
    </div>
</li>

    <!-- Despesas -->
    <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse"
        data-target="#collapseDespesas"
        aria-expanded="true"
        aria-controls="collapseDespesas">
        <i class="bi bi-cash-coin"></i>
        <span>Despesas</span>
    </a>
    <div id="collapseDespesas" class="collapse"
        data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">
                Gestão de Despesas
            </h6>
            <a class="collapse-item" href="?pg=pgcaddespesas">Nova Despesa</a>
            <a class="collapse-item" href="?pg=pglistadespesas">Listar Despesa</a>
            <a class="collapse-item" href="?pg=pgcategoriadespesas">Categorias </a>
        </div>
    </div>
</li>

    <!-- Categorias -->
    <li class="nav-item">
        <a class="nav-link" href="?pg=categorias">
            <i class="bi bi-tags-fill"></i>
            <span>Categorias</span>
        </a>
    </li>

    <!-- Contas -->
    <li class="nav-item">
        <a class="nav-link" href="?pg=contas">
            <i class="bi bi-credit-card"></i>
            <span>Contas</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Planejamento
    </div>

    <!-- Metas -->
    <li class="nav-item">
        <a class="nav-link" href="?pg=metas">
            <i class="bi bi-bullseye"></i>
            <span>Metas Financeiras</span>
        </a>
    </li>

    <!-- Orçamento -->
    <li class="nav-item">
        <a class="nav-link" href="?pg=orcamento">
            <i class="bi bi-pie-chart-fill"></i>
            <span>Orçamento</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Relatórios
    </div>

    <li class="nav-item">
        <a class="nav-link" href="?pg=relatorios">
            <i class="bi bi-bar-chart-fill"></i>
            <span>Relatórios</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Sistema
    </div>

    <li class="nav-item">
        <a class="nav-link" href="?pg=configuracoes">
            <i class="bi bi-gear-fill"></i>
            <span>Configurações</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="?pg=perfil">
            <i class="bi bi-person-circle"></i>
            <span>Meu Perfil</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Card Financeiro -->
    <div class="sidebar-card text-center d-none d-lg-flex">

        <h6 class="text-success">
            <i class="bi bi-graph-up-arrow"></i>
            Resumo
        </h6>

        <p class="small text-white">
            Saldo Atual
            <br>
            <strong>R$ 0,00</strong>
        </p>

        <p class="small text-white">
            Receitas
            <br>
            <strong>R$ 0,00</strong>
        </p>

        <p class="small text-white">
            Despesas
            <br>
            <strong>R$ 0,00</strong>
        </p>

    </div>

</ul>