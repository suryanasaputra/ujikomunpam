<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Faktur_model extends CI_Model
{
    var $table = 'faktur';  // Table utama
    var $column = array('a.no_faktur', 'a.tgl_faktur', 'a.due_date', 'a.metode_bayar', 'a.ppn', 'a.dp', 'a.grand_total', 'a.user', 'a.id_customer', 'a.id_perusahaan', 'b.id_detail_faktur', 'b.id_produk', 'b.price', 'b.qty');
    var $order = array('a.no_faktur' => 'desc');  // Sort by no_faktur

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _get_datatables_query()
    {
        // Join query untuk mengambil data faktur dan detail_faktur
        $this->db->select('d.nama_perusahaan,c.nama_customer,a.no_faktur, a.tgl_faktur, a.due_date, a.metode_bayar, a.ppn, a.dp, a.grand_total, a.user, a.id_customer, a.id_perusahaan, b.id_detail_faktur, b.id_produk, b.price, b.qty');
        $this->db->from('faktur as a');
        $this->db->join('detail_faktur as b', 'a.no_faktur = b.no_faktur', 'left');
        $this->db->join('customer as c', 'a.id_customer = c.id_customer', 'left');
        $this->db->join('perusahaan as d', 'a.id_perusahaan = d.id_perusahaan', 'left');
        $this->db->join('produk as e', 'b.id_produk = e.id_produk', 'left');
        $this->db->group_by('b.id_produk', 'b.no_faktur');

        // Filtering
        $i = 0;
        foreach ($this->column as $item) {
            if ($_POST['search']['value']) {
                ($i === 0) ? $this->db->like($item, $_POST['search']['value']) : $this->db->or_like($item, $_POST['search']['value']);
            }
            $i++;
        }

        // Sorting
        if (isset($_POST['order'])) {
            $this->db->order_by($this->column[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }


    public function getProduk()
    {
        return $this->db->get('produk')->result();
    }
    public function getCustomer()
    {
        return $this->db->get('customer')->result();
    }
    public function getPerusahaan()
    {
        return $this->db->get('Perusahaan')->result();
    }
    public function getProdukbyId($id)
    {
        // return $this->db->get_where('produk', array('nama_produk=>'))->result();
        return $this->db->query("SELECT
                                `id_produk`,
                                `nama_produk`,
                                `price`,
                                `jenis`,
                                `stock`
                                FROM `ujikom_faktur`.`produk` AS a
                                WHERE a.`id_produk` = '$id'")->row();
    }

    public function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();  // Return the result of the join query
    }

    public function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();  // Return the count of filtered data
    }

    public function count_all()
    {
        $this->db->from('faktur');
        return $this->db->count_all_results();  // Return the total count of faktur records
    }

    public function get_by_no_faktur($no_faktur)
    {
        $this->db->select('a.no_faktur, a.tgl_faktur, a.due_date, a.metode_bayar, a.ppn, a.dp, a.grand_total, a.user, a.id_customer, a.id_perusahaan, b.id_detail_faktur, b.id_produk, b.price, b.qty');
        $this->db->from('faktur as a');
        $this->db->join('detail_faktur as b', 'a.no_faktur = b.no_faktur', 'left');
        $this->db->where('a.no_faktur', $no_faktur);
        $query = $this->db->get();
        return $query->row();  // Return single record for the given faktur number
    }

    public function save($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();  // Return inserted ID
    }
    public function save_detail($data)
    {
        $this->db->insert('detail_faktur', $data);
    }

    public function update($where, $data)
    {
        $this->db->update($this->table, $data, $where);
        return $this->db->affected_rows();  // Return number of rows affected
    }

    public function delete_by_no_faktur($no_faktur)
    {
        $this->db->where('no_faktur', $no_faktur);
        $this->db->delete($this->table);  // Delete the record by no_faktur
    }
}
