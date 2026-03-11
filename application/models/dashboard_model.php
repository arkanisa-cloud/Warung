<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class dashboard_model extends CI_Model {

    public function count_dashboard()
    {
        return $this->db->count_all_results('dashboard');
    }

    public function get_dashboard($keyword = null)
    {
        $this->db->select('*');
        $this->db->from('dashboard');
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('dashboard.dashboard_name', $keyword);
            $this->db->group_end();
        }
        $this->db->order_by('dashboard_name','ASC');
        return $this->db->get()->result();
    }

    public function get_dashboard_by_id($id_dashboard)
    {
        $this->db->select('*');
        $this->db->from('dashboard');
        $this->db->where('id_dashboard', $id_dashboard);
        return $this->db->get()->row();
    }

    public function insert_dashboard($data)
    {
        return $this->db->insert('dashboard', $data);
    }

    public function update_dashboard($id_dashboard, $data)
    {
        $this->db->where('id_dashboard', $id_dashboard);
        $this->db->update('dashboard', $data);

        if ($this->db->affected_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    public function delete_dashboard($id_dashboard)
    {
        $this->db->where('id_dashboard', $id_dashboard);
        $this->db->delete('dashboard');

        if ($this->db->affected_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
}