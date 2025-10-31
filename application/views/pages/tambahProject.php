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

    <div class="w-100">
        <?php
            echo form_open(base_url('upload/upload_project'), ['class' => 'form-web w-100', 'enctype' => 'multipart/form-data']);
        ?>

        <div class="input-group mb-3">
            <input type="file" class="form-control bg-transparent text-secondary" 
                id="file" 
                name="image1" required>
        </div>

        <div class="input-group mb-3">
            <input type="file" class="form-control bg-transparent text-secondary" 
                id="file" 
                name="image2" required>
        </div>

        <div class="input-group mb-3">
            <input type="file" class="form-control bg-transparent text-secondary" 
                id="file" 
                name="image3" required>
        </div>

        <div class="input-group mb-3">
            <input type="file" class="form-control bg-transparent text-secondary" 
                id="file" 
                name="image4" required>
        </div>

        <div class="input-group mb-3">
            <input type="file" class="form-control bg-transparent text-secondary" 
                id="file" 
                name="image5" required>
        </div>

        <div class="input-group mb-3">
            <input type="file" class="form-control bg-transparent text-secondary" 
                id="file" 
                name="image6" required>
        </div>

        <div class="input-group mb-3">
            <input type="file" class="form-control bg-transparent text-secondary" 
                id="file" 
                name="image7" required>
        </div>

        <div class="input-group mb-3">
            <input type="file" class="form-control bg-transparent text-secondary" 
                id="file" 
                name="image8" required>
        </div>

        

        <div class="form-group mb-2 mt-5">
            <label for="nama" class="nama text-light fw-bold mb-3">Nama Project</label>
            <div class="">
                <?php

                    $data = ['name' => 'nama',
                            'id' => 'nama',
                            'class' => 'form-control bg-dark text-light',
                            // 'value' => $nama,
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
                            // 'value' => $caption,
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
    </div>
</div>
