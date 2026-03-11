<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('category_model');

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
        $data['page'] = 'category';
        $this->load->view('category/category_view', $data);
    }

    public function category_show()
    {
        $data['category'] = $this->category_model->get();
        $category = [];
        $no = 1;
        foreach ($data['category'] as $key) {
            $data = [
                $no++,
                $key->category_name,
                '<button class="btn btn-sm btn-primary btn-edit-category" data-id="' . $key->id_category . '">Edit</button>
                 <button class="btn btn-sm btn-danger btn-delete-category" data-id="' . $key->id_category . '">Delete</button>'
            ];
            array_push($category, $data);
        }

        $response = [
            'data' => $category,
        ];
        $this->set_output($response);
    }

    public function category_add()
    {
        $this->load->view('category/category_add');
    }

    public function category_save()
    {
        $data = [
            'category_name' => $this->input->post('category_name'),
        ];

        if ($this->category_model->insert($data)) {
            $response = [
                'status' => 'success',
                'message' => 'Category has been created'
            ];
        } else {
            $response = [
                'status' => 'failed',
                'message' => 'Failed created category'
            ];
        }
        $this->set_output($response);
    }

    public function category_edit($id_category)
    {
        $data['category'] = $this->category_model->get_by_id($id_category);
        $this->load->view('category/category_edit', $data);
    }

    public function category_update()
    {
        $id_category = $this->input->post('id_category');

        $data = [
            'category_name' => $this->input->post('category_name'),
        ];

        if ($this->category_model->update($id_category, $data)) {
            $response = [
                'status' => 'success',
                'message' => 'Category has been updated'
            ];
        } else {
            $response = [
                'status' => 'failed',
                'message' => 'Failed updated category',
            ];
        }

        $this->set_output($response);
    }

    public function category_delete()
    {
        $id_category = $this->input->post('id_category');

        if ($this->category_model->delete($id_category)) {
            $response = [
                'status' => 'success',
                'message' => 'Category has been deleted'
            ];
        } else {
            $response = [
                'status' => 'failed',
                'message' => 'Failed deleted category'
            ];
        }
        
        $this->set_output($response);
    }

}