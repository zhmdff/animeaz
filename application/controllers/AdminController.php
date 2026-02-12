<?php


class AdminController extends CI_Controller {

    public function index(){
        $this->load->view('admin/login/login');
    }

    public function login_act(){
        $username = $_POST['username'];
        $password = $_POST['password'];

        if (!empty($username) && !empty($password)){
            $data = [
                'admin_username' => $username,
                'admin_password' => md5($password),
            ];

            $result = $this->db->where($data)->get('admin')->row_array();

            if ($result){

                if ($result['admin_status'] !== 'Active'){
                    $this->session->set_flashdata('ERROR','Your account not active!');
                    redirect($_SERVER['HTTP_REFERER']);
                }

                $_SESSION['admin_data'] = $result;
                redirect(base_url('admin_dashboard'));
            }else{
                $this->session->set_flashdata('ERROR','User not found!');
                redirect($_SERVER['HTTP_REFERER']);
            }

        }else{
            $this->session->set_flashdata('ERROR','Please fill out all fields!');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function log_out(){
        unset($_SESSION['admin_data']);
        redirect(base_url('admin_login'));
    }

    public function dashboard(){
        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/index');
        $this->load->view('admin/includes/footer');
    }


///////////////////////////
//         ITEM         //
//////////////////////////


    public function anime_list(){

        $data['all_animes'] = $this->db->order_by('id','DESC')->get('animes')->result_array();
        $this->load->view('admin/anime/list', $data);
    }

    public function anime_add(){
        $this->load->view('admin/anime/add');
    }

    public function anime_add_act(){

        $title          = $_POST['item_title'];
        $description    = $_POST['item_description'];
        $date           = $_POST['item_date'];
        $category       = $_POST['item_category'];
        $status         = $_POST['item_status'];
        $video          = $_POST['item_video'];
        $video_link     = $_POST['item_video_link'];

        if (!empty($title) && !empty($description) && !empty($date) && !empty($category) && !empty($status)){

            $config['upload_path']          = './uploads/item/';
            $config['allowed_types']        = 'gif|jpg|png|jpeg';
            $config['max_size']             = 10000;
            $config['encrypt_name']         = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('item_file')){

                $file_name = $this->upload->data("file_name");
                $file_ext = $this->upload->data("file_ext");

                $data = [
                    'item_title'        => $title,
                    'item_description'  => $description,
                    'item_date'         => $date,
                    'item_category'     => $category,
                    'item_status'       => $status,
                    'item_file'         => $file_name,
                    'item_file_ext'     => $file_ext,
                    'item_video'        => $video,
                    'item_video_link'   => $video_link,
                ];

                $this->db->insert('item', $data);
                redirect(base_url('item_list'));



            }else{
                $data = [
                    'item_title'        => $title,
                    'item_description'  => $description,
                    'item_date'         => $date,
                    'item_category'     => $category,
                    'item_status'       => $status,
                    'item_video'        => $video,
                    'item_video_link'   => $video_link,
                ];

                $this->db->insert('item', $data);
                redirect(base_url('item_list'));
            }





        }else{
            redirect(base_url($_SERVER['HTTP_REFERER']));
        }

        redirect(base_url('item_list'));

    }

    public function anime_view($id){
        $data['single_anime'] = $this->db->where('anime_id', $id)->get('animes')->row_array();
        $this->load->view('admin/anime/single', $data);
    }

    public function anime_edit($id){
        $data['single_anime'] = $this->db->where('anime_id', $id)->get('animes')->row_array();
        $this->load->view('admin/anime/edit', $data);
    }

    public function anime_edit_act($id){
        $title          = $_POST['item_title'];
        $description    = $_POST['item_description'];
        $date           = $_POST['item_date'];
        $category       = $_POST['item_category'];
        $status         = $_POST['item_status'];

        if (!empty($title) && !empty($description) && !empty($date) && !empty($category) && !empty($status)){

            $config['upload_path']          = './uploads/user/anime_poster/';
            $config['allowed_types']        = 'gif|jpg|png|jpeg';
            $config['max_size']             = 10000;
            $config['encrypt_name']         = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('item_file')){

                $file_name = $this->upload->data("file_name");
                $file_ext = $this->upload->data("file_ext");

                $data = [
                    'anime_title'        => $title,
                    'item_description'  => $description,
                    'item_date'         => $date,
                    'item_category'     => $category,
                    'item_status'       => $status,
                    'item_file'         => $file_name,
                    'item_file_ext'     => $file_ext,
                ];

                $this->db->where('item_id', $id)->update('item', $data);
                redirect(base_url('item_list'));



            }else{
                $data = [
                    'item_title'        => $title,
                    'item_description'  => $description,
                    'item_date'         => $date,
                    'item_category'     => $category,
                    'item_status'       => $status,
                ];

                $this->db->where('item_id', $id)->update('item', $data);
                redirect(base_url('item_list'));
            }





        }else{
            redirect(base_url($_SERVER['HTTP_REFERER']));
        }

        redirect(base_url('item_list'));
    }

    public function item_delete($id){
        $this->db->where('item_id', $id)->delete('item');
        redirect(base_url('item_list'));
    }


///////////////////////////
//         ITEM         //
//////////////////////////

    public function add_episode($id){

        $episode = $_POST['episode'];
        $episode_source = $_POST['episode_source'];


        $fields = array(
            'episode' => array('type' => 'TEXT', 'after' => 'image')
        );

        $this->dbforge->add_column('animes', $fields);

        $data = [
            'episode_1_source'  => $episode_source,
        ];

        $this->db->where('id', $id)->update('item', $data);

    }



}
