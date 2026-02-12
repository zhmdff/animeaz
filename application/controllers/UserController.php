<?php

class UserController extends CI_Controller {

    public function index(){

        $this->load->view('user/includes/header');
        $this->load->view('user/index');
        $this->load->view('user/includes/footer');

    }

    public function anime_details($anime_name){

        $data['anime_data'] = $this->db->where('site_name', $anime_name)->get('animes')->row_array();

        $this->load->view('user/includes/header');
        $this->load->view('user/anime-details',$data);
        $this->load->view('user/includes/footer');

    }

    public function anime_watch(){

        $this->load->view('user/includes/header');
        $this->load->view('user/anime-watching');
        $this->load->view('user/includes/footer');

    }

//    public function anime_watching($anime_name,$anime_episode){
//
//        $data['anime_data'] = $this->db->where('site_name', $anime_name)->get('animes')->row_array();
//
//        $this->load->view('user/includes/header');
//        $this->load->view('user/anime-watching');
//        $this->load->view('user/includes/footer');
//
//    }

    public function blog(){

        $this->load->view('user/includes/header');
        $this->load->view('user/blog');
        $this->load->view('user/includes/footer');

    }

    public function blog_details(){

        $this->load->view('user/includes/header');
        $this->load->view('user/blog-details');
        $this->load->view('user/includes/footer');

    }

    public function categories(){

        $this->load->view('user/includes/header');
        $this->load->view('user/categories');
        $this->load->view('user/includes/footer');

    }

    public function login(){

        $this->load->view('user/includes/header');
        $this->load->view('user/login');
        $this->load->view('user/includes/footer');

    }

    public function signup(){

        $this->load->view('user/includes/header');
        $this->load->view('user/signup');
        $this->load->view('user/includes/footer');

    }

}
