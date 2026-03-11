<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class transaction_model extends CI_Model
{
    public function count()
    {
        return $this->db->count_all_results('transaction');
    }

    public function get()
    {
        $this->db->select('transaction.*, product.product_name');
        $this->db->from('transaction');
        $this->db->join('product', 'product.id_product = transaction.id_product');
        return $this->db->get()->result();
    }

    public function get_by_id($id_transaction)
    {
        $this->db->where('id_transaction', $id_transaction);
        return $this->db->get('transaction')->row();
    }

    public function insert($data)
    {
        return $this->db->insert('transaction', $data);
    }

    public function delete($id_transaction)
    {
        $this->db->where('id_transaction', $id_transaction);
        return $this->db->delete('transaction');
    }


}