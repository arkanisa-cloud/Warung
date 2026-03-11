<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class stock_model extends CI_Model
{

    public function count()
    {
        return $this->db->count_all_results('stock');
    }

    public function get()
    {
        $this->db->select('in_stock.*, product.product_name');
        $this->db->from('in_stock');
        $this->db->join('product', 'product.id_product = in_stock.id_product');
        return $this->db->get()->result();
    }

    public function insert($data)
    {
        return $this->db->insert('in_stock', $data);
    }

    public function delete($id_stock)
    {
        $this->db->where('id_stock', $id_stock);
        return $this->db->delete('in_stock');
    }

}