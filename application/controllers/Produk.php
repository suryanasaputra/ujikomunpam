<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Ganti dengan model Produk
        $this->load->model('produk_model', 'produk');
    }

    public function index()
    {
        $this->load->helper('url');
        $this->load->view('Produk_view'); // Ganti dengan nama view yang sesuai
    }

    public function ajax_list()
    {
        // Mengambil data dari model
        $list = $this->produk->get_datatables();
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $produk) {
            $no++;
            $row = array();
            // Menampilkan data sesuai dengan kolom baru
            $row[] = $produk->nama_produk;
            $row[] = $produk->price;
            $row[] = $produk->jenis;
            $row[] = $produk->stock;

            // Add html for action buttons
            $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void()" title="Edit" onclick="edit_produk(' . "'" . $produk->id_produk . "'" . ')"><i class="glyphicon glyphicon-pencil"></i> Edit</a>
                  <a class="btn btn-sm btn-danger" href="javascript:void()" title="Delete" onclick="delete_produk(' . "'" . $produk->id_produk . "'" . ')"><i class="glyphicon glyphicon-trash"></i> Delete</a>';

            $data[] = $row;
        }

        // Output to json format
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->produk->count_all(),
            "recordsFiltered" => $this->produk->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function ajax_edit($id)
    {
        // Mengambil data berdasarkan ID
        $data = $this->produk->get_by_id($id);
        echo json_encode($data);
    }

    public function ajax_add()
    {
        // Mengambil data dari form
        $data = array(
            'nama_produk' => $this->input->post('productName'),
            'price' => $this->input->post('price'),
            'jenis' => $this->input->post('type'),
            'stock' => $this->input->post('stock'),
        );

        // Menyimpan data baru
        $insert = $this->produk->save($data);
        echo json_encode(array("status" => TRUE));
    }

    public function ajax_update()
    {
        // Mengambil data yang diupdate
        $data = array(
            'nama_produk' => $this->input->post('productName'),
            'price' => $this->input->post('price'),
            'jenis' => $this->input->post('type'),
            'stock' => $this->input->post('stock'),
        );
        // Update data produk berdasarkan ID
        $this->produk->update(array('id_produk' => $this->input->post('id')), $data);
        echo json_encode(array("status" => TRUE));
    }

    public function ajax_delete($id)
    {
        // Menghapus data berdasarkan ID
        $this->produk->delete_by_id($id);
        echo json_encode(array("status" => TRUE));
    }
}
