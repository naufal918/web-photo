<?php

    class Testing extends CI_Controller{

        public function __construct()
        {
            parent::__construct();

            $this->load->model('User_model');
        }

        public function index(){
            $data1 = $this->User_model->semua()->row();

            print_r($data1);

            $this->load->view('pages/testing');

        }

    }

?>