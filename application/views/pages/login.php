<div class="sec-login container d-flex align-items-center lebar-full">

    <div class="">
        <img src="<?php echo base_url('assets/images/image-login.svg'); ?>" alt="gambar tidak muncul" class="w-100">
    </div>

    <div class="d-flex justify-content-center">
        <?php
        echo form_open(base_url('user/prosesLogin'), ['class' => 'form-web w-75']);
        ?>

        <div class="form-group mb-2">
            <label for="email" class="Email">Email</label>
            <div class="">
                <?php

                    $data = ['name' => 'email',
                            'id' => 'email',
                            'class' => 'form-control bg-dark text-light',
                            'value' => set_value('email'),
                            'placeholder' => 'Masukan Email'];
                    echo form_input($data);
                    echo form_error('email');

                ?>
            </div>
        </div>

        <div class="form-group mb-2">
            <label for="password" class="Password">Password</label>
            <div class="">
                <?php

                    $data = ['name' => 'password',
                            'id' => 'password',
                            'class' => 'form-control bg-dark text-light',
                            'placeholder' => 'Masukan Password'];
                    echo form_password($data);
                    echo form_error('password');
                ?>
            </div>
        </div>

        <?php
            echo form_submit(['name' => 'submit', 'class' => 'btn btn-success w-100 mt-5'], 'Login');
            echo form_close();
        ?>

    </div>

</div>