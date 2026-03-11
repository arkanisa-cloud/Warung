<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class category_model extends CI_Model
{
    public function count()
    {
        return $this->db->count_all_results('category');
    }

    public function get()
    {
        return $this->db->get('category')->result();
    }

    public function get_by_id($id_category)
    {
        $this->db->where('id_category', $id_category);
        return $this->db->get('category')->row();
    }

    public function insert($data)
    {
        return $this->db->insert('category', $data);
    }

    public function update($id_category, $data)
    {
        $this->db->where('id_category', $id_category);
        return $this->db->update('category', $data);
    }

    public function delete($id_category)
    {
        $this->db->where('id_category', $id_category);
        return $this->db->delete('category');
    }


}