<div class="container">
    <div class="d-flex flex-column-reverse flex-md-row justify-content-between align-items-center p-4 p-md-5">
        <div class="animate__animated animate__fadeInLeftBig">
            <h4 class="text-secondary">Hi,I'm</h4>
            <h1 class="display-5 fw-bold text-light"><?= $nama ?></h1>
        </div>

        <div class="mb-3 animate__animated animate__fadeInRightBig" 
            style="background-image: url('<?= base_url('assets/images/'.$gambar); ?>');
                    background-position: center;
                    background-repeat: no-repeat;
                    background-size: cover;
                    height: 350px;
                    width: 350px; ">
        </div>
    </div>

    <div class="d-flex justify-content-center p-4 p-md-5 animate__animated animate__fadeIn animate__delay-1s">
        <hr class="text-light">
        <p class="fs-5 text-light text-justify text-md-center w-100 w-md-75"><?= $bio ?></p>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-center gap-md-4 pb-md-5 ">
        <div class="d-flex gap-2 btn btn-danger py-2 px-4 rounded animate__animated animate__bounceInUp animate__delay-1s">
            <?php
                echo "<i class='ti ti-mail fs-4 text-light'></i>";
                echo anchor('mailto:'.$email , $email, ['class' => 'text-decoration-none text-light']); 
            ?>
        </div>

        <div class="d-flex gap-2 btn btn-primary py-2 px-4 rounded animate__animated animate__bounceInUp animate__delay-2s">
            <?php
                echo "<i class='ti ti-brand-linkedin fs-4 text-light'></i>";
                echo anchor(''.$linkedin, 'Linkedin', ['class' => 'text-decoration-none text-light']);
            ?>
        </div>

        <div class="d-flex gap-2 btn btn-success py-2 px-4 rounded animate__animated animate__bounceInUp animate__delay-3s">
            <?php
                echo "<i class='ti ti-brand-whatsapp fs-4 text-light'></i>";
                echo anchor('https://wa.me/'.$wa, 'Whatsapp', ['class' => 'text-decoration-none text-light']);
            ?>
        </div>
    </div>

    
</div>