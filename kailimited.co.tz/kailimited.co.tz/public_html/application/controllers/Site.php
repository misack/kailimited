<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Site extends CI_Controller {
    
    public $kai_model;
    public $form_validation;
    public $email;
    public $session;
    public $input;
    public $load;
 
    function __construct(){
        parent::__construct();
        $this->load->model('Kai_model', 'kai_model');
        $this->load->helper('phone_helper');
        $this->load->library('form_validation');
    }
           
    function index(){
     $data['message'] = '';
     $data['content'] = 'homePage';
     $this->load->view('includes/template',$data);               
    }
    
    function aboutus(){
        $data['content'] = 'aboutus';
        $this->load->view('includes/template_custom',$data);       
    }
    
    function contactus(){
        $data['content'] = 'contactus';
        $this->load->view('includes/template_custom',$data);
    }
    
    function sendInquiry(){ 
    $check_phoneNo =  valid_phone($this->input->post('contactNo')); 
    $this->form_validation->set_rules('company','Personal or Company Name','required|trim|xss_clean'); 
    $this->form_validation->set_rules('email','Invalid Email address','valid_email|trim|xss_clean');
    $this->form_validation->set_rules('description','Description','required|trim|xss_clean');  
    if($this->form_validation->run() == false || $check_phoneNo == false){
        $data['message'] = '';
        $data['error'] = true;
        $data['error_message'] = 'Invalid mobile number';
        $data['content'] = 'homePage';
        $this->load->view('includes/template',$data);
    } else{
       $inquiry = array(
       'name' => $this->input->post('company'),
       'phone' => $this->input->post('contactNo'),
       'email' => $this->input->post('email'),
       'message' => $this->input->post('description')
       );
       
        //email configurations;
        $config['protocal'] = 'smtp';
		$config['mailtype'] = 'html';
		$config['charset'] = 'iso-8859-1';
		$config['smtp_port'] = '465';
		$config['smtp_user'] = 'info@kailimit.co.tz';
		$config['smtp_pass'] = 'hT2?Xhj2RUe';
		$config['smtp_host'] = 'ssl://mail.kailimited.co.tz';
		$config['wordwrap'] = 'TRUE';
        
        $this->load->library('email',$config); 
        $email = 'info@kailimit.co.tz';
        $name = 'Info';
        $subject = 'Request for service';
        $message = '<b>Customer Phone Number:</b> '.$inquiry['phone'].'<br><b>Customer email address:</b>'.$inquiry['email'].'<br>'.$inquiry['message'];
        
        $this->email->from($email,$name);
  
     
        $this->email->to('sales@kailimited.co.tz');
        $this->email->subject($subject);
        $this->email->message($message);

        if ( !$this->email->send()){
         $data['message'] = '<script> alert("ERROR \n\n FAIL TO SEND YOUR INQUIRY PLEASE RETRY");</script>';
         $data['content'] = 'homePage';
         $this->load->view('includes/template',$data);
         }else{
         $data['message'] = '<script> alert("SUCCESS \n\n YOUR INQUIRY IS SUCCESSFUL SENT");</script>';
         $data['content'] = 'homePage';
         $this->load->view('includes/template',$data);          
         }
          
    }  
    }
    
    function allProducts(){
    $query = $this->kai_model->getProducts();
        if($query){
        $data['result'] = $query;
        $data['content'] = 'allProducts';
        $this->load->view('includes/template',$data);            
        }    
    }
    
    function domesticProducts(){
    $query = $this->kai_model->getDomestic();
        if($query){
        $data['result'] = $query;
        $data['content'] = 'domesticProduct';
        $this->load->view('includes/template',$data);            
        }    
    }
    
    function industrialProducts(){
    $query = $this->kai_model->getIndustrial();
        if($query){
        $data['result'] = $query;
        $data['content'] = 'industrialProduct';
        $this->load->view('includes/template',$data);            
        }    
    }
    
    function otherProducts(){
    $query = $this->kai_model->getOther();
        if($query){
        $data['result'] = $query;
        $data['content'] = 'otherProduct';
        $this->load->view('includes/template',$data);            
        }    
    }
    
    function kaibackend(){
        $data['error']='';
        $this->load->view('backend/login',$data);       
    }
    
    function validate(){
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        if($this->kai_model->getAdmin($username,$password)){
            $session_data = array(
            'username' => $username,
            'logged_in' => TRUE
            );
        $this->session->set_userdata($session_data);
        redirect('backend/product'); //if validation is successfull
    }
    else{
        $data['error'] = "Invalid Username or Password";
        $this->load->view('backend/login.php',$data);
    }

  }
    
}