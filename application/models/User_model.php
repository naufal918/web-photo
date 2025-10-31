<?php

    class User_model extends CI_Model{

        // ----- model akun user -------- ///
        public function semua(){
            $query = $this->db->select('*')
                                ->get('user');
            
            return $query;
        }

        public function login($email){
            $query = $this->db->select('*')
                                ->where('email', $email)
                                ->get('user');

            $row = $query->row();
            return $row;
        }


        // ----- model project Utama -------- ///

        public function update_utama($data){
            $this->db->update('main_project', $data);
        }

        public function main_project(){
            $query = $this->db->select('*')
                                ->get('main_project');

            $row = $query->row();
            return $row;
        }

        public function update_project($data){
            $this->db->where('id', $data['id']);
            $this->db->update('project', $data);
        }

        // ----- model project semua -------- ///
        public function create_project($data){
            $this->db->insert('project', $data);
        }

        public function show_project(){
            $query = $this->db->select('*')
                                ->get('project');
                                
            return $query->result();
        }

        public function show_specific($id){
            $query = $this->db->select('*')
                                ->where('id', $id)
                                ->get('project');

            return $query->result();
        }

        public function delete_project($id){
            $this->db->where('id', $id);
            $this->db->delete('project');
        }

        // ------ model about ---------- ///
        public function update_about($data){
            $this->db->update('about', $data);
        }

        public function show_about(){
            $query = $this->db->select('*')
                                ->get('about');
                                
            $row = $query->row();
            return $row;
        }
    
    }

?>