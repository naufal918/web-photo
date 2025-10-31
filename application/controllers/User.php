<?php

    class User extends CI_Controller{

        public function __construct()
        {
            parent::__construct();
            $this->load->library('Password');
        }

        public function index(){
            $data['title'] = 'home';
            $data['login'] = $this->session->userdata('logged_in');
            $isiProject = $this->User_model->main_project();
            $data['imageUtama'] = $isiProject->image;
            $data['nama'] = $isiProject->nama;
            $data['caption'] = $isiProject->caption;

            $data['semuaProject'] = $this->User_model->show_project();
            
            $this->load->view('template/header', $data);
            $this->load->view('pages/home');
            $this->load->view('template/navMobile');
            $this->load->view('template/footer');
        }

        
        public function login(){
            $data['title'] = 'login';
            $data['login'] = $this->session->userdata('logged_in');

            $this->load->view('template/header', $data);
            $this->load->view('pages/login');
            $this->load->view('template/navMobile');
            $this->load->view('template/footer');
        }


        public function prosesLogin(){
            // validasi form
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

            if($this->form_validation->run() == false ){
                $this->login();
            } else {
                // deklaration
                $email = $this->input->post('email');
                $password = $this->input->post('password');

                $user = $this->User_model->login($email);

                $cekPassword = $user->password ?? false;

                if($this->password->verify($password, $cekPassword)){

                    $dataLogin = ['logged_in'       => TRUE,
                                    'user_id'       => $user->id,
                                    'nama'          => $user->email];

                    $this->session->set_userdata($dataLogin);

                    // forward
                    redirect('dashboard');
                } else {
                    redirect('login');
                }
            }
            
        }

        public function logout(){
            $dataLogin = ['logged_in', 'user_id', 'nama'];
            $this->session->unset_userdata($dataLogin);
            redirect('login');
        }


        public function tambahProject(){
            if($this->session->userdata('logged_in') == false ){
                redirect('login');
            }

            $data['title'] = 'Tambah Project';
            $data['login'] = $this->session->userdata('logged_in');

            $this->load->view('template/header', $data);
            $this->load->view('pages/tambahProject');
            $this->load->view('template/navMobile');
            $this->load->view('template/footer');
        }

        public function editProject(){
            if($this->session->userdata('logged_in') == false ){
                redirect('login');
            }

            $id = $_GET['id'];
            $data['projectPilihan'] = $this->User_model->show_specific($id);

            $data['title'] = 'Edit Project';
            $data['login'] = $this->session->userdata('logged_in');
            $this->load->view('template/header', $data);
            $this->load->view('pages/editProject');
            $this->load->view('template/navMobile');
            $this->load->view('template/footer');
        }

        public function hapusProject(){
            $id = $_GET['id'];
            $this->User_model->delete_project($id);

            $this->session->set_flashdata('success_msg', 'Data berhasil dihapus!');
            redirect('dashboard');
        }

        public function projectUtama(){
            if($this->session->userdata('logged_in') == false ){
                redirect('login');
            }

            $data['title'] = 'Project Utama';
            $data['login'] = $this->session->userdata('logged_in');

            $isiProject = $this->User_model->main_project();
            $isi['imageUtama'] = $isiProject->image;
            $isi['nama'] = $isiProject->nama;
            $isi['caption'] = $isiProject->caption;

            $this->load->view('template/header', $data);
            $this->load->view('pages/tambahUtama', $isi);
            $this->load->view('template/navMobile');
            $this->load->view('template/footer');

        }

        public function projectUtamaDetail(){
            $data['title'] = 'Project Detail';
            $data['login'] = $this->session->userdata('logged_in');

            $isiProject = $this->User_model->main_project();
            $data['imageUtama'] = $isiProject->image;
            $data['nama'] = $isiProject->nama;
            $data['caption'] = $isiProject->caption;

            $this->load->view('template/header', $data);
            $this->load->view('pages/projectUtamaDetail');
            $this->load->view('template/navMobile');
            $this->load->view('template/footer');
        }

        public function projectDetail(){
            $data['title'] = 'Project Detail';
            $data['login'] = $this->session->userdata('logged_in');

            $id = $_GET['id'];
            $data['projectPilihan'] = $this->User_model->show_specific($id);

            $this->load->view('template/header', $data);
            $this->load->view('pages/projectDetail');
            $this->load->view('template/navMobile');
            $this->load->view('template/footer');
        }


        public function editAbout(){
            $data['title'] = 'Selamat Datang, Mr.Gopall';
            $data['login'] = $this->session->userdata('logged_in');
            $isiProject = $this->User_model->show_about();

            $isi['image'] = $isiProject->image;
            $isi['nama'] = $isiProject->nama;
            $isi['bio'] = $isiProject->bio;
            $isi['email'] = $isiProject->email;
            $isi['linkedin'] = $isiProject->linkedin;
            $isi['wa'] = $isiProject->wa;

            $this->load->view('template/header', $data);
            $this->load->view('pages/editabout', $isi);
            $this->load->view('template/navMobile');
            $this->load->view('template/footer');
        }

        public function aboutPage(){
            $data['title'] = 'About';
            $data['login'] = $this->session->userdata('logged_in');

            $isiProject = $this->User_model->show_about();
            $isi['gambar'] = $isiProject->image;
            $isi['nama'] = $isiProject->nama;
            $isi['bio'] = $isiProject->bio;
            $isi['email'] = $isiProject->email;
            $isi['linkedin'] = $isiProject->linkedin;
            $isi['wa'] = $isiProject->wa;

            $this->load->view('template/header', $data);
            $this->load->view('pages/about', $isi);
            $this->load->view('template/navMobile');
            $this->load->view('template/footer');
        }

        public function kontak(){
            $data['title'] = 'Kontak';
            $data['login'] = $this->session->userdata('logged_in');

            $isiProject = $this->User_model->show_about();
            $isi['email'] = $isiProject->email;
            $isi['linkedin'] = $isiProject->linkedin;
            $isi['wa'] = $isiProject->wa;

            $this->load->view('template/header', $data);
            $this->load->view('pages/kontak', $isi);
            $this->load->view('template/navMobile');
            $this->load->view('template/footer');
        }

        
        

    }