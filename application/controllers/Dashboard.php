<?php

    class Dashboard extends CI_Controller{

        public function __construct()
        {
            parent::__construct();
            // jalankan terus model
            $this->load->model('User_model');
        }

        public function index(){
             // proteksi halaman dashboard
            // jika logged_in == false (belum login)
            if($this->session->userdata('logged_in') == false ){
                // maka arahkan ke halaman login
                redirect('login');
            }

            // session ketika berhasil mensubmit(dari from)
            $data['success_msg'] = $this->session->flashdata('success_msg');
            
            $isiProject = $this->User_model->main_project();
            $data['semuaProject'] = $this->User_model->show_project();
            $data['image'] = $isiProject->image;
            $data['title'] = 'dashboard';
            $data['login'] = $this->session->userdata('logged_in');

            $this->load->view('template/header', $data);
            $this->load->view('pages/dashboard', $data);
            $this->load->view('template/footer');
        }
    }

?>