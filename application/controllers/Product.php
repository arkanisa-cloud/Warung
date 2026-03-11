<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class product extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('product_model');
        $this->load->model('category_model');

        // if(!$this->session->userdata('id_user')){
        //     redirect('auth');
        // }
    }

    public function index()
    {
        $data['page'] = 'product';
        $this->load->view('product/product_view', $data);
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

    private function upload_file($field_name, $folder = 'uploads/category/')
    {
        $config['upload_path'] = './' . $folder;
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload($field_name)) {
            return [
                'status' => false,
                'error' => $this->upload->display_errors()
            ];
        }

        return [
            'status' => true,
            'data' => $this->upload->data()
        ];
    }

    public function product_show()
    {
        $data['product'] = $this->product_model->get();
        $product = [];
        $no = 1;
        foreach ($data['product'] as $key) {
            $data = [
                $no++,
                $key->product_name,
                $key->category_name,
                $key->stock,
                $key->price,
                '<button class="btn btn-sm btn-primary btn-edit-product" data-id="' . $key->id_product . '">Edit</button>
                 <button class="btn btn-sm btn-danger btn-delete-product" data-id="' . $key->id_product . '">Delete</button>'
            ];
            array_push($product, $data);
        }
        $response = [
            'data' => $product
        ];
        $this->set_output($response);
    }

    public function product_add()
    {
        $data['categories'] = $this->category_model->get();
        $this->load->view('product/product_add', $data);
    }

    public function product_save()
    {
        $data = [
            'product_name' => $this->input->post('product_name'),
            'id_category' => $this->input->post('id_category'),
            'price' => $this->input->post('price'),
            'description' => $this->input->post('description'),
            'created_at' => date('Y-m-d')
        ];

        if ($this->product_model->insert($data)) {
            $response = [
                'status' => "success",
                'message' => "Product has been created"
            ];
        } else {
            $response = [
                "status" => "error",
                'message' => "Failed created product"
            ];
        }

        $this->set_output($response);
    }

    public function product_edit($id_product)
    {
        $data['product'] = $this->product_model->get_by_id($id_product);
        $data['categories'] = $this->category_model->get();
        $this->load->view('product/product_edit', $data);
    }

    public function product_update()
    {
        $id_product = $this->input->post('id_product');

        $data = [
            'product_name' => $this->input->post('product_name'),
            'id_category' => $this->input->post('id_category'),
            'price' => $this->input->post('price'),
            'description' => $this->input->post('description'),
        ];

        if ($this->product_model->update($id_product, $data)) {
            $response = [
                'status' => "success",
                'message' => "Product has been updated"
            ];
        } else {
            $response = [
                "status" => "error",
                'message' => "Failed updated product"
            ];
        }
        $this->set_output($response);
    }

    public function product_delete()
    {
        $id_product = $this->input->post('id_product');

        if ($this->product_model->delete($id_product)) {
            $response = [
                'status' => "success",
                'message' => "Product has been deleted"
            ];
        } else {
            $response = [
                "status" => "error",
                'message' => "Failed deleted product"
            ];
        }

        $this->set_output($response);
    }
}