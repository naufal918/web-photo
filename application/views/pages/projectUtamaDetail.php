<div class="position-relative bg-red-200 top-0 tutup-for-phone" id="hero">
    <div class="h-100 bg-secondary" 
        style="background-image: url('assets/images/<?= $imageUtama ?>');
                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;
                opacity: 0.3;">
    </div>
    <div class="gradient position-absolute lebar-full"></div>
</div>

<div class="container pembungkus-list-card text-light mt-3 mt-md-4">
    <div class="p-1 mb-5">
        <img src="<?php echo base_url("assets/images/$imageUtama"); ?>" alt="" class="w-100 mb-3 rounded">
        <div class="card bg-dark p-2 mb-5">
            <h2><?= $nama; ?></h2>
            <p class="text-light mt-2" style="text-align: justify;"><?= $caption; ?></p>
        </div>
    </div>

</div>