<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class product_model extends CI_Model
{

    public function count()
    {
        return $this->db->count_all_results('produk');
    }

    public function get($id_product = null) // default null
    {
        $this->db->select('product.*, category.category_name');
        $this->db->from('product');
        $this->db->join('category', 'category.id_category = product.id_category');

        if ($id_product !== null) {
            $this->db->where('product.id_product', $id_product);
            return $this->db->get()->row();
        }

        return $this->db->get()->result();
    }

    public function get_by_id($id_product)
    {
        $this->db->where('id_product', $id_product);
        return $this->db->get('product')->row();
    }

    public function insert($data)
    {
        return $this->db->insert('product', $data);
    }

    public function update($id_product, $data)
    {
        $this->db->where('id_product', $id_product);
        return $this->db->update('product', $data);
    }

    public function delete($id_product)
    {
        $this->db->where('id_product', $id_product);
        return $this->db->delete('product');
    }

    public function decrease_stock($id_product, $total)
    {
        $this->db->where('id_product', $id_product);
        $this->db->set('stock', 'stock - ' . (int) $total, FALSE);
        return $this->db->update('product');
    }

}