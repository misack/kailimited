<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Backend extends CI_Controller {

    public $kai_model;
    public $session;
    public $load;
    public $input;
    public $uri;
    public $upload;
    public $form_validation;

    function __construct(){
        parent::__construct();
        $this->load->model('Kai_model', 'kai_model');
        $this->is_logged_in();
    }
    
    function is_logged_in(){
        $is_logged_in = $this->session->userdata('logged_in');
        if(!isset($is_logged_in) || $is_logged_in != true){
            redirect('site/kaibackend');
            die();
        }
    }
 function product(){
     $data['message'] = '';
     $query = $this->kai_model->getProducts();
     $data['home_product'] = true;
     $data['result'] = $query;
     $data['main_page'] = 'backend/products';
     $this->load->view('backend/includes/template',$data); 
           
    }
  
   function newProduct(){
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title','Title','required|trim|xss_clean');
        $this->form_validation->set_rules('model','Machine Model','trim|xss_clean');
        $this->form_validation->set_rules('category','Machine Category','trim|xss_clean');
        $this->form_validation->set_rules('lotNo','Machine Lot Number','required|numeric|trim|xss_clean');
        $this->form_validation->set_rules('specification1','Specification No. 1','trim|xss_clean');
        $this->form_validation->set_rules('specification1','Specification No. 1','trim|xss_clean');
        $this->form_validation->set_rules('specification1','Specification No. 1','trim|xss_clean');
        $this->form_validation->set_rules('specification1','Specification No. 1','trim|xss_clean');
        $this->form_validation->set_rules('specification1','Specification No. 1','trim|xss_clean'); 
  
        $config = array (//this array is for checking for the valid uploaded image
                'allowed_types' => 'jpg|png|jpeg|gif',
                'overwrite' => true,
                'upload_path' => './assets/images/products',
                'max_size' => 300
            );
        $this->load->library('upload',$config);
        
        if ($this->form_validation->run() == FALSE || !$this->upload->do_upload('filename')){
             $data['message'] = '<script> alert("ERROR \n\n FAILED TO CREATE THE PRODUCT PLEASE REPEAT AGAIN");</script>';
             $query = $this->kai_model->getProducts();
             if($query){
             $data['home_product'] = true;
             $data['result'] = $query;
             $data['main_page'] = 'backend/products';
             $this->load->view('backend/includes/template',$data);
             }
        }
        else { //if validation rules are passed
                 $image_upload = $this->upload->data();
                 $image_url = 'images/products/'. $image_upload['file_name'];  
                 $productInfo = array(
                    'image' => $image_url,
                    'title' => ($this->input->post('title')),
                    'model' => $this->input->post('model'),
                    'category' => $this->input->post('category'),
                    'lotNo' => $this->input->post('lotNo'),
                    'specification1' => $this->input->post('specification1'),
                    'specification2' => $this->input->post('specification2'),
                    'specification3' => $this->input->post('specification3'),
                    'specification4' => $this->input->post('specification4'),
                    'specification5' => $this->input->post('specification5'),
                );
            $query = $this->kai_model->addProductInfo($productInfo);
            if($query){
             $data['message'] = '<script> alert("SUCCESS \n\n PRODUCT INFORMATION SUCCESSFUL SAVED");</script>';
             $query = $this->kai_model->getProducts();
             $data['home_product'] = true;
             $data['result'] = $query;
             $data['main_page'] = 'backend/products';
             $this->load->view('backend/includes/template',$data);
            } 
      }  
  }
    
    function addProduct(){
    $this->load->view('backend/addProduct');
    }
  
    function deleteProduct(){
         $id = $this->uri->segment(3); 
         $data['id'] = $id;
         $data['message'] = '<p>Are you sure you want to delete?</p>'; 
         $this->load->view('backend/confirm_delete',$data);
    }
 
    function confirmDelete(){
        $id = $this->uri->segment(3); 
        if($this->kai_model->deleteProduct($id)){
          echo $response = 1;
        }else{
            echo $response = 0;
        }
    }   
 
    function editProduct(){
        $data['home_product'] = true;
        $id = $this->uri->segment(3);
        $data['query'] = $this->kai_model->_specificProduct($id);
        $this->load->view('backend/editProduct',$data);
    }
    
    function updateProduct(){
        $id = $this->uri->segment(3);
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title','Title','required|trim|xss_clean');
        $this->form_validation->set_rules('model','Machine Model','trim|xss_clean');
        $this->form_validation->set_rules('category','Machine Category','trim|xss_clean');
        $this->form_validation->set_rules('lotNo','Machine Lot Number','required|numeric|trim|xss_clean');
        $this->form_validation->set_rules('specification1','Specification No. 1','trim|xss_clean');
        $this->form_validation->set_rules('specification1','Specification No. 1','trim|xss_clean');
        $this->form_validation->set_rules('specification1','Specification No. 1','trim|xss_clean');
        $this->form_validation->set_rules('specification1','Specification No. 1','trim|xss_clean');
        $this->form_validation->set_rules('specification1','Specification No. 1','trim|xss_clean'); 
 
       if(!empty($_FILES['filename']['tmp_name'])){//if there is file selected
       
        $config = array (//this array is for checking for the valid uploaded image
                'allowed_types' => 'jpg|png',
                'overwrite' => true,
                'upload_path' => './assets/images/products',
                'max_size' => 250
            );
        $this->load->library('upload',$config);
                 if ($this->form_validation->run() == FALSE || !$this->upload->do_upload('filename')){
                     $data['message'] = '<script> alert("ERROR \n\n FAILED TO CREATE THE PRODUCT PLEASE REPEAT AGAIN");</script>';
                     $query = $this->kai_model->getProducts();
                     if($query){
                     $data['home_product'] = true;
                     $data['result'] = $query;
                     $data['main_page'] = 'backend/products';
                     $this->load->view('backend/includes/template',$data);
                     }
                 }       
                 else { //if validation rules are passed
                         $image_upload = $this->upload->data();
                         $image_url = 'images/products/'. $image_upload['file_name'];  
                         $productInfo = array(
                            'image' => $image_url,
                            'title' => ($this->input->post('title')),
                            'model' => $this->input->post('model'),
                            'category' => $this->input->post('category'),
                            'lotNo' => $this->input->post('lotNo'),
                            'specification1' => $this->input->post('specification1'),
                            'specification2' => $this->input->post('specification2'),
                            'specification3' => $this->input->post('specification3'),
                            'specification4' => $this->input->post('specification4'),
                            'specification5' => $this->input->post('specification5'),
                        );
                    $query = $this->kai_model->updateProductInfo($id,$productInfo);
                    if($query){
                     $data['message'] = '<script> alert("SUCCESS \n\n PRODUCT INFORMATION SUCCESSFUL SAVED");</script>';
                     $query = $this->kai_model->getProducts();
                     $data['home_product'] = true;
                     $data['result'] = $query;
                     $data['main_page'] = 'backend/products';
                     $this->load->view('backend/includes/template',$data);
                    } 
              }       
        
        }else{
                  if ($this->form_validation->run() == FALSE){
                     $data['message'] = '<script> alert("ERROR \n\n FAILED TO CREATE THE PRODUCT PLEASE REPEAT AGAIN");</script>';
                     $query = $this->kai_model->getProducts();
                     if($query){
                     $data['home_product'] = true;
                     $data['result'] = $query;
                     $data['main_page'] = 'backend/products';
                     $this->load->view('backend/includes/template',$data);
                     } 
                  }
                     else{
                         $product = array(
                            'title' => ($this->input->post('title')),
                            'model' => $this->input->post('model'),
                            'category' => $this->input->post('category'),
                            'lotNo' => $this->input->post('lotNo'),
                            'specification1' => $this->input->post('specification1'),
                            'specification2' => $this->input->post('specification2'),
                            'specification3' => $this->input->post('specification3'),
                            'specification4' => $this->input->post('specification4'),
                            'specification5' => $this->input->post('specification5'),
                        );
                        $query = $this->kai_model->updateProductInfo($id,$product);
                        if($query){
                         $data['message'] = '<script> alert("SUCCESS \n\n PRODUCT INFORMATION SUCCESSFUL SAVED");</script>';
                         $query = $this->kai_model->getProducts();
                         $data['home_product'] = true;
                         $data['result'] = $query;
                         $data['main_page'] = 'backend/products';
                         $this->load->view('backend/includes/template',$data);
                        }                         
                     }         
        }
        
        
            
    }
       
    function logout(){
        $this->session->sess_destroy();
        redirect('site');
    }
}

