<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');

        // if(!$this->session->userdata('id_user')){
        //     redirect('auth');
        // }
    }

    public function index()
    {
        $data['page'] = 'dashboard';
        $this->load->view('dashboard/dashboard_view', $data);
    }
}