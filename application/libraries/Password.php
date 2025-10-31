<?php

    class Password{

        public function verify($password, $cekPassword){
            if($password == $cekPassword){
                return true;
            }
            return false;
        }
    }

?>