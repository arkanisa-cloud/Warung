<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stock extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('stock_model');
        $this->load->model('product_model');

        // if(!$this->session->userdata('id_user')){
        //     redirect('auth');
        // }
    }

    private function set_output($data)
    {
        $this->output
            ->set_status_header(200)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_PRETTY_PRINT))
            ->_display();
        exit;
    }


    public function index()
    {
        $data['page'] = 'stock';
        $this->load->view('stock/stock_view', $data);
    }

    public function stock_show()
    {
        $data['stock'] = $this->stock_model->get();
        $stock = [];
        $no = 1;
        foreach ($data['stock'] as $key) {
            $data = [
                $no++,
                $key->product_name,
                $key->stock,
                '<button class="btn btn-sm btn-danger btn-delete-stock" data-id="' . $key->id_stock . '">Delete</button>'
            ];
            array_push($stock, $data);
        }

        $response = [
            'data' => $stock,
        ];
        $this->set_output($response);
    }

    public function stock_add()
    {
        $data['products'] = $this->product_model->get();
        $this->load->view('stock/stock_add', $data);
    }


    public function stock_save()
    {
        $data = [
            'id_product' => $this->input->post('id_product'),
            'stock' => $this->input->post('stock'),
            'created_at' => date('Y-m-d')
        ];

        if ($this->stock_model->insert($data)) {
            $response = [
                'status' => 'success',
                'message' => 'Stock has been created'
            ];

            // Update stock in product table
            $this->db->where('id_product', $data['id_product']);
            $this->db->set('stock', 'stock + ' . (int) $data['stock'], FALSE);
            $this->db->update('product');
        } else {
            $response = [
                'status' => 'failed',
                'message' => 'Failed created stock'
            ];
        }
        $this->set_output($response);
    }

    public function stock_delete()
    {
        $id_stock = $this->input->post('id_stock');

        if ($this->stock_model->delete($id_stock)) {
            $response = [
                'status' => 'success',
                'message' => 'Stock has been deleted'
            ];
        } else {
            $response = [
                'status' => 'failed',
                'message' => 'Failed deleted stock'
            ];
        }

        $this->set_output($response);
    }

}