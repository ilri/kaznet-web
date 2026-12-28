<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_model extends CI_Model {

	public function __construct() {
		parent::__construct();
	}

	public function get_all(){
		$this->db->select('b.*, tu.first_name, tu.last_name');
		$this->db->from('tbl_blog as b');
		$this->db->join('tbl_users as tu', 'tu.user_id = b.added_by', 'left');
		$this->db->where('b.status !=', -1);
		$this->db->order_by('b.publish_date', 'DESC');
		return $this->db->get()->result_array();
	}

	public function get_active_for_homepage($limit = 5){
		$posts = array();

		$featured = $this->db->where('status', 1)->where('is_featured', 1)
			->order_by('publish_date', 'DESC')->limit(1)->get('tbl_blog')->row_array();

		if(!empty($featured)) {
			$posts[] = $featured;
		}

		$this->db->where('status', 1);
		if(!empty($featured)) {
			$this->db->where('id !=', $featured['id']);
		}
		$this->db->order_by('publish_date', 'DESC');
		$this->db->limit($limit - count($posts));
		$rest = $this->db->get('tbl_blog')->result_array();

		return array_merge($posts, $rest);
	}

	public function get_by_id($id){
		return $this->db->where('id', $id)->where('status !=', -1)->get('tbl_blog')->row_array();
	}

	public function insert($data){
		$data['added_by'] = $this->session->userdata('login_id');
		$data['added_datetime'] = date('Y-m-d H:i:s');
		$data['ip_address'] = $this->input->ip_address();
		$data['status'] = 1;
		return $this->db->insert('tbl_blog', $data);
	}

	public function update($id, $data){
		return $this->db->where('id', $id)->update('tbl_blog', $data);
	}

	public function delete($id){
		return $this->db->where('id', $id)->update('tbl_blog', array('status' => -1));
	}
}
