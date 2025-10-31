<div class="position-relative bg-red-200 top-0 tutup-for-phone" id="hero">

    <div class=" h-100" 
        style="background-image: url('assets/images/<?= $imageUtama; ?>');
                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;">
    </div>
    <div class="gradient position-absolute lebar-full">
    </div>
    <div class="container position-absolute name-hero">
            <h1 class="leading-thight text-4xl text-white mb-10"><?= $nama; ?></h1>
            <p class="text-white w-50"><?= $caption; ?></p>
            <div class="d-flex">
                <div class="d-flex align-items-center gap-2 btn btn-success py-1 px-2 rounded animate__animated animate__rubberBand animate__delay-2s">
                    <?php
                        echo "<i class='ti ti-eye fs-5 text-light'></i>";
                        echo anchor('user/projectutamadetail', 'View', ['class' => 'text-decoration-none text-light']);
                    ?>
                </div>
            </div>
    </div>
</div>


<div class="container pembungkus-list-card animate__animated animate__fadeInUpBig">

    <div class="list-card pt-3 pb-5">

        <?php 
        $semuaProjectReversed = array_reverse($semuaProject);
        
        foreach($semuaProjectReversed as $p) : ?>

            <div class="cards mb-4">
                <a href="<?= 'detail?id='.$p->id; ?> ">
                    <img src="<?php echo base_url("assets/images/$p->image1"); ?>" alt=""
                                class="h-80 rounded mb-3 lebar-full">
                </a>
                <h2 class=""><?= $p->nama; ?></h2>
                <p class=""><?=$p->caption; ?></p>
            </div>

        <?php endforeach; ?>

    </div>

</div>
