<div class="container p-5">
    <h1 class="text-light mb-5">Contact Me</h1>
    <div class="d-flex flex-column justify-content-center gap-3 pb-md-5">
        <div class="d-flex gap-2 btn btn-danger py-2 px-4 rounded">
            <?php
                echo "<i class='ti ti-mail fs-4 text-light'></i>";
                echo anchor('mailto:'.$email , $email, ['class' => 'text-decoration-none text-light']); 
            ?>
        </div>

        <div class="d-flex gap-2 btn btn-primary py-2 px-4 rounded">
            <?php
                echo "<i class='ti ti-brand-linkedin fs-4 text-light'></i>";
                echo anchor(''.$linkedin, 'Linkedin', ['class' => 'text-decoration-none text-light']);
            ?>
        </div>

        <div class="d-flex gap-2 btn btn-success py-2 px-4 rounded">
            <?php
                echo "<i class='ti ti-brand-whatsapp fs-4 text-light'></i>";
                echo anchor('https://wa.me/'.$wa, 'Whatsapp', ['class' => 'text-decoration-none text-light']);
            ?>
        </div>
    </div>
</div>