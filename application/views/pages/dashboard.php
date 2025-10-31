<!-- Tampilkan alert jika berhasil dikirimkan -->
<?php if($this->session->flashdata('success_msg')): ?>
	<div class="container alert alert-success">
		<?php echo $this->session->flashdata('success_msg'); ?>
	</div>
<?php endif; ?>

<div class="container d-flex flex-column flex-md-row gap-5 dashboard">

    <div class="section w-full w-md-50 d-flex flex-column align-items-center">
        <img src="<?= base_url('assets/images/img-dashboard.png'); ?>" alt="" class="w-100">
        <div class="d-flex flex-column align-items-center gap-2 mt-4 w-100 p-4">
            <?= anchor("utama", 'Pamerin Project Utama', ['class' => 'fs-5 btn btn-success w-100 py-3 animate__animated animate__bounceInUp']); ?>
            <?= anchor('add', 'Tambah Project', ['class' => 'fs-5 btn btn-success w-100 py-3 animate__animated animate__bounceInUp animate__delay-1s']); ?>
            <?= anchor('edit/about', 'Tentang Kamu', ['class' => 'fs-5 btn btn-success w-100 py-3 animate__animated animate__bounceInUp animate__delay-2s']); ?>
        </div>

    </div>

    <div class="section w-100 w-md-75">
        <div>
            <h4 class="text-light mb-3">Semua Project Saat ini</h4>
        </div>
        <div class="">

            <?php if(empty($semuaProject)): ?>
                <div class="mb-3 bg-dark">
                    <div class="column">
                        <div class="p-2">
                            <img src="<?= base_url('assets/images/img-empty.svg'); ?>" alt="..." style="width: 100px" class="w-100">
                        </div>
                        <div class="">
                            <div class="card-body">
                                <h3 class="card-title text-md-center text-light">Belum ada project yang kamu pamerkan</h3>
                                <h5 class="mt-2 text-secondary text-md-center">Kamu tidak punya ide ? sepertinya Refreshing adalah ide terbaik saat ini.</h5>
                            </div>
                        </div>
                    </div>
                </div>
                
            <?php else: ?>

                <?php 
                $semuaProjectReversed = array_reverse($semuaProject);
                
                foreach($semuaProjectReversed as $p) : ?>

                    <div class="card mb-3 bg-dark animate__animated animate__fadeInRightBig">
                        <div class="row g-0">
                            <div class="col-md-4 rounded"
                                style="width: 200px; background: url(<?= base_url('assets/images/'.$p->image1); ?>); 
                                background-position: center; background-repeat: no-repeat; background-size: cover;">
                                
                            </div>
                                <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title text-light"><?= $p->nama; ?></h5>
                                    <p class="card-text text-secondary"><?=$p->caption; ?></p>
                                    <div class="d-flex gap-2">
                                        <?= anchor('edit?id='.$p->id, 'Ubah', ['class' => 'btn btn-secondary btn-sm']); ?>
                                        <?= anchor('delete?id='.$p->id, 'Hapus', ['class' => 'btn btn-danger btn-sm']); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            <?php endif; ?>



            <hr>

        </div>

    </div>

</div>

