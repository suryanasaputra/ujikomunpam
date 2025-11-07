<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Faktur extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load the model Faktur
        $this->load->model('faktur_model', 'faktur');
    }

    public function index()
    {
        $this->load->helper('url');
        $data['customer'] = $this->faktur->getCustomer();
        $data['perusahaan'] = $this->faktur->getPerusahaan();
        $data['produk'] = $this->faktur->getProduk();
        $this->load->view('Faktur_view', $data);
    }

    public function ajax_list()
    {
        // Mengambil data dari model
        $list = $this->faktur->get_datatables();
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $faktur) {
            $no++;
            $row = array();
            // Menampilkan data sesuai dengan kolom baru dari faktur
            $row[] = $faktur->no_faktur;
            $row[] = $faktur->tgl_faktur;
            $row[] = $faktur->due_date;
            $row[] = $faktur->metode_bayar;
            $row[] = $faktur->ppn;
            $row[] = $faktur->dp;
            $row[] = $faktur->grand_total;
            $row[] = $faktur->nama_customer;
            $row[] = $faktur->nama_perusahaan;

            // Add html for action buttons
            $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void()" title="Edit" onclick="edit_faktur(' . "'" . $faktur->no_faktur . "'" . ')"><i class="glyphicon glyphicon-pencil"></i> Edit</a>
                  <a class="btn btn-sm btn-danger" href="javascript:void()" title="Delete" onclick="delete_faktur(' . "'" . $faktur->no_faktur . "'" . ')"><i class="glyphicon glyphicon-trash"></i> Delete</a> <button type="button" id="btnPrint" onclick="print_customer(' . "'" . $faktur->no_faktur . "'" . ')" class="btn btn-warning">Print</button>';

            $data[] = $row;
        }

        // Output to json format
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->faktur->count_all(),
            "recordsFiltered" => $this->faktur->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function ajax_edit($id)
    {
        // Mengambil data berdasarkan no_faktur
        $data = $this->faktur->get_by_no_faktur($id);
        echo json_encode($data);
    }

    public function ajax_add()
    {
        // Mengambil data dari form
        $data = array(
            'no_faktur' => $this->input->post('no_faktur'),
            'tgl_faktur' => $this->input->post('tgl_faktur'),
            'due_date' => $this->input->post('due_date'),
            'metode_bayar' => $this->input->post('metode_bayar'),
            'ppn' => $this->input->post('ppn'),
            'dp' => $this->input->post('dp'),
            'grand_total' => $this->input->post('grand_total'),
            'user' => $this->input->post('user'),
            'id_customer' => $this->input->post('id_customer'),
            'id_perusahaan' => $this->input->post('id_perusahaan'),
        );

        // Menyimpan data faktur baru
        $insert = $this->faktur->save($data);
        $products = $this->input->post('product_id'); // Get product IDs
        $quantities = $this->input->post('product_qty'); // Get quantities
        $prices = $this->input->post('product_price'); // Get prices
        // var_dump($products);
        // die;
        for ($i = 0; $i < count($products); $i++) {
            // Prepare detail data for each product
            $detailData = array(
                'no_faktur' => $this->input->post('no_faktur'), // Linking to the faktur we just created
                'id_produk' => $products[$i],
                'qty' => $quantities[$i],
                'price' => $prices[$i]
            );
            // Save the product details in the detail_faktur table
            $this->faktur->save_detail($detailData);
        }


        echo json_encode(array("status" => TRUE));
    }


    public function ajax_update()
    {
        // Mengambil data yang diupdate
        $data = array(
            'no_faktur' => $this->input->post('no_faktur'),
            'tgl_faktur' => $this->input->post('tgl_faktur'),
            'due_date' => $this->input->post('due_date'),
            'metode_bayar' => $this->input->post('metode_bayar'),
            'ppn' => $this->input->post('ppn'),
            'dp' => $this->input->post('dp'),
            'grand_total' => $this->input->post('grand_total'),
            'user' => $this->input->post('user'),
            'id_customer' => $this->input->post('id_customer'),
            'id_perusahaan' => $this->input->post('id_perusahaan'),
        );
        // Update data faktur berdasarkan no_faktur
        $this->faktur->update(array('no_faktur' => $this->input->post('no_faktur')), $data);
        echo json_encode(array("status" => TRUE));
    }

    public function ajax_delete($id)
    {
        // Menghapus data berdasarkan no_faktur
        $this->faktur->delete_by_no_faktur($id);
        echo json_encode(array("status" => TRUE));
    }


    public function getProduk()
    {

        $id = $this->input->post('id');
        $data = $this->faktur->getProdukbyId($id);
        echo json_encode($data);
    }


    public function view($no_faktur)
    {
        // --- Ambil data faktur utama ---
        $this->db->select('a.*, c.nama_customer, c.alamat');
        $this->db->from('faktur a');
        $this->db->join('customer c', 'a.id_customer = c.id_customer', 'left');
        $this->db->where('a.no_faktur', $no_faktur);
        $faktur = $this->db->get()->row();

        if (!$faktur) {
            show_404("Faktur dengan nomor $no_faktur tidak ditemukan");
        }

        // --- Ambil data detail faktur ---
        $this->db->select('b.*, p.nama_produk');
        $this->db->from('detail_faktur b');
        $this->db->join('produk p', 'b.id_produk = p.id_produk', 'left');
        $this->db->where('b.no_faktur', $no_faktur);
        $detail = $this->db->get()->result();

        // --- Kirim ke view ---
        // $data = [
        //     'faktur'   => $faktur,
        //     'detail'   => $detail,
        //     'customer' => $faktur // biar mudah diakses di view
        // ];
        $data['faktur'] = $faktur;
        $data['detail'] = $detail;
        $data['customer'] = $faktur;

        $this->load->view('faktur_view', $data);
    }
}
