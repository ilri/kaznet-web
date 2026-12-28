<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Market_model extends CI_Model {

	public function __construct() {
		parent::__construct();
	}

	public function get_all(){
		$this->db->select('m.*, c.name as country_name, cl.name as cluster_name, u.uai as uai_name, mm.name as map_name');
		$this->db->from('lkp_market as m');
		$this->db->join('lkp_country as c', 'c.country_id = m.country_id', 'left');
		$this->db->join('lkp_cluster as cl', 'cl.cluster_id = m.cluster_id', 'left');
		$this->db->join('lkp_uai as u', 'u.uai_id = m.uai_id', 'left');
		$this->db->join('lkp_market_map as mm', 'mm.market_map_id = m.map_id', 'left');
		$this->db->order_by('m.name', 'ASC');
		return $this->db->get()->result_array();
	}

	public function get_by_id($market_id){
		return $this->db->where('market_id', $market_id)->get('lkp_market')->row_array();
	}

	public function insert($data){
		$data['status'] = 1;
		return $this->db->insert('lkp_market', $data);
	}

	public function update($market_id, $data){
		return $this->db->where('market_id', $market_id)->update('lkp_market', $data);
	}

	public function toggle_status($market_id, $status){
		return $this->db->where('market_id', $market_id)->update('lkp_market', array('status' => $status));
	}
}
