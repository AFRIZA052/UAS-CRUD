<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lomba extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Lomba_model');
    }

    public function index() {
        $data['lomba'] = $this->Lomba_model->get_all();
        $this->load->view('lomba_view', $data);
    }

    public function tambah() {
        $this->load->view('tambah_view');
    }

    public function simpan() {
        $data = [
            'nama_lomba' => $this->input->post('nama_lomba'),
            'penyelenggara' => $this->input->post('penyelenggara'),
            'kategori' => $this->input->post('kategori'),
            'deadline' => $this->input->post('deadline')
        ];
        $this->Lomba_model->insert($data);
        redirect('lomba');
    }

    public function hapus($id) {
        $this->Lomba_model->delete($id);
        redirect('lomba');
    }
}