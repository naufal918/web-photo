<div class="container d-flex flex-column flex-md-row mt-2 gap-2 pb-5">

    <div class="card mb-3 bg-dark">
        <div class="column">
            <div class="p-2">
                <img src="<?= base_url('assets/images/img-tambah.svg'); ?>" alt="..." style="width: 100px" class="w-100">
            </div>
            <div class="">
                <div class="card-body">
                    <h5 class="card-title text-secondary text-md-center">Api ini terlalu membara untuk di pendam, begitupun projectmu. Ayo pamerkan!</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="w-100 p-2">

        <?php foreach($projectPilihan as $p) : ?>

            <?php
                echo form_open(base_url('upload/update_project?id='.$p->id), ['class' => 'form-web w-100', 'enctype' => 'multipart/form-data']);
            ?>

            <div class="rounded  mb-1" 
                style="background-image: url('assets/images/<?= $p->image1 ?>');
                        background-position: center;
                        background-repeat: no-repeat;
                        background-size: cover;
                        height: 200px;">
            </div>
            <div class="input-group mb-3">
                <input type="file" class="form-control bg-transparent text-secondary" 
                    id="file" 
                    name="image1">
                    <input type="hidden" name="image1_old" value="<?= $p->image1; ?>">
            </div>

            <div class="rounded mb-1" 
                style="background-image: url('assets/images/<?= $p->image2 ?>');
                        background-position: center;
                        background-repeat: no-repeat;
                        background-size: cover;
                        height: 200px;">
            </div>
            <div class="input-group mb-3">
                <input type="file" class="form-control bg-transparent text-secondary" 
                    id="file" 
                    name="image2">
                    <input type="hidden" name="image2_old" value="<?= $p->image2; ?>">
            </div>

            <div class="rounded mb-1" 
                style="background-image: url('assets/images/<?= $p->image3 ?>');
                        background-position: center;
                        background-repeat: no-repeat;
                        background-size: cover;
                        height: 200px;">
            </div>
            <div class="input-group mb-3">
                <input type="file" class="form-control bg-transparent text-secondary" 
                    id="file" 
                    name="image3">
                    <input type="hidden" name="image3_old" value="<?= $p->image3; ?>">
            </div>

            <div class="rounded mb-1" 
                style="background-image: url('assets/images/<?= $p->image4 ?>');
                        background-position: center;
                        background-repeat: no-repeat;
                        background-size: cover;
                        height: 200px;">
            </div>
            <div class="input-group mb-3">
                <input type="file" class="form-control bg-transparent text-secondary" 
                    id="file" 
                    name="image4">
                    <input type="hidden" name="image4_old" value="<?= $p->image4; ?>">
            </div>

            <div class="rounded mb-1" 
                style="background-image: url('assets/images/<?= $p->image5 ?>');
                        background-position: center;
                        background-repeat: no-repeat;
                        background-size: cover;
                        height: 200px;">
            </div>
            <div class="input-group mb-3">
                <input type="file" class="form-control bg-transparent text-secondary" 
                    id="file" 
                    name="image5">
                    <input type="hidden" name="image5_old" value="<?= $p->image5; ?>">
            </div>

            <div class="rounded mb-1" 
                style="background-image: url('assets/images/<?= $p->image6 ?>');
                        background-position: center;
                        background-repeat: no-repeat;
                        background-size: cover;
                        height: 200px;">
            </div>
            <div class="input-group mb-3">
                <input type="file" class="form-control bg-transparent text-secondary" 
                    id="file" 
                    name="image6">
                    <input type="hidden" name="image6_old" value="<?= $p->image6; ?>">
            </div>

            <div class="rounded mb-1" 
                style="background-image: url('assets/images/<?= $p->image7 ?>');
                        background-position: center;
                        background-repeat: no-repeat;
                        background-size: cover;
                        height: 200px;">
            </div>
            <div class="input-group mb-3">
                <input type="file" class="form-control bg-transparent text-secondary" 
                    id="file" 
                    name="image7" >
                    <input type="hidden" name="image7_old" value="<?= $p->image7; ?>">
            </div>

            <div class="rounded mb-1" 
                style="background-image: url('assets/images/<?= $p->image8 ?>');
                        background-position: center;
                        background-repeat: no-repeat;
                        background-size: cover;
                        height: 200px;">
            </div>
            <div class="input-group mb-3">
                <input type="file" class="form-control bg-transparent text-secondary" 
                    id="file" 
                    name="image8" >
                    <input type="hidden" name="image8_old" value="<?= $p->image8; ?>">
            </div>

            

            <div class="form-group mb-2 mt-5">
                <label for="nama" class="nama text-light fw-bold mb-3">Nama Project</label>
                <div class="">
                    <?php

                        $data = ['name' => 'nama',
                                'id' => 'nama',
                                'class' => 'form-control bg-dark text-light',
                                'value' => $p->nama,
                                'placeholder' => 'Masukan Nama Projectmu'];
                        echo form_input($data);
                        echo form_error('nama');

                    ?>
                </div>
            </div>

            <div class="form-group mb-2">
                <label for="caption" class="caption text-light fw-bold mb-3">Caption</label>
                <div class="">
                    <?php

                        $data = ['name' => 'caption',
                                'id' => 'caption',
                                'class' => 'form-control bg-dark text-light',
                                'value' => $p->caption,
                                'placeholder' => 'Berikan Caption'];
                        echo form_input($data);
                        echo form_error('caption');

                    ?>
                </div>
            </div>

            <?php
                echo form_submit(['name' => 'submit', 'class' => 'btn btn-success w-100 mt-5 mb-5'], 'Publikasi');
                echo form_close();
            ?>

        <?php endforeach; ?>
    </div>

    <div>

    </div>
</div>


