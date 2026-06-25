<?php
include_once('includes/layout/header.php');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="public/fullcalendario/css/custom.css" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Document</title>
    
</head>

<body id="page-top">


    <!-- Page Wrapper -->
    <div id="wrapper">
        <?php include_once('includes/layout/menulateral.php'); ?>
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <?php include_once('includes/layout/nav.php'); ?>

                <?php
                $pg = "dashboard";
                if (isset($_GET['pg'])) {
                    $pg = addslashes($_GET['pg']);
                }
                switch ($pg) {

                    case 'pgcaddespesas':
                        include_once("views/caddespesas.php");
                        break;

                    case 'pglistadespesas':
                        include_once("views/listadespesas.php");
                        break;

                    case 'pgcadmetas':
                        include_once("views/cadmetas.php");
                        break;

                    case 'pgcadreceitas':
                        include_once("views/cadreceitas.php");
                        break;

                    case 'pglistareceitas':
                        include_once("views/listareceitas.php");
                        break;


                    case 'pgdashboard':
                        include_once("includes/layout/dashboard.php");
                        break;

                        // default:
                        // include_once("includes/erro404.php");
                        // break;
                }
                ?>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>


    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src='public/fullcalendario/js/index.global.min.js'></script>
    <script src='public/fullcalendario/js/core/locales-all.global.min.js'></script>
    <script src='public/fullcalendario/js/custom.js'></script>
</body>

</html>