<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Customer extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Ganti dengan model Customer
        $this->load->model('customer_model', 'customer');
    }

    public function index()
    {
        $this->load->helper('url');
        $data['company'] = $this->customer->companyGet();
        $this->load->view('Customer_view', $data);
    }

    public function ajax_list()
    {
        // Mengambil data dari model
        $list = $this->customer->get_datatables();
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $customer) {
            $no++;
            $row = array();
            // Menampilkan data sesuai dengan kolom baru
            $row[] = $customer->nama_customer;
            $row[] = $customer->perusahaan_cust;
            $row[] = $customer->alamat;

            // Add html for action buttons
            $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void()" title="Edit" onclick="edit_customer(' . "'" . $customer->id_customer . "'" . ')"><i class="glyphicon glyphicon-pencil"></i> Edit</a>
                  <a class="btn btn-sm btn-danger" href="javascript:void()" title="Delete" onclick="delete_customer(' . "'" . $customer->id_customer . "'" . ')"><i class="glyphicon glyphicon-trash"></i> Delete</a>                     <button type="button" id="btnPrint" onclick="print_customer(' . "'" . $customer->id_customer . "'" . ')" class="btn btn-warning">Print</button>';

            $data[] = $row;
        }

        // Output to json format
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->customer->count_all(),
            "recordsFiltered" => $this->customer->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function ajax_edit($id)
    {
        // Mengambil data berdasarkan ID
        $data = $this->customer->get_by_id($id);
        echo json_encode($data);
    }

    public function ajax_add()
    {
        // Mengambil data dari form
        $data = array(
            'nama_customer' => $this->input->post('customerName'),
            'perusahaan_cust' => $this->input->post('company'),
            'alamat' => $this->input->post('address'),
        );

        // Menyimpan data baru
        $insert = $this->customer->save($data);
        echo json_encode(array("status" => TRUE));
    }

    public function ajax_update()
    {
        // Mengambil data yang diupdate
        $data = array(
            'nama_customer' => $this->input->post('customerName'),
            'perusahaan_cust' => $this->input->post('company'),
            'alamat' => $this->input->post('address'),
        );
        // Update data customer berdasarkan ID
        $this->customer->update(array('id_customer' => $this->input->post('id')), $data);
        echo json_encode(array("status" => TRUE));
    }

    public function ajax_delete($id)
    {
        // Menghapus data berdasarkan ID
        $this->customer->delete_by_id($id);
        echo json_encode(array("status" => TRUE));
    }
}
