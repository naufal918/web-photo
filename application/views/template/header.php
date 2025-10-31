<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link rel="icon" href="<?php echo base_url('assets/images/logo.png'); ?>" type="image/x-icon">
    <!-- css link -->
    <link rel="stylesheet" href="<?php echo base_url('assets/CSS/style.css'); ?>">
    <!-- bootstrap framework -->
    <link rel="stylesheet" href="<?php echo base_url('assets/bootstrap-5.2.3-dist/css/bootstrap.min.css'); ?>">
    <!-- CDN Tabler Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/iconfont/tabler-icons.min.css">
    <!-- CDN Animated Css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

</head>
<body class="bg-dark">
    <header class="bg-dark d-flex align-items-center">
        <nav class="container d-flex justify-content-between align-items-center">
            <div class="d-flex gap-3 align-items-center">
                <img src="<?php echo base_url('assets/images/logo.png'); ?>" alt="logo"
                    class="logo">
                <h5 class="pt-1 text-light">Naufal Abdullah</h5>
            </div>
            <div class=" gap-5 ling align-items-center tutup">
                <?php 
                    
                    
                    echo anchor('user', 'Home', ['class' => '']);
                    echo $login ? anchor('dashboard', 'Dashboard', ['class' => '']) : '';
                    echo anchor('about', 'About Me', ['class' => '']);
                    echo $login ? anchor('logout', 'Logout', ['class' => 'tombol text-light py-2 px-4 rounded']) : anchor('login', 'Login', ['class' => 'tombol text-light py-2 px-4 rounded']);
                ?>

                
            </div>
        </nav>
    </header>
    
