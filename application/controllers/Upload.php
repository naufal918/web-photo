<?php

    class Upload extends CI_Controller{

        public function update_projectUtama() {
            $config['upload_path'] = './assets/images';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 5000;
            $config['max_width'] = 0;
            $config['max_height'] = 0;
            $config['file_name'] = uniqid().'_'.$_FILES['image']['name'];
            $this->load->library('upload', $config);
        
            $data = array();
            if (!empty($_FILES['image']['name'])) {
                if ($this->upload->do_upload('image')) {
                    $data['image'] = $this->upload->data('file_name');
                } else {
                    $error = array('error' => $this->upload->display_errors());
                    $this->load->view('upload_form', $error);
                    return;
                }
            } else {
                $data['image'] = $this->input->post('image_old');
            }


            $data['nama'] = $this->input->post('nama');
            $data['caption'] = $this->input->post('caption');
            $this->User_model->update_utama($data);
            redirect('user');
        }

        public function upload_project(){
            // Konfigurasi upload file
            $config['upload_path'] = './assets/images';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 51200;
            $config['max_width'] = 0;
            $config['max_height'] = 0;
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config);
        
            // Melakukan upload file
            $data = array();
            for ($i=1; $i<=8; $i++) {
                if ($this->upload->do_upload('image'.$i)) {
                    $data['image'.$i] = $this->upload->data('file_name');
                } else {
                    $error = array('error' => $this->upload->display_errors());
                    $this->load->view('upload_form', $error);
                    return;
                }
            }
        
            // Jika berhasil diupload, menyimpan nama file ke dalam database
            $data['nama'] = $this->input->post('nama');
            $data['caption'] = $this->input->post('caption');
            $this->User_model->create_project($data);
            $this->session->set_flashdata('success_msg', 'Project Berhasil ditambahkan!');
            redirect('dashboard');
        }

        public function update_project(){
            
            // Konfigurasi upload file
            $config['upload_path'] = './assets/images';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 51200;
            $config['max_width'] = 0;
            $config['max_height'] = 0;
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config);
            
            // Melakukan upload file
            $data = array();
            for ($i=1; $i<=8; $i++) {
                if (!empty($_FILES['image' . $i]['name'])) {
                    if ($this->upload->do_upload('image' . $i)) {
                        $data['image' . $i] = $this->upload->data('file_name');
                    } else {
                        $error = array('error' => $this->upload->display_errors());
                        $this->load->view('upload_form', $error);
                        return;
                    }
                } else {
                    $data['image' . $i] = $this->input->post('image' . $i . '_old');
                }
            }
            
            // Jika berhasil diupload, menyimpan nama file ke dalam database
            $data['id'] = $this->input->get('id');
            $data['nama'] = $this->input->post('nama');
            $data['caption'] = $this->input->post('caption');
            $this->User_model->update_project($data);
            $this->session->set_flashdata('success_msg', 'Project Berhasil diubah!');
            redirect('dashboard');

        }

        public function update_about() {
            $config['upload_path'] = './assets/images';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 5000;
            $config['max_width'] = 0;
            $config['max_height'] = 0;
            $config['file_name'] = uniqid().'_'.$_FILES['image']['name'];
            $this->load->library('upload', $config);
        
            $data = array();
            if (!empty($_FILES['image']['name'])) {
                if ($this->upload->do_upload('image')) {
                    $data['image'] = $this->upload->data('file_name');
                } else {
                    $error = array('error' => $this->upload->display_errors());
                    $this->load->view('upload_form', $error);
                    return;
                }
            } else {
                $data['image'] = $this->input->post('image_old');
            }


            $data['nama'] = $this->input->post('nama');
            $data['bio'] = $this->input->post('bio');
            $data['email'] = $this->input->post('email');
            $data['linkedin'] = $this->input->post('linkedin');
            $data['wa'] = $this->input->post('wa');
            $data['bio'] = $this->input->post('bio');
            $this->User_model->update_about($data);
            redirect('about');
        }

    }

?>