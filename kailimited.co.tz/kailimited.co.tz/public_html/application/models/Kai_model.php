<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Kai_model extends CI_Model {
    function getProducts(){
        $this->db->order_by("lotNo", "asc");
        $query = $this->db->get('products');
        return $query->result(); 
    }
    
    function getDomestic(){
        $this->db->where('category','domestic');
        $this->db->order_by("lotNo", "asc"); 
        $query = $this->db->get('products');
        return $query->result();
    }
    
    function getIndustrial(){
        $this->db->where('category','industry');
        $this->db->order_by("lotNo", "asc");
        $query = $this->db->get('products');
        return $query->result();        
    }
    
    function getOther(){
        $this->db->where('category','other');
        $this->db->order_by("lotNo", "asc");
        $query = $this->db->get('products');
        return $query->result();        
    }
    
    function getAdmin($username,$pwd){
        $this->db->where('username',$username);
        $this->db->where('password',sha1($pwd));
        $query = $this->db->get('users');
        if($query->num_rows()==1){
            return true;
        }
        else{
            return false;
        }
    }
    
    function addProductInfo($productInfo){
        $this->db->insert('products',$productInfo);
        return true;
    }
    
    function deleteProduct($id){
        $this->db->where('id',$id);
        $this->db->delete('products');
        return true;       
    }
    function _specificProduct($id){
        $this->db->where('id',$id);
        $query = $this->db->get('products');
        return $query->result();
    }
 
    function updateProductInfo($id,$productInfo){
        $this->db->where('id',$id);
        $this->db->update('products',$productInfo);
        return true;        
    }
}
