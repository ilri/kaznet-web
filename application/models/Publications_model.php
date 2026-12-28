<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Publications_model extends CI_Model {

	public function __construct() {
		parent::__construct();
	}

	public function get_all(){
		$this->db->select('p.*, tu.first_name, tu.last_name');
		$this->db->from('tbl_publications as p');
		$this->db->join('tbl_users as tu', 'tu.user_id = p.added_by', 'left');
		$this->db->where('p.status !=', -1);
		$this->db->order_by('p.publish_date', 'DESC');
		return $this->db->get()->result_array();
	}

	public function get_active_for_homepage($limit = 12){
		$this->db->where('status', 1);
		$this->db->order_by('publish_date', 'DESC');
		$this->db->limit($limit);
		return $this->db->get('tbl_publications')->result_array();
	}

	public function get_by_id($id){
		return $this->db->where('id', $id)->where('status !=', -1)->get('tbl_publications')->row_array();
	}

	public function insert($data){
		$data['added_by'] = $this->session->userdata('login_id');
		$data['added_datetime'] = date('Y-m-d H:i:s');
		$data['ip_address'] = $this->input->ip_address();
		$data['status'] = 1;
		return $this->db->insert('tbl_publications', $data);
	}

	public function update($id, $data){
		return $this->db->where('id', $id)->update('tbl_publications', $data);
	}

	public function delete($id){
		return $this->db->where('id', $id)->update('tbl_publications', array('status' => -1));
	}
}
