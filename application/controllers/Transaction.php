<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('transaction_model');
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
        $data['page'] = 'transaction';
        $this->load->view('transaction/transaction_view', $data);
    }

    public function transaction_show()
    {
        $data['transaction'] = $this->transaction_model->get();
        $transaction = [];
        $no = 1;
        foreach ($data['transaction'] as $key) {
            $data = [
                $no++,
                $key->product_name,
                $key->total_transaction,
                $key->total_price,
                '<button class="btn btn-sm btn-danger btn-delete-transaction" data-id="' . $key->id_transaction . '">Delete</button>'
            ];
            array_push($transaction, $data);
        }

        $response = [
            'data' => $transaction,
        ];
        $this->set_output($response);
    }

    public function transaction_add()
    {
        $data['products'] = $this->product_model->get();
        $this->load->view('transaction/transaction_add', $data);
    }

    public function transaction_save()
    {
        $id_product = $this->input->post('id_product');
        $total_transaction = $this->input->post('total_transaction');
        $product = $this->product_model->get_by_id($id_product);

        if (!$product) {
            $response = [
                'status' => 'failed',
                'message' => 'Product not found'
            ];
            $this->set_output($response);
            return;
        }

        if ($product->stock < $total_transaction) { 
            $response = [
                'status' => 'failed',
                'message' => 'Stock not enough'
            ];
            $this->set_output($response);
            return;
        }

        $this->product_model->decrease_stock($id_product, $total_transaction);

        $total_price = $product->price * $total_transaction;

        $data = [
            'id_product' => $this->input->post('id_product'),
            'total_transaction' => $this->input->post('total_transaction'),
            'total_price' => $total_price,
            'date' => date('Y-m-d')
        ];

        if ($this->transaction_model->insert($data)) {
            $response = [
                'status' => 'success',
                'message' => 'Transaction has been created'
            ];
        } else {
            $response = [
                'status' => 'failed',
                'message' => 'Failed created transaction'
            ];
        }
        $this->set_output($response);
    }

    public function transaction_delete()
    {
        $id_transaction = $this->input->post('id_transaction');

        if ($this->transaction_model->delete($id_transaction)) {
            $response = [
                'status' => 'success',
                'message' => 'Transaction has been deleted'
            ];
        } else {
            $response = [
                'status' => 'failed',
                'message' => 'Failed deleted transacion'
            ];
        }

        $this->set_output($response);
    }

}