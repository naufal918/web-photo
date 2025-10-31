<div class="container d-flex flex-column flex-md-row mt-2 gap-2 pb-5 align-items-center">

    <div class="mb-3 bg-dark">
        <div class="column">
            <div class="p-2">
                <img src="<?= base_url('assets/images/img-utama.svg'); ?>" alt="..." style="width: 100px" class="w-100">
            </div>
        </div>
    </div>

    <div class="w-100">

        <div class="rounded" 
            style="background-image: url('assets/images/<?= $imageUtama; ?>');
                    background-position: center;
                    background-repeat: no-repeat;
                    background-size: cover;
                    height: 200px;">
        </div>

        <?php
            echo form_open(base_url('upload/update_projectUtama'), ['class' => 'form-web w-100 mt-2', 'enctype' => 'multipart/form-data']);
        ?>

        <div class="mb-3">

            <?php 
                $data = ['name' => 'image',
                        'type' => 'file',
                        'id' => 'file',
                        'class' => 'form-control bg-transparent text-secondary',
                        'value' => $imageUtama];
                echo form_input($data);
                echo form_error('image');
            ?>
            <input type="hidden" name="image_old" value="<?= $imageUtama; ?>">
        </div>

        <div class="form-group mb-2 mt-5">
            <label for="nama" class="nama text-light fw-bold mb-3">Nama Project</label>
            <div class="">
                <?php
                    $data = ['name' => 'nama',
                            'id' => 'nama',
                            'class' => 'form-control bg-dark text-light',
                            'value' => $nama,
                            'placeholder' => 'Masukan Nama Projectmu',
                            'required' => 'required'];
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
                            'value' => $caption,
                            'placeholder' => 'Berikan Caption',
                            'required' => 'required'];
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