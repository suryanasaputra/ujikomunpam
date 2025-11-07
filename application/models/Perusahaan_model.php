<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perusahaan_model extends CI_Model
{
    var $table = 'perusahaan';  // Ganti dengan nama tabel yang sesuai
    var $column = array('nama_perusahaan', 'alamat', 'no_telp');  // Kolom yang sesuai dengan query SQL
    var $order = array('id_perusahaan' => 'desc');  // Ganti dengan kolom ID yang sesuai

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _get_datatables_query()
    {
        $this->db->from($this->table);

        $i = 0;

        // Modifikasi pencarian berdasarkan kolom baru
        foreach ($this->column as $item) {
            if ($_POST['search']['value']) {
                ($i === 0) ? $this->db->like($item, $_POST['search']['value']) : $this->db->or_like($item, $_POST['search']['value']);
            }
            $i++;
        }

        // Menangani pengurutan berdasarkan kolom yang dipilih
        if (isset($_POST['order'])) {
            $this->db->order_by($this->column[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    // Menambahkan metode untuk mengambil data berdasarkan ID
    public function get_by_id($id)
    {
        $this->db->from($this->table);
        $this->db->where('id_perusahaan', $id);  // Ganti dengan kolom ID yang sesuai
        $query = $this->db->get();

        return $query->row();
    }

    // Menambahkan metode untuk menyimpan data perusahaan baru
    public function save($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    // Menambahkan metode untuk memperbarui data perusahaan
    public function update($where, $data)
    {
        $this->db->update($this->table, $data, $where);
        return $this->db->affected_rows();
    }

    // Menambahkan metode untuk menghapus data berdasarkan ID
    public function delete_by_id($id)
    {
        $this->db->where('id_perusahaan', $id);  // Ganti dengan kolom ID yang sesuai
        $this->db->delete($this->table);
    }
}
