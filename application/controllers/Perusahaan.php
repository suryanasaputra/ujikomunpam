<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perusahaan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Ganti dengan model Perusahaan
        $this->load->model('perusahaan_model', 'perusahaan');
    }

    public function index()
    {
        $this->load->helper('url');
        $this->load->view('Perusahaan_view'); // Ganti dengan nama view yang sesuai
    }

    public function ajax_list()
    {
        // Mengambil data dari model
        $list = $this->perusahaan->get_datatables();
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $perusahaan) {
            $no++;
            $row = array();
            // Menampilkan data sesuai dengan kolom baru
            $row[] = $perusahaan->nama_perusahaan;
            $row[] = $perusahaan->alamat;
            $row[] = $perusahaan->no_telp;

            // Add html for action buttons
            $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void()" title="Edit" onclick="edit_perusahaan(' . "'" . $perusahaan->id_perusahaan . "'" . ')"><i class="glyphicon glyphicon-pencil"></i> Edit</a>
                  <a class="btn btn-sm btn-danger" href="javascript:void()" title="Delete" onclick="delete_perusahaan(' . "'" . $perusahaan->id_perusahaan . "'" . ')"><i class="glyphicon glyphicon-trash"></i> Delete</a>';

            $data[] = $row;
        }

        // Output to json format
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->perusahaan->count_all(),
            "recordsFiltered" => $this->perusahaan->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function ajax_edit($id)
    {
        // Mengambil data berdasarkan ID
        $data = $this->perusahaan->get_by_id($id);
        echo json_encode($data);
    }

    public function ajax_add()
    {
        // Mengambil data dari form
        $data = array(
            'nama_perusahaan' => $this->input->post('companyName'),
            'alamat' => $this->input->post('address'),
            'no_telp' => $this->input->post('phone'),
        );

        // Menyimpan data baru
        $insert = $this->perusahaan->save($data);
        echo json_encode(array("status" => TRUE));
    }

    public function ajax_update()
    {
        // Mengambil data yang diupdate
        $data = array(
            'nama_perusahaan' => $this->input->post('companyName'),
            'alamat' => $this->input->post('address'),
            'no_telp' => $this->input->post('phone'),
        );
        // Update data perusahaan berdasarkan ID
        $this->perusahaan->update(array('id_perusahaan' => $this->input->post('id')), $data);
        echo json_encode(array("status" => TRUE));
    }

    public function ajax_delete($id)
    {
        // Menghapus data berdasarkan ID
        $this->perusahaan->delete_by_id($id);
        echo json_encode(array("status" => TRUE));
    }
}
