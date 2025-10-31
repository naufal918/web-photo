<div class="container d-flex flex-column flex-md-row mt-2 gap-2 pb-5 align-items-center">

    <div class="mb-md-3 bg-dark w-100 p-2">
        <div class="column">
            <div class="p-2">
                <img src="<?= base_url('assets/images/'.$image); ?>" alt="..." style="width: 100px" class="w-100">
            </div>
        </div>


        <?php
            echo form_open(base_url('upload/update_about'), ['class' => 'form-web w-100 mt-2', 'enctype' => 'multipart/form-data']);
        ?>
            <div class="mb-3">
                <?php 
                    $data = ['name' => 'image',
                            'type' => 'file',
                            'id' => 'file',
                            'class' => 'form-control bg-transparent text-secondary',
                            'value' => $image
                            ];
                    echo form_input($data);
                    echo form_error('image');
                ?>
                <input type="hidden" name="image_old" value="<?= $image; ?>">
            </div>
    </div>

    <div class="w-100 p-2">
        <div class="form-group mb-4 mt-5">
            <label for="nama" class="nama text-light fw-bold mb-1">Nama Lengkap</label>
            <div class="">
                <?php
                    $data = ['name' => 'nama',
                            'id' => 'nama',
                            'class' => 'form-control bg-dark text-light',
                            'value' => $nama,
                            'placeholder' => 'Masukan Namamu'];
                    echo form_input($data);
                    echo form_error('nama');
                ?>
            </div>
        </div>

        <div class="form-group mb-4">
            <label for="bio" class="bio text-light fw-bold mb-1">Biografi Singkat</label>
            <div class="">
                <?php
                    $data = ['name' => 'bio',
                            'id' => 'bio',
                            'class' => 'form-control bg-dark text-light',
                            'value' => $bio,
                            'placeholder' => 'Tuliskan biografimu secara singkat'];
                    echo form_input($data);
                    echo form_error('bio');
                ?>
            </div>
        </div>

        <div class="form-group mb-4">
            <label for="email" class="email text-light fw-bold mb-1">Email</label>
            <div class="">
                <?php
                    $data = ['name' => 'email',
                            'id' => 'email',
                            'class' => 'form-control bg-dark text-light',
                            'value' => $email,
                            'placeholder' => 'Tuliskan biografimu secara singkat'];
                    echo form_input($data);
                    echo form_error('email');
                ?>
            </div>
        </div>

        <div class="form-group mb-4">
            <label for="linkedin" class="linkedin text-light fw-bold mb-1">Linkedin</label>
            <div class="">
                <?php
                    $data = ['name' => 'linkedin',
                            'id' => 'linkedin',
                            'class' => 'form-control bg-dark text-light',
                            'value' => $linkedin,
                            'placeholder' => 'Salin link linkedin kamu disini'];
                    echo form_input($data);
                    echo form_error('linkedin');
                ?>
            </div>
        </div>

        <div class="form-group mb-4">
            <label for="wa" class="wa text-light fw-bold mb-1">Whatsapp</label>
            <div class="">
                <?php
                    $data = ['name' => 'wa',
                            'id' => 'wa',
                            'class' => 'form-control bg-dark text-light',
                            'value' => $wa,
                            'placeholder' => 'Tuliskan nomor Handhpone/Whatsapp kamu'];
                    echo form_input($data);
                    echo form_error('wa');
                ?>
            </div>
        </div>

        <?php
            echo form_submit(['name' => 'submit', 'class' => 'btn btn-success w-100 mt-5 mb-5'], 'Update');
            echo form_close();
        ?>
    </div>

</div>