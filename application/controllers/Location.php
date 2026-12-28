<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Location extends CI_Controller {

	function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');
		$this->load->model('Market_model');
		$this->load->model('FormModel');
	}

	private function require_product_admin(){
		$baseurl = base_url();
		if($this->session->userdata('login_id') == '') {
			redirect($baseurl);
		}
		if($this->session->userdata('role') != 1) {
			show_404();
		}
	}

	public function manage_market(){
		$this->require_product_admin();

		$this->load->model('Dynamicmenu_model');
		$profile_details = $this->Dynamicmenu_model->user_data();
		$menu_result = array('profile_details' => $profile_details);

		$result = array();
		$result['markets'] = $this->Market_model->get_all();
		$result['countries'] = $this->db->where('status', 1)->order_by('name', 'ASC')->get('lkp_country')->result_array();

		$postData_ = array(
			"page_no" => 1,
			"status" => 1,
			"record_per_page" => 100,
			"is_pagination" => false
		);
		$customData = $this->FormModel->get_all_forms_p($postData_);
		$this->load->view('header');
		$this->load->view('sidebar', ['customData' => $customData]);
		$this->load->view('menu', $menu_result);
		$this->load->view('location/manage_market', $result);
		$this->load->view('footer');
	}

	/**
	 * Options for the optional "Market Group" dropdown (lkp_market_map), scoped to
	 * the chosen country. Mirrors the <option> HTML pattern Reports::getUaiByCountry()
	 * / getClusterByCountry() already use elsewhere in the app.
	 */
	public function get_market_map_options(){
		$country_id = $this->input->post('country_id');
		$options = '<option value="">Select Market Group (optional)</option>';
		if(!empty($country_id)){
			$groups = $this->db->where('country_id', $country_id)->where('status', 1)
								->order_by('name', 'ASC')->get('lkp_market_map')->result_array();
			foreach($groups as $group){
				$options .= '<option value="'.$group['market_map_id'].'">'.htmlspecialchars($group['name']).'</option>';
			}
		}
		echo $options;
		exit();
	}

	public function save_market(){
		if($this->session->userdata('login_id') == '') {
			echo json_encode(array(
				'session_err' => 1,
				'msg' => 'Session Expired! Please login again to continue.',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash()
			));
			exit();
		}
		if($this->session->userdata('role') != 1) {
			echo json_encode(array(
				'status' => 0,
				'insertstatus' => 0,
				'msg' => 'You do not have permission to manage markets.',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash()
			));
			exit();
		}

		$error = array(
			'status' => 0,
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);

		$market_id = $this->input->post('market_id');
		$name = trim($this->input->post('name'));
		$code = trim($this->input->post('code'));
		$country_id = $this->input->post('country_id');
		$loc_type = $this->input->post('loc_type'); // 'uai' or 'cluster'
		$uai_id = $this->input->post('uai_id');
		$cluster_id = $this->input->post('cluster_id');
		$map_id = $this->input->post('map_id');
		$submission_days_allowed = trim($this->input->post('submission_days_allowed'));
		$allow_multiple_submit_markets = $this->input->post('allow_multiple_submit_markets') ? 1 : 0;
		$lat = trim($this->input->post('lat'));
		$lng = trim($this->input->post('lng'));

		if(empty($name)) {
			$error['name'] = 'Market name is mandatory.';
			$error['status'] = 1;
		}
		if(empty($country_id)) {
			$error['country_id'] = 'Country is mandatory.';
			$error['status'] = 1;
		}
		if($loc_type == 'uai' && empty($uai_id)) {
			$error['uai_id'] = 'UAI is mandatory.';
			$error['status'] = 1;
		} else if($loc_type == 'cluster' && empty($cluster_id)) {
			$error['cluster_id'] = 'Cluster is mandatory.';
			$error['status'] = 1;
		} else if($loc_type != 'uai' && $loc_type != 'cluster') {
			$error['loc_type'] = 'Select UAI or Cluster.';
			$error['status'] = 1;
		}

		if($error['status'] == 1) {
			$error['insertstatus'] = 0;
			echo json_encode($error);
			exit();
		}

		$data = array(
			'name' => $name,
			'code' => $code !== '' ? $code : null,
			'country_id' => $country_id,
			'uai_id' => $loc_type == 'uai' ? $uai_id : null,
			'cluster_id' => $loc_type == 'cluster' ? $cluster_id : null,
			'map_id' => !empty($map_id) ? $map_id : null,
			'submission_days_allowed' => $submission_days_allowed !== '' ? $submission_days_allowed : null,
			'allow_multiple_submit_markets' => $allow_multiple_submit_markets,
			'lat' => $lat !== '' ? $lat : null,
			'lng' => $lng !== '' ? $lng : null
		);

		if(!empty($market_id)) {
			$existing = $this->Market_model->get_by_id($market_id);
			if(empty($existing)) {
				echo json_encode(array(
					'status' => 0,
					'insertstatus' => 0,
					'msg' => 'Market not found.',
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash()
				));
				exit();
			}
			$save = $this->Market_model->update($market_id, $data);
			$msg = 'Market updated successfully.';
		} else {
			$save = $this->Market_model->insert($data);
			$msg = 'Market added successfully.';
		}

		echo json_encode(array(
			'status' => 0,
			'insertstatus' => $save ? 1 : 0,
			'msg' => $save ? $msg : 'Please try again.',
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash()
		));
		exit();
	}

	public function get_market(){
		if($this->session->userdata('login_id') == '') {
			echo json_encode(array('status' => 0));
			exit();
		}
		$market_id = $this->input->post('market_id');
		$market = $this->Market_model->get_by_id($market_id);
		echo json_encode(array('status' => 1, 'data' => $market));
		exit();
	}

	/**
	 * Markets can be referenced by historical survey data, so this toggles
	 * `status` (active/inactive) instead of hard-deleting the row.
	 */
	public function toggle_market_status(){
		if($this->session->userdata('login_id') == '') {
			echo json_encode(array(
				'status' => 0,
				'msg' => 'Session Expired! Please login again to continue.',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash()
			));
			exit();
		}
		if($this->session->userdata('role') != 1) {
			echo json_encode(array(
				'status' => 0,
				'msg' => 'You do not have permission to manage markets.',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash()
			));
			exit();
		}

		$market_id = $this->input->post('market_id');
		$market = $this->Market_model->get_by_id($market_id);
		if(empty($market)) {
			echo json_encode(array(
				'status' => 0,
				'msg' => 'Market not found.',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash()
			));
			exit();
		}

		$new_status = $market['status'] == 1 ? 0 : 1;
		$ok = $this->Market_model->toggle_status($market_id, $new_status);

		echo json_encode(array(
			'status' => $ok ? 1 : 0,
			'new_status' => $new_status,
			'msg' => $ok ? ($new_status == 1 ? 'Market activated.' : 'Market deactivated.') : 'Please try again.',
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash()
		));
		exit();
	}
}
