<nav class="bg-dark nav-bottom w-full fixed-bottom p-2 tutup justify-content-center">
    <div class="d-flex justify-content-around gap-2 align-items-center">
        <?php 
            echo "<div class='navigasi '>";
            echo "<i class='ti ti-user fs-3 text-light'></i>";
            echo anchor('about', 'About', ['class' => '', 
                                            'onmouseover' => 'this.style.color=\'#cedc00\';',
                                            'onmouseout' => 'this.style.color=\'white\';']);
            echo "</div>";

            echo "<div class='navigasi '>";
            echo "<i class='ti ti-home fs-3 text-light'></i>";
            echo anchor('user', 'Home', ['class' => '',
                                            'onmouseover' => 'this.style.color=\'#cedc00\';',
                                            'onmouseout' => 'this.style.color=\'white\';']);
            echo "</div>";

            echo "<div class='navigasi '>";
            echo "<i class='ti ti-outbound fs-3 text-light'></i>";
            echo anchor('user/kontak', 'Contact', ['class' => '',
                                                    'onmouseover' => 'this.style.color=\'#cedc00\';',
                                                    'onmouseout' => 'this.style.color=\'white\';']);
            echo "</div>";

        ?>
    </div>
</nav>