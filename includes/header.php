<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
?>

<nav class="navbar navbar-custom navbar-fixed-top" role="navigation" style="background-color: #000; border: none;">
    <div class="container-fluid">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#sidebar-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar" style="background-color: #fff;"></span>
                <span class="icon-bar" style="background-color: #fff;"></span>
                <span class="icon-bar" style="background-color: #fff;"></span>
            </button>
            <a class="navbar-brand" href="dashboard.php" style="color: #fff;"><strong>Gestión de Gastos 👌</strong></a>
        </div>
    </div>
</nav>
