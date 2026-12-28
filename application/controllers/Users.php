<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->helper('url');

		$baseurl = base_url();
		$this->load->model('Auth_model');
		$this->load->model('User_model');
		$this->load->model('Helper_model');
		// $session_allowed = $this->Auth_model->match_account_activity();
		// if(!$session_allowed) redirect($baseurl.'auth/logout');

        $this->load->model('FormModel');
		$this->load->library('fcm_lib');
	}

	public function index(){
		show_404();
	}

	public function create(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}
		
		$result = array();
		
		$all_roles = $this->User_model->all_roles();
		$result['all_roles'] = $all_roles;

		$all_countries = $this->User_model->all_countries();
		$result['all_countries'] = $all_countries;

		//user data for profile info
		$this->load->model('Dynamicmenu_model');
		$profile_details = $this->Dynamicmenu_model->user_data();
		$menu_result = array('profile_details' => $profile_details);

        $postData_ = array(
            "page_no" => 1,
            "status" => 1,
            "record_per_page" => 100,
            "is_pagination" => false
        );
        $customData = $this->FormModel->get_all_forms_p($postData_);
		$this->load->view('header');
		$this->load->view('sidebar', ['customData' => $customData]);
		$this->load->view('menu',$menu_result);
		$this->load->view('user/create', $result);
		$this->load->view('footer');
	}

	public function insert_user(){
		$baseurl = base_url();	
		
		if($this->session->userdata('login_id') == '') {
			echo json_encode(array(
				'session_err' => 1,
				'msg' => 'Session Expired! Please login again to continue.',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
			));
			exit();
		}

		$error = array(
			'status' => 0,
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);

		$fname = $this->input->post('first_name');
		if(empty($fname)) {
			$error['first_name'] = 'First name is mandatory.';
			$error['status'] = 1;
		}

		$lname = $this->input->post('last_name');
		if(empty($lname)) {
			$error['last_name'] = 'Last name is mandatory.';
			$error['status'] = 1;
		}
		$country_id = $this->input->post('country_id');
		if(empty($country_id)) {
			$error['country_id'] = 'Country is mandatory.';
			$error['status'] = 1;
		}

		$mobile_code = $this->input->post('mobile_code');
		$mobile_number = $mobile_code.$this->input->post('mobile_number');

		// Ensure the submitted phone code matches the selected country so a
		// tampered/bypassed client can't save a country/phone-code mismatch.
		// Keep this map in sync with $country_dial_codes in views/user/create.php.
		$country_dial_codes = array(
			'Ethiopia' => '+251',
			'Kenya'    => '+254',
			'Nigeria'  => '+234',
		);
		if(!empty($country_id) && !empty($mobile_code)) {
			$country = $this->User_model->get_country($country_id);
			if(empty($country)) {
				$error['country_id'] = 'Please select a valid country.';
				$error['status'] = 1;
			} else if(isset($country_dial_codes[$country['name']]) && $country_dial_codes[$country['name']] != $mobile_code) {
				$error['mobile_number'] = 'Phone code does not match the selected country.';
				$error['status'] = 1;
			}
		}

		if(empty($mobile_number)) {
			$error['mobile_number'] = 'Mobile number is mandatory.';
			$error['status'] = 1;
		}else{
			$check_mobile_number = $this->User_model->check_mobile_number($mobile_number);
			if($check_mobile_number) {
				if($check_mobile_number['status'] == 0) {
					$error['mobile_number'] = 'Mobile Number has been blocked. Please contact admin for more details.';
					$error['status'] = 1;
				} else {
					$error['mobile_number'] = 'Mobile Number is already registered with another user..';
					$error['status'] = 1;
				}
			}
		}

		$role = $this->input->post('user_role');
		if(empty($role)) {
			$error['user_role'] = 'Role selection is mandatory.';
			$error['status'] = 1;
		}

		$email = $this->input->post('email');
		if(empty($email)) {
			$error['email'] = 'Email is mandatory.';
			$error['status'] = 1;
		} else {
			$check_emaiid = $this->User_model->check_emaiid();

			if($check_emaiid) {
				if($check_emaiid['status'] == 0) {
					$error['email'] = 'Email has been blocked. Please contact admin for more details.';
					$error['status'] = 1;
				} else {
					$error['email'] = 'Email Id is already registered with another user..';
					$error['status'] = 1;
				}
			}
		}

		$username = $this->input->post('username');
		if(empty($username)) {
			$error['username'] = 'Username is mandatory.';
			$error['status'] = 1;
		} else {
			$check_username = $this->User_model->check_username();

			if($check_username) {
				if($check_username['status'] == 0) {
					$error['username'] = 'Username has been blocked. Please contact admin for more details.';
					$error['status'] = 1;
				} else {
					$error['username'] = 'Username already exists.';
					$error['status'] = 1;
				}
			}
		}

		$password = $this->input->post('password');
		if(empty($password)) {
			$error['password'] = 'Password is mandatory.';
			$error['status'] = 1;
		}

		$cpassword = $this->input->post('cpassword');
		if(empty($cpassword)) {
			$error['cpassword'] = 'Confirm password is mandatory.';
			$error['status'] = 1;
		}

		if(!empty($password) && !empty($cpassword) && $password != $cpassword) {
			$error['password'] = 'Both password and confirm password should be same.';
			$error['cpassword'] = 'Both password and confirm password should be same.';
			$error['status'] = 1;
		}

		if($error['status'] > 0) {
			echo json_encode($error);
			exit();
		}

		$insert_user = $this->User_model->insert_user();
		if(!$insert_user){
			echo json_encode(array(
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'msg'=>'Sorry! Please try after sometime.',
				'insertstatus' => 0
			));
			exit();
		}else{
			echo json_encode(array(
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'msg'=>'User added successfully.',
				'insertstatus' => 1
			));
			exit();
		}
	}

	public function manage(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}

		//user data for profile info
		$this->load->model('Dynamicmenu_model');
		$profile_details = $this->Dynamicmenu_model->user_data();
		$menu_result = array('profile_details' => $profile_details);

		$data = array();
		$user_id = $this->session->userdata('login_id');
		// $this->db->select('users.user_id, tul.country_id,tul.uai_id,tul.sub_loc_id,tul.cluster_id');
		// $this->db->from('tbl_users as users');
		// $this->db->join('tbl_user_unit_location as tul', 'tul.user_id = users.user_id');
		// $this->db->where('users.user_id', $user_id);
		// $this->db->where('tul.status', 1);
		// $loggedin_user_locations_list = $this->db->get()->result_array();
		

		// foreach ($loggedin_user_locations_list as $key => $value) 
		// {
		// 	$data['country_id'][$key]=$value['country_id'];
		// 	$data['uai_id'][$key]=$value['uai_id'];
		// 	$data['sub_loc_id'][$key]=$value['sub_loc_id'];
		// 	$data['cluster_id'][$key]=$value['cluster_id'];
		// }
		
		$this->db->select('users.user_id');
		$this->db->from('tbl_users as users');
		$this->db->where('users.user_id', $user_id);
		$this->db->where('users.status', 1);
		$loggedin_user_locations_list = $this->db->get()->result_array();

		$result = array();
		// print_r($this->db->last_query());exit();
		// print_r($data);exit();
		$this->load->model('User_model');
		
		$contributers = $this->User_model->all_users_without_status(array(), array(8));
		// $contributers = $this->User_model->get_users_location_based(array(), array(8), $data);
		$result['contributers'] = $contributers;

		$cluster_admins = $this->User_model->all_users_without_status(array(), array(6));
		// $cluster_admins = $this->User_model->get_users_location_based(array(), array(6), $data);
		$result['cluster_admins'] = $cluster_admins;

		$disseminations = $this->User_model->all_users_without_status(array(), array(9));
		$result['disseminations'] = $disseminations;

		// Current "Multiple Transact" / "Multiple Submit" flags for each contributor, keyed
		// by user_id, so the checkboxes in the Contributors tab render in their saved state
		$multiple_transact_map = array();
		$multiple_submit_map = array();
		if($this->db->table_exists('tbl_contributor_flags')) {
			$has_submit_column = $this->db->field_exists('is_multiple_submit', 'tbl_contributor_flags');
			$select = $has_submit_column ? 'user_id, is_multiple_transact, is_multiple_submit' : 'user_id, is_multiple_transact';
			$mt_rows = $this->db->select($select)
								->get('tbl_contributor_flags')->result_array();
			foreach($mt_rows as $mt_row) {
				$multiple_transact_map[$mt_row['user_id']] = (int)$mt_row['is_multiple_transact'];
				$multiple_submit_map[$mt_row['user_id']] = $has_submit_column ? (int)$mt_row['is_multiple_submit'] : 0;
			}
		}
		$result['multiple_transact_map'] = $multiple_transact_map;
		$result['multiple_submit_map'] = $multiple_submit_map;


        $postData_ = array(
            "page_no" => 1,
            "status" => 1,
            "record_per_page" => 100,
            "is_pagination" => false
        );
        $customData = $this->FormModel->get_all_forms_p($postData_);
		$this->load->view('header');
		$this->load->view('sidebar', ['customData' => $customData]);
		$this->load->view('menu',$menu_result);
		$this->load->view('user/manage', $result);
		$this->load->view('footer');
	}

	/**
	 * Save the "Multiple Transact" checkbox state for one contributor from the
	 * Manage User > Contributors tab. Keeps a single row per user_id: 1 when the
	 * box is checked, 0 when unchecked. Inserts on the first toggle, updates after.
	 */
	public function save_multiple_transact(){
		date_default_timezone_set("UTC");

		$result = array(
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash(),
			'status'   => 0
		);

		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Your session has expired. Please login and try again.';
			echo json_encode($result);
			exit();
		}

		$user_id = $this->input->post('user_id');
		$value   = $this->input->post('value') == 1 ? 1 : 0;

		if(!$user_id || !ctype_digit((string)$user_id)) {
			$result['msg'] = 'Invalid contributor. Please refresh the page and try again.';
			echo json_encode($result);
			exit();
		}

		// The box is only shown against contributors, keep it that way for a crafted post
		$contributorDetails = $this->db->select('user_id, first_name, last_name')
									   ->where('user_id', $user_id)->where('role_id', 8)
									   ->get('tbl_users')->row_array();
		if(empty($contributorDetails)) {
			$result['msg'] = 'Invalid contributor. Please refresh the page and try again.';
			echo json_encode($result);
			exit();
		}

		if(!$this->db->table_exists('tbl_contributor_flags')) {
			$result['msg'] = 'The multiple transact table is not set up yet.';
			echo json_encode($result);
			exit();
		}

		$login_id = $this->session->userdata('login_id');
		$now = date('Y-m-d H:i:s');

		$existing = $this->db->where('user_id', $user_id)
							 ->get('tbl_contributor_flags')->row_array();

		if(!empty($existing)) {
			$this->db->where('user_id', $user_id)->update('tbl_contributor_flags', array(
				'is_multiple_transact' => $value,
				'updated_by'   => $login_id,
				'updated_date' => $now
			));
		} else {
			$this->db->insert('tbl_contributor_flags', array(
				'user_id' => $user_id,
				'is_multiple_transact' => $value,
				'added_by'   => $login_id,
				'added_date' => $now
			));
		}

		$this->notify_contributor_flag_change($user_id, $contributorDetails, 'Multiple Transact', $value);

		$result['status'] = 1;
		$result['value']  = $value;
		$result['msg'] = $value ? 'Marked for multiple transact.' : 'Removed from multiple transact.';
		echo json_encode($result);
		exit();
	}

	/**
	 * Save the "Multiple Submit" checkbox state for one contributor from the
	 * Manage User > Contributors tab. Shares tbl_contributor_flags (one
	 * row per user_id) with the "Multiple Transact" flag, just a different column.
	 */
	public function save_multiple_submit(){
		date_default_timezone_set("UTC");

		$result = array(
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash(),
			'status'   => 0
		);

		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Your session has expired. Please login and try again.';
			echo json_encode($result);
			exit();
		}

		$user_id = $this->input->post('user_id');
		$value   = $this->input->post('value') == 1 ? 1 : 0;

		if(!$user_id || !ctype_digit((string)$user_id)) {
			$result['msg'] = 'Invalid contributor. Please refresh the page and try again.';
			echo json_encode($result);
			exit();
		}

		// The box is only shown against contributors, keep it that way for a crafted post
		$contributorDetails = $this->db->select('user_id, first_name, last_name')
									   ->where('user_id', $user_id)->where('role_id', 8)
									   ->get('tbl_users')->row_array();
		if(empty($contributorDetails)) {
			$result['msg'] = 'Invalid contributor. Please refresh the page and try again.';
			echo json_encode($result);
			exit();
		}

		if(!$this->db->table_exists('tbl_contributor_flags') ||
		   !$this->db->field_exists('is_multiple_submit', 'tbl_contributor_flags')) {
			$result['msg'] = 'The multiple submit column is not set up yet.';
			echo json_encode($result);
			exit();
		}

		$login_id = $this->session->userdata('login_id');
		$now = date('Y-m-d H:i:s');

		$existing = $this->db->where('user_id', $user_id)
							 ->get('tbl_contributor_flags')->row_array();

		if(!empty($existing)) {
			$this->db->where('user_id', $user_id)->update('tbl_contributor_flags', array(
				'is_multiple_submit' => $value,
				'updated_by'   => $login_id,
				'updated_date' => $now
			));
		} else {
			$this->db->insert('tbl_contributor_flags', array(
				'user_id' => $user_id,
				'is_multiple_submit' => $value,
				'added_by'   => $login_id,
				'added_date' => $now
			));
		}

		$this->notify_contributor_flag_change($user_id, $contributorDetails, 'Multiple Submit', $value);

		$result['status'] = 1;
		$result['value']  = $value;
		$result['msg'] = $value ? 'Marked for multiple submit.' : 'Removed from multiple submit.';
		echo json_encode($result);
		exit();
	}

	function get_user_data(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}
		// $user_ids = $this->input->post('user_ids');
		$roles = $this->input->post('roles');
		$roles_array = array();
		$roles_array[0]=$roles;
		$result = array();
		// print_r($this->db->last_query());exit();
		// print_r($data);exit();
		$this->load->model('User_model');
		
		// $contributers = $this->User_model->all_users_without_status(array(), array(8));
		$contributers = $this->User_model->all_users_without_status(array(), array());
		$result['contributers'] = $contributers;

		$result['status'] = 1;

		echo json_encode($result);
		exit();

	}

	public function manage_respondent(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}

		//user data for profile info
		$this->load->model('Dynamicmenu_model');
		$profile_details = $this->Dynamicmenu_model->user_data();
		$menu_result = array('profile_details' => $profile_details);
		
		$result = array();

		$user_id = $this->uri->segment(3);
		$result['user_id'] = ($user_id && strlen($user_id) > 0) ? $user_id : null;
		
		$this->load->model('User_model');
		$all_users = $this->User_model->all_users(($user_id ? array($user_id) : array()), array(8));
		$result['contributers'] = $all_users;

		$tasks = $this->db->where('status', 1)->get('form')->result_array();
		$result['tasks'] = $tasks;

        $postData_ = array(
            "page_no" => 1,
            "status" => 1,
            "record_per_page" => 100,
            "is_pagination" => false
        );
        $customData = $this->FormModel->get_all_forms_p($postData_);
		$this->load->view('header');
		$this->load->view('sidebar', ['customData' => $customData]);
		$this->load->view('menu',$menu_result);
		$this->load->view('user/manage_respondent', $result);
		$this->load->view('footer');
	}
	public function get_assigned_location(){
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);
		
		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}

		if(!$this->input->post('contributer') || $this->input->post('contributer') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}
		if(!$this->input->post('loc_type') || $this->input->post('loc_type') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}

		$loc_type = $this->input->post('loc_type');
		$contributer = $this->input->post('contributer');

		// Get contributer's current location
		if($loc_type == 'uai') {
			if($this->input->post('uai') && $this->input->post('uai') != '') {
				$uai = $this->input->post('uai');
				
				$this->db->distinct()->select('ls.sub_loc_id AS id, ls.location_name AS name')->from('lkp_sub_location AS ls');
				$this->db->join('tbl_user_unit_location AS tuul', 'tuul.sub_loc_id = ls.sub_loc_id');
				$this->db->where('tuul.user_id', $contributer)->where('tuul.uai_id', $uai)->where('tuul.status', 1);
				$locations = $this->db->where('ls.status', 1)->get()->result_array();
			} else {
				$this->db->distinct()->select('lu.uai_id AS id, lu.uai AS name')->from('lkp_uai AS lu');
				$this->db->join('tbl_user_unit_location AS tuul', 'tuul.uai_id = lu.uai_id');
				$this->db->where('tuul.user_id', $contributer)->where('tuul.status', 1);
				$locations = $this->db->where('lu.status', 1)->get()->result_array();
			}
		} else if($loc_type == 'cluster') {
			$this->db->distinct()->select('lc.cluster_id AS id, lc.name AS name')->from('lkp_cluster AS lc');
			$this->db->join('tbl_user_unit_location AS tuul', 'tuul.cluster_id = lc.cluster_id');
			$this->db->where('tuul.user_id', $contributer)->where('tuul.status', 1);
			$locations = $this->db->where('lc.status', 1)->get()->result_array();
		}

		$result['status'] = 1;
		$result['locations'] = $locations;

		echo json_encode($result);
		exit();
	}
	public function get_assigned_repondent(){
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);
		
		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}

		if(!$this->input->post('contributer') || $this->input->post('contributer') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}
		if(!$this->input->post('loc_type') || $this->input->post('loc_type') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}
		if(!$this->input->post('location') || $this->input->post('location') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}

		$contributer = $this->input->post('contributer');
		$loc_type = $this->input->post('loc_type');
		$location = $this->input->post('location');

		// Get all respondent acc to contributer and location
		$this->db->where(array(
			'status' => 1,
			'added_by' => $contributer
		));
		if($loc_type == 'cluster') $this->db->where('cluster_id', $location);
		else if($loc_type == 'uai') $this->db->where('sub_location_id', $location);
		$respondents = $this->db->get('tbl_respondent_users')->result_array();

		$result['status'] = 1;
		$result['respondents'] = $respondents;

		echo json_encode($result);
		exit();
	}
	public function assign_task_respondent(){
		date_default_timezone_set("UTC");
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);
		
		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}

		$survey = $this->input->post('task');
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');
		$respondents = $this->input->post('respondents');
		if((!isset($survey) || strlen($survey) === 0)
		|| (!isset($start_date) || strlen($start_date) === 0)
		|| (!isset($end_date) || strlen($end_date) === 0)
		|| (!isset($respondents) || count($respondents) === 0)) {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}

		// Get survey details
		$survDetails = $this->db->where('id', $survey)->get('form')->row_array();

		// Get contributer details
		$contriDetails = $this->db->where('user_id', $this->input->post('contributer'))->get('tbl_users')->row_array();
		
		$succResps = array();
		$errorResps = array();

		$insertArray = array();
		foreach ($respondents as $key => $resp) {
			// Get respondent details
			$respDetails = $this->db->where('data_id', $resp)->get('tbl_respondent_users')->row_array();
			
			// Check if repondent is already assigned to this task
			$assignment = $this->db->where(array(
				'status' => 1,
				'survey_id' => $survey,
				'respondent_id' => $resp
			))->get('tbl_survey_assignee');
			if($assignment->num_rows() > 0) {
				array_push($errorResps, ($respDetails['first_name'].' '.$respDetails['last_name']));
			} else {
				array_push($succResps, ($respDetails['first_name'].' '.$respDetails['last_name']));

				array_push($insertArray, array(
					'survey_id' => $survey,
					'user_id' => $this->input->post('contributer'),
					'respondent_id' => $resp,
					'start_date' => $start_date,
					'end_date' => $end_date,
					'cluster_id' => $this->input->post('cluster') && $this->input->post('cluster') != '' ? $this->input->post('cluster') : NULL,
					'uai_id' => $this->input->post('uai') && $this->input->post('uai') != '' ? $this->input->post('uai') : NULL,
					'sub_loc_id' => $this->input->post('sub_loc') && $this->input->post('sub_loc') != '' ? $this->input->post('sub_loc') : NULL,
					'assigned_by' => $this->session->userdata('login_id'),
					'assigned_date' => date('Y-m-d H:i:s'),
					'added_ip_address' => $this->input->ip_address()
				));
			}
		}
		if(count($insertArray) > 0) {
			$this->db->insert_batch('tbl_survey_assignee', $insertArray);
		
			// Send Push to Contributer
			$pushtoken = array();
			// Get user's device tokens to send push
			$this->db->distinct()->select('token');
			$this->db->where('user_id', $this->input->post('contributer'))->where('status', 1);
			$usertoken = $this->db->get('tbl_push_notification')->result_array();
			foreach ($usertoken as $tkey => $utoken) {
				array_push($pushtoken, $utoken['token']);
			}

			define('FIREBASE_API_KEY', 'AAAAU3aENuY:APA91bGj_Jb-rjYNw2QKjAq-aMKCVvvFL-GzwMJwzjVgXq-f07IkWGX8H3r06Ym6n_7bFKleq9o8Qg0nxcilKsLobX-ma8nQIv-S7EVC7x-owiACt2hTQJBC43igp-swHz1_wlnsOxRe');

			if(count($pushtoken) > 0) {
				$msg = array(
					'body'		=> "Dear ".$contriDetails['first_name']." ".$contriDetails['last_name'].",\n
								".$survDetails['title']." has been assigned to you.\n
								Respondent Name(s): ".implode(', ', $succResps)."\n
								Please sync the application and you can see the task in the To Do list.\n
								Kindly reach out to the administrator adminkaznet@ilri.org in case of any further questions or assistance",
					'title'		=> "New task have been assigned to you - ".$survDetails['title'],
					// 'content'	=> json_encode($content),
					'type'		=> "task",
					'vibrate'	=> 1,
					'sound'		=> 1,
				);

				$fields = array(
					'registration_ids' => $pushtoken,
					'priority' => 'high',
					'data' => $msg
				);

				$headers = array(
					'Authorization: key=' . FIREBASE_API_KEY,
					'Content-Type: application/json'
				);
				$ch = curl_init();
				curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
				curl_setopt( $ch,CURLOPT_POST, true );
				curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
				curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
				curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
				curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );

				$chResult = curl_exec($ch );
				curl_close( $ch );
			}
		}

		$result['status'] = 1;
		$msg = '';
		if(count($succResps) > 0) {
			$msg .= 'Task has been successfully assigned to '.implode(', ', $succResps);
		}
		if(count($errorResps) > 0) {
			if(count($errorResps) == count($respondents)) $result['status'] = 0;
			$msg .= 'Unable to assign '.implode(', ', $errorResps).' to the task. Because they are already assigned.';
		}
		$result['msg'] = $msg;

		echo json_encode($result);
		exit();
	}
	
	public function manage_location(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}

		//user data for profile info
		$this->load->model('Dynamicmenu_model');
		$profile_details = $this->Dynamicmenu_model->user_data();
		$menu_result = array('profile_details' => $profile_details);
		
		$result = array();

		$user_id = $this->uri->segment(3);
		$result['user_id'] = ($user_id && strlen($user_id) > 0) ? $user_id : null;
		
		$this->load->model('User_model');
		
		$contributers = $this->User_model->all_users(($user_id ? array($user_id) : array()), array(8));
		$result['contributers'] = $contributers;

		$cluster_admins = $this->User_model->all_users(($user_id ? array($user_id) : array()), array(6));
		$result['cluster_admins'] = $cluster_admins;

		// Get all countries
		$countries = $this->db->where('status', 1)->get('lkp_country')->result_array();
		$result['countries'] = $countries;

		// if user id is not empty get user locations for display if already assign locations
		if($user_id && strlen($user_id) > 0){
			$this->db->distinct()->select('*');
			$this->db->where('user_id',$user_id);
			$locations = $this->db->where('status', 1)->get('tbl_user_unit_location')->result_array();
			$result['locations'] = $locations;
			// echo"<pre>";print_r($locations);echo"</pre>";exit;
		}

        $postData_ = array(
            "page_no" => 1,
            "status" => 1,
            "record_per_page" => 100,
            "is_pagination" => false
        );
        $customData = $this->FormModel->get_all_forms_p($postData_);
		$this->load->view('header');
		$this->load->view('sidebar', ['customData' => $customData]);
		$this->load->view('menu',$menu_result);
		$this->load->view('user/manage_location', $result);
		$this->load->view('footer');
	}

	public function manage_contributer_location(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}

		//user data for profile info
		$this->load->model('Dynamicmenu_model');
		$profile_details = $this->Dynamicmenu_model->user_data();
		$menu_result = array('profile_details' => $profile_details);
		
		$result = array();

		$user_id = $this->uri->segment(3);
		$logged_in_user_id = $this->session->userdata('login_id');
		$result['user_id'] = ($user_id && strlen($user_id) > 0) ? $user_id : null;
		
		$this->load->model('User_model');
		
		$contributers = $this->User_model->all_users(($user_id ? array($user_id) : array()), array(8));
		$result['contributers'] = $contributers;

		// $cluster_admins = $this->User_model->all_users(($user_id ? array($user_id) : array()), array(6));
		// $result['cluster_admins'] = $this->security->xss_clean($cluster_admins);

		// Get all countries
		$countries = $this->db->where('status', 1)->get('lkp_country')->result_array();
		$result['countries'] = $countries;

		// if user id is not empty get user locations for display if already assign 
		$locations = array();
		if($user_id && strlen($user_id) > 0){
			$this->db->distinct()->select('*');
			$this->db->where('user_id',$user_id);
			$locations = $this->db->where('status', 1)->get('tbl_user_unit_location')->result_array();
			$result['locations'] = $locations;
		}else{
			// $this->db->distinct()->select('*');
			// $this->db->where('user_id',$logged_in_user_id);
			// $locations = $this->db->where('status', 1)->get('tbl_user_unit_location')->result_array();
			// $result['locations'] = $this->security->xss_clean($locations);
			$locations = array();
		}

		
        $postData_ = array(
            "page_no" => 1,
            "status" => 1,
            "record_per_page" => 100,
            "is_pagination" => false
        );
        $customData = $this->FormModel->get_all_forms_p($postData_);
		$this->load->view('header');
		$this->load->view('sidebar', ['customData' => $customData]);
		$this->load->view('menu',$menu_result);
		$this->load->view('user/manage_contributer_location', $result);
		$this->load->view('footer');
	}
	public function contributor_replacement(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}

		//user data for profile info
		$this->load->model('Dynamicmenu_model');
		$profile_details = $this->Dynamicmenu_model->user_data();
		$menu_result = array('profile_details' => $profile_details);

		$result = array();

		$user_id = $this->session->userdata('login_id');

		// Only the countries the logged in user is mapped to, product admin sees all
		$this->db->select('lc.*, tul.country_id')->from('lkp_country as lc')->join('tbl_user_unit_location AS tul', 'tul.country_id = lc.country_id');
		if($this->session->userdata('role') != 1){
			$this->db->where('tul.user_id', $user_id);
		}
		$result['lkp_country'] = $this->db->where('lc.status', 1)->group_by('tul.country_id')->get()->result_array();

		$postData_ = array(
			"page_no" => 1,
			"status" => 1,
			"record_per_page" => 100,
			"is_pagination" => false
		);
		$customData = $this->FormModel->get_all_forms_p($postData_);
		$this->load->view('header');
		$this->load->view('sidebar', ['customData' => $customData]);
		$this->load->view('menu',$menu_result);
		$this->load->view('user/contributor_replacement', $result);
		$this->load->view('footer');
	}

	// Surveys whose records are counted as a task done for a household,
	// they hold the household data_id in their respondent_data_id column
	private $household_task_surveys = array(3, 4, 6, 8, 10, 12, 13, 14, 15);

	// Surveys whose records are counted as a task done for a transect pasture,
	// they hold the pasture data_id in their transect_pasture_data_id column
	private $pasture_task_surveys = array(9);

	// Surveys whose records are counted as a task done for a market,
	// they hold the market id in their market_id column
	private $market_task_surveys = array(5, 7, 11);

	// Sub-method of attach_task_count
	// Reads the survey names, a survey without a title falls back to "Survey <id>"
	private function task_survey_names($surveys){
		$this->db->select('id, title');
		$this->db->from('form');
		$this->db->where_in('id', $surveys);
		$titles = $this->db->get()->result_array();

		$names = array();
		foreach($titles as $title) {
			$names[$title['id']] = $title['title'];
		}
		foreach($surveys as $survey_id) {
			if(empty($names[$survey_id])) {
				$names[$survey_id] = 'Survey '.$survey_id;
			}
		}
		return $names;
	}

	// The levels a location mapping is made of, a mapping holds either a uai with a
	// sub location or a cluster, so the levels it does not use stay empty
	private $location_levels = array('country_id', 'uai_id', 'sub_loc_id', 'cluster_id');

	// Sub-method of get_replacement_details and replace_contributor
	// The active location mappings of a contributer
	private function contributer_locations($contributor_id){
		$this->db->select($this->location_levels);
		$this->db->from('tbl_user_unit_location');
		$this->db->where('user_id', $contributor_id);
		$this->db->where('status', 1);

		return $this->db->get()->result_array();
	}

	// Sub-method of get_replacement_details and replace_contributor
	// Limits the query in hand to the rows sitting on any one of the given locations,
	// every level has to match so that a uai mapping never matches a cluster mapping
	private function where_any_location($locations, $alias){
		$this->db->group_start();
		foreach($locations as $key => $location) {
			$key === 0 ? $this->db->group_start() : $this->db->or_group_start();
			foreach($this->location_levels as $level) {
				if($location[$level] === NULL) {
					$this->db->where($alias.'.'.$level.' IS NULL');
				} else {
					$this->db->where($alias.'.'.$level, $location[$level]);
				}
			}
			$this->db->group_end();
		}
		$this->db->group_end();
	}

	/**
	 * Verification status of a survey record, the survey data screen lists these
	 * under its submitted, approved and rejected tabs.
	 */
	private function verification_states($pa_verified_status){
		$states = array(1 => 'submitted', 2 => 'approved', 3 => 'rejected');

		return isset($states[$pa_verified_status]) ? $states[$pa_verified_status] : '';
	}

	private function empty_task_count(){
		return array('task_count' => 0, 'submitted' => 0, 'approved' => 0, 'rejected' => 0);
	}

	// Sub-method of get_replacement_details
	// Adds the number of survey records captured against each record, along with
	// the per survey breakdown that the drilldown popup is built from. Every record
	// is matched to the surveys on $link_column, read from the record's $record_key.
	private function attach_task_count($records, $surveys, $link_column, $contributor_id, $record_key = 'data_id'){
		if(empty($records)) {
			return $records;
		}

		$counts = array();
		$data_ids = array_values(array_unique(array_filter(array_column($records, $record_key))));
		if(!empty($data_ids)) {
			foreach($surveys as $survey_id) {
				$table = 'survey'.$survey_id;
				// Skip a survey that is not deployed on this environment
				if(!$this->db->table_exists($table) || !$this->db->field_exists($link_column, $table)) {
					continue;
				}
				$this->db->select($link_column);
				$this->db->select('pa_verified_status');
				$this->db->select('COUNT(*) AS task_count', FALSE);
				$this->db->from($table);
				$this->db->where_in($link_column, $data_ids);
				$this->db->where('status', 1);
				// Only what this contributer captured. A market in particular is worked by
				// several contributers, so without this the count would carry their records too
				$this->db->where('user_id', $contributor_id);
				$this->db->group_by(array($link_column, 'pa_verified_status'));
				$rows = $this->db->get()->result_array();

				// A record sits in the submitted, approved or rejected tab of the survey
				// data screen depending on its verification status
				foreach($rows as $row) {
					$data_id = $row[$link_column];
					$count = (int)$row['task_count'];

					if(!isset($counts[$data_id][$survey_id])) {
						$counts[$data_id][$survey_id] = $this->empty_task_count();
					}

					$counts[$data_id][$survey_id]['task_count'] += $count;
					$state = $this->verification_states($row['pa_verified_status']);
					if($state !== '') {
						$counts[$data_id][$survey_id][$state] += $count;
					}
				}
			}
		}

		$names = $this->task_survey_names($surveys);
		foreach($records as $key => $record) {
			$data_id = $record[$record_key];
			$survey_counts = isset($counts[$data_id]) ? $counts[$data_id] : array();

			$total = 0;
			$breakdown = array();
			foreach($surveys as $survey_id) {
				if(empty($survey_counts[$survey_id]['task_count'])) {   // Nothing captured for this survey
					continue;
				}
				$total += $survey_counts[$survey_id]['task_count'];
				$breakdown[] = array_merge(
					array(
						'survey_id' => $survey_id,
						'survey_name' => $names[$survey_id]
					),
					$survey_counts[$survey_id]
				);
			}

			$records[$key]['task_total'] = $total;
			$records[$key]['task_breakdown'] = $breakdown;
		}
		return $records;
	}

	/**
	 * Get the household profiles and transect pastures that were added by the
	 * selected contributer, used by the Contributor Replacement screen.
	 */

	public function get_replacement_details(){
		date_default_timezone_set("UTC");
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);

		if($this->session->userdata('login_id') == '') {
			if($_SERVER['REQUEST_METHOD'] === 'POST') {
				$result['status'] = 0;
				$result['session_err'] = 1;
				$result['msg'] = 'Session Expired! Please login again to continue.';

				echo json_encode($result);
				exit();
			} else {
				redirect($baseurl);
			}
		}

		$contributor_id = $this->input->post('contributor_id');
		if(!$contributor_id || $contributor_id == '') {
			$result['status'] = 0;
			$result['msg'] = 'Please select a contributor to get the registered details.';

			echo json_encode($result);
			exit();
		}

		// Household profiles registered by the contributer, both the active and the
		// deleted ones are listed and the status column tells them apart
		$this->db->select('tru.data_id, tru.hhid, tru.mobile_number, tru.added_datetime, tru.status, tru.pa_verified_status');
		$this->db->select("TRIM(CONCAT_WS(' ', tru.first_name, tru.last_name)) AS respondent_name", FALSE);
		$this->db->select('lu.uai AS uai_name, ls.location_name AS sub_location_name, lcl.name AS cluster_name');
		$this->db->from('tbl_respondent_users AS tru');
		$this->db->join('lkp_uai AS lu', 'lu.uai_id = tru.uai_id', 'left');
		$this->db->join('lkp_sub_location AS ls', 'ls.sub_loc_id = tru.sub_location_id', 'left');
		$this->db->join('lkp_cluster AS lcl', 'lcl.cluster_id = tru.cluster_id', 'left');
		$this->db->where('tru.added_by', $contributor_id);
		$this->db->order_by('tru.id', 'DESC');
		$respondents = $this->db->get()->result_array();
		$respondents = $this->attach_task_count($respondents, $this->household_task_surveys, 'respondent_data_id', $contributor_id);

		// Transect pastures registered by the contributer
		$this->db->select('ttp.data_id, ttp.pasture_type, ttp.pasture_name, ttp.pasture_hhid, ttp.added_datetime, ttp.pa_verified_status');
		$this->db->select('lu.uai AS uai_name, ls.location_name AS sub_location_name, lcl.name AS cluster_name');
		$this->db->from('tbl_transect_pastures AS ttp');
		$this->db->join('lkp_uai AS lu', 'lu.uai_id = ttp.uai_id', 'left');
		$this->db->join('lkp_sub_location AS ls', 'ls.sub_loc_id = ttp.sub_location_id', 'left');
		$this->db->join('lkp_cluster AS lcl', 'lcl.cluster_id = ttp.cluster_id', 'left');
		$this->db->where('ttp.added_by', $contributor_id);
		$this->db->where('ttp.status', 1);
		$this->db->order_by('ttp.id', 'DESC');
		$pastures = $this->db->get()->result_array();
		$pastures = $this->attach_task_count($pastures, $this->pasture_task_surveys, 'transect_pasture_data_id', $contributor_id);

		// A market is never registered by the contributer, it reaches them through a task
		// assignment, so the markets they work on are read from their assignments
		$this->db->distinct();
		$this->db->select('sa.market_id, lm.name AS market_name');
		$this->db->from('tbl_survey_assignee AS sa');
		$this->db->join('lkp_market AS lm', 'lm.market_id = sa.market_id', 'left');
		$this->db->where('sa.user_id', $contributor_id);
		$this->db->where('sa.status', 1);
		$this->db->where('sa.market_id IS NOT NULL');
		$this->db->order_by('lm.name', 'ASC');
		$markets = $this->db->get()->result_array();
		$markets = $this->attach_task_count($markets, $this->market_task_surveys, 'market_id', $contributor_id, 'market_id');

		// Location the contributer is mapped to at the moment. A mapping is stored either
		// as a uai with a sub location or as a cluster, always under a country.
		$this->db->distinct();
		$this->db->select('lc.name AS country_name, lu.uai AS uai_name');
		$this->db->select('ls.location_name AS sub_location_name, lcl.name AS cluster_name');
		$this->db->select("CASE WHEN tuul.cluster_id IS NULL THEN 'UAI' ELSE 'Cluster' END AS location_type", FALSE);
		$this->db->from('tbl_user_unit_location AS tuul');
		$this->db->join('lkp_country AS lc', 'lc.country_id = tuul.country_id', 'left');
		$this->db->join('lkp_uai AS lu', 'lu.uai_id = tuul.uai_id', 'left');
		$this->db->join('lkp_sub_location AS ls', 'ls.sub_loc_id = tuul.sub_loc_id', 'left');
		$this->db->join('lkp_cluster AS lcl', 'lcl.cluster_id = tuul.cluster_id', 'left');
		$this->db->where('tuul.user_id', $contributor_id);
		$this->db->where('tuul.status', 1);
		$this->db->order_by('lc.name', 'ASC');
		$locations = $this->db->get()->result_array();

		// Contributers mapped to the very same location, they are the ones the selected
		// contributer can be replaced with.
		$selected_locations = $this->contributer_locations($contributor_id);

		$other_contributors = array();
		if(!empty($selected_locations)) {
			$this->db->distinct();
			$this->db->select('tuul.user_id');
			$this->db->select("TRIM(CONCAT_WS(' ', tu.first_name, tu.last_name)) AS contributor_name", FALSE);
			$this->db->from('tbl_user_unit_location AS tuul');
			$this->db->join('tbl_users AS tu', 'tu.user_id = tuul.user_id');
			$this->db->where('tuul.status', 1);
			$this->db->where('tu.status', 1);
			$this->db->where('tu.role_id', 8);
			// only contributers whose profile has been approved (pa_verified_status = 2)
			$this->db->where('tuul.user_id IN (SELECT user_id FROM tbl_user_profile WHERE pa_verified_status = 2)', NULL, FALSE);
			$this->db->where('tuul.user_id !=', $contributor_id);
			$this->where_any_location($selected_locations, 'tuul');
			$this->db->order_by('contributor_name', 'ASC');
			$other_contributors = $this->db->get()->result_array();
		}

		// Tasks currently assigned to the contributer, expired ones are ignored
		$today = date("Y-m-d");

		// A task is assigned once per respondent, so the same task comes back several
		// times. The respondent is not shown here, distinct collapses those repeats.
		$this->db->distinct();
		$this->db->select('sa.survey_id, sa.start_date, sa.end_date');
		$this->db->select('f.title AS task_name, f.type AS task_type');
		$this->db->select('lc.name AS country_name, lcl.name AS cluster_name');
		$this->db->select('lu.uai AS uai_name, ls.location_name AS sub_location_name, lm.name AS market_name');
		$this->db->from('tbl_survey_assignee AS sa');
		$this->db->join('form AS f', 'f.id = sa.survey_id', 'left');
		$this->db->join('lkp_country AS lc', 'lc.country_id = sa.country_id', 'left');
		$this->db->join('lkp_cluster AS lcl', 'lcl.cluster_id = sa.cluster_id', 'left');
		$this->db->join('lkp_uai AS lu', 'lu.uai_id = sa.uai_id', 'left');
		$this->db->join('lkp_sub_location AS ls', 'ls.sub_loc_id = sa.sub_loc_id', 'left');
		$this->db->join('lkp_market AS lm', 'lm.market_id = sa.market_id', 'left');
		$this->db->where('sa.user_id', $contributor_id);
		$this->db->where('sa.status', 1);
		$this->db->where('sa.start_date <=', $today);
		$this->db->where('sa.end_date >=', $today);
		// ordered by columns that are in the select list, distinct does not allow others
		$this->db->order_by('sa.start_date', 'DESC');
		$this->db->order_by('f.title', 'ASC');
		$tasks = $this->db->get()->result_array();

		$result['status'] = 1;
		$result['locations'] = $locations;
		$result['other_contributors'] = $other_contributors;
		$result['respondents'] = $respondents;
		$result['pastures'] = $pastures;
		$result['markets'] = $markets;
		$result['tasks'] = $tasks;

		echo json_encode($result);
		exit();
	}

	// Sub-method of replace_contributor
	// Hands the rows of one table over to the new contributer and writes a log row for
	// every record it moves. The records are read before the update, once it has run
	// they no longer carry the old contributer and could not be listed any more.
	// $filter, when given, is a closure that adds where clauses to keep the rows of an
	// un-ticked household, market or pasture with the old contributer. It is applied
	// the same way to the read and to the update so both act on the very same rows.
	private function move_contributor_rows($table, $user_column, $pk_column, $batch, $filter = NULL){
		// Skip a table that is not deployed on this environment
		if(!$this->db->table_exists($table) || !$this->db->field_exists($user_column, $table)) {
			return 0;
		}

		// Read once, up front, so the filter never has to run a metadata query while a
		// query is half built
		$fields = $this->db->list_fields($table);
		$has_data_id = in_array('data_id', $fields);

		$this->db->select($pk_column);
		if($has_data_id) {
			$this->db->select('data_id');
		}
		$this->db->from($table);
		$this->db->where($user_column, $batch['old_user_id']);
		if(is_callable($filter)) {
			$filter($this->db, $fields);
		}
		$records = $this->db->get()->result_array();

		if(empty($records)) {
			return 0;
		}

		if($this->db->table_exists('tbl_contributor_replacement_log')) {
			$log_rows = array();
			foreach($records as $record) {
				$log_rows[] = array(
					'batch_id' => $batch['batch_id'],
					'table_name' => $table,
					'record_id' => $record[$pk_column],
					'data_id' => $has_data_id ? $record['data_id'] : NULL,
					'old_user_id' => $batch['old_user_id'],
					'new_user_id' => $batch['new_user_id'],
					'old_deactivated' => $batch['old_deactivated'],
					'moved_by' => $batch['moved_by'],
					'moved_datetime' => $batch['moved_datetime'],
					'ip_address' => $batch['ip_address']
				);
			}
			$this->db->insert_batch('tbl_contributor_replacement_log', $log_rows);
		}

		$this->db->where($user_column, $batch['old_user_id']);
		if(is_callable($filter)) {
			$filter($this->db, $fields);
		}
		$this->db->update($table, array($user_column => $batch['new_user_id']));

		return count($records);
	}

	// Sub-method of replace_contributor
	// Reads the ticked ids the screen sent for one table, "" means the table was shown
	// with nothing ticked, a missing value means the table was not shown at all
	private function replacement_selected_ids($field){
		$raw = $this->input->post($field);
		if(!is_string($raw) || $raw === '') {
			return array();
		}
		$ids = array_map('trim', explode(',', $raw));
		$ids = array_filter($ids, function($value){ return $value !== ''; });

		return array_values(array_unique($ids));
	}

	// Sub-method of replace_contributor
	// The ids of one table that must stay with the old contributer, that is the ids it
	// owns now minus the ticked ones. Empty unless the table was actually shown.
	private function replacement_excluded_ids($owned_ids, $selected_ids, $was_shown){
		if(!$was_shown) {
			return array();
		}
		return array_values(array_diff($owned_ids, $selected_ids));
	}

	// Sub-method of replace_contributor
	// Adds "$column IS NULL OR $column NOT IN (...)" so the rows of an un-ticked record
	// are left behind while rows that carry no such link still move
	private function where_keep_excluded($db, $column, $excluded_ids){
		if(empty($excluded_ids)) {
			return;
		}
		$db->group_start();
		$db->where($column.' IS NULL', NULL, FALSE);
		$db->or_where_not_in($column, $excluded_ids);
		$db->group_end();
	}

	/**
	 * Hand everything a contributer owns over to another contributer of the same
	 * location, and de-activate the old one when that was asked for. The whole move
	 * runs in one transaction, so a failure anywhere leaves the old contributer
	 * untouched and still active.
	 */
	public function replace_contributor(){
		date_default_timezone_set("UTC");
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);

		if($this->session->userdata('login_id') == '') {
			if($_SERVER['REQUEST_METHOD'] === 'POST') {
				$result['status'] = 0;
				$result['session_err'] = 1;
				$result['msg'] = 'Session Expired! Please login again to continue.';

				echo json_encode($result);
				exit();
			} else {
				redirect($baseurl);
			}
		}

		$contributor_id = $this->input->post('contributor_id');
		$replacement_id = $this->input->post('replacement_contributor_id');
		$deactivate = $this->input->post('deactivate_old_contributor') == 1;

		$result['status'] = 0;
		if(!$contributor_id || !$replacement_id) {
			$result['msg'] = 'Please select both the current and the new contributor.';

			echo json_encode($result);
			exit();
		}

		if($contributor_id == $replacement_id) {
			$result['msg'] = 'The new contributor has to be someone other than the current one.';

			echo json_encode($result);
			exit();
		}

		// The new contributer has to be an active, approved contributer, the screen only
		// offers such users but the check is repeated here because the post can say anything
		$replacement = $this->db->where('user_id', $replacement_id)->where('role_id', 8)
								->where('status', 1)
								->where('user_id IN (SELECT user_id FROM tbl_user_profile WHERE pa_verified_status = 2)', NULL, FALSE)
								->get('tbl_users')->row_array();
		if(empty($replacement)) {
			$result['msg'] = 'The selected new contributor is not an active, approved contributor.';

			echo json_encode($result);
			exit();
		}

		// ... and has to sit on one of the locations of the contributer being replaced
		$locations = $this->contributer_locations($contributor_id);
		$shares_location = FALSE;
		if(!empty($locations)) {
			$this->db->from('tbl_user_unit_location AS tuul');
			$this->db->where('tuul.user_id', $replacement_id);
			$this->db->where('tuul.status', 1);
			$this->where_any_location($locations, 'tuul');
			$shares_location = $this->db->count_all_results() > 0;
		}

		if(!$shares_location) {
			$result['msg'] = 'The new contributor is not mapped to the location of the current contributor.';

			echo json_encode($result);
			exit();
		}

		// The screen sends the ticked households, markets and pastures. Anything owned but
		// not ticked has to stay with the old contributer, so it is worked out here and
		// handed to the move as a filter. A table that was not shown sends no total and
		// keeps its old behaviour of moving everything.
		$total_of = function($field){
			$value = $this->input->post($field);
			return is_scalar($value) ? (int)$value : 0;
		};
		$household_shown = $total_of('household_total') > 0;
		$market_shown = $total_of('market_total') > 0;
		$pasture_shown = $total_of('pasture_total') > 0;

		$selected_household_ids = $this->replacement_selected_ids('household_data_ids');
		$selected_market_ids = $this->replacement_selected_ids('market_ids');
		$selected_pasture_ids = $this->replacement_selected_ids('pasture_data_ids');

		// Households the contributer owns now, deleted ones included, the screen lists them
		$owned_household_ids = array_values(array_filter(array_column(
			$this->db->select('data_id')->where('added_by', $contributor_id)->get('tbl_respondent_users')->result_array(),
			'data_id'
		), function($value){ return $value !== NULL && $value !== ''; }));

		$owned_pasture_ids = array_values(array_filter(array_column(
			$this->db->select('data_id')->where('added_by', $contributor_id)->where('status', 1)->get('tbl_transect_pastures')->result_array(),
			'data_id'
		), function($value){ return $value !== NULL && $value !== ''; }));

		$owned_market_ids = array_values(array_filter(array_column(
			$this->db->distinct()->select('market_id')->where('user_id', $contributor_id)
				->where('status', 1)->where('market_id IS NOT NULL', NULL, FALSE)
				->get('tbl_survey_assignee')->result_array(),
			'market_id'
		), function($value){ return $value !== NULL && $value !== ''; }));

		$excluded_household_ids = $this->replacement_excluded_ids($owned_household_ids, $selected_household_ids, $household_shown);
		$excluded_pasture_ids = $this->replacement_excluded_ids($owned_pasture_ids, $selected_pasture_ids, $pasture_shown);
		$excluded_market_ids = $this->replacement_excluded_ids($owned_market_ids, $selected_market_ids, $market_shown);

		// A partial move leaves some records with the old contributer, so it can never
		// also de-activate them
		$is_partial = !empty($excluded_household_ids) || !empty($excluded_pasture_ids) || !empty($excluded_market_ids);
		$deactivate_skipped = FALSE;
		if($is_partial && $deactivate) {
			$deactivate = FALSE;
			$deactivate_skipped = TRUE;
		}

		// Filters that keep the rows of an un-ticked household, market or pasture behind.
		// The same household data_id is used as respondent_data_id in the survey tables
		// and as respondent_id in the assignee table.
		$keep = function($db, $fields, $column, $ids) {
			if(in_array($column, $fields)) {
				$this->where_keep_excluded($db, $column, $ids);
			}
		};

		$filter_respondents = function($db, $fields) use ($keep, $excluded_household_ids){
			$keep($db, $fields, 'data_id', $excluded_household_ids);
		};
		$filter_pastures = function($db, $fields) use ($keep, $excluded_pasture_ids){
			$keep($db, $fields, 'data_id', $excluded_pasture_ids);
		};
		$filter_assignee = function($db, $fields) use ($keep, $excluded_household_ids, $excluded_market_ids){
			$keep($db, $fields, 'respondent_id', $excluded_household_ids);
			$keep($db, $fields, 'market_id', $excluded_market_ids);
		};
		$filter_survey = function($db, $fields) use ($keep, $excluded_household_ids, $excluded_pasture_ids, $excluded_market_ids){
			$keep($db, $fields, 'respondent_data_id', $excluded_household_ids);
			$keep($db, $fields, 'transect_pasture_data_id', $excluded_pasture_ids);
			$keep($db, $fields, 'market_id', $excluded_market_ids);
		};

		// Everything moved in one go shares a batch id, so the log of a single
		// replacement can be read back as one piece
		$batch = array(
			'batch_id' => uniqid('rep', TRUE),
			'old_user_id' => $contributor_id,
			'new_user_id' => $replacement_id,
			// the de-activation happens further down, but it only ever happens on a run
			// that goes through, and a run that does not takes its log rows down with it
			'old_deactivated' => $deactivate ? 1 : 0,
			'moved_by' => $this->session->userdata('login_id'),
			'moved_datetime' => date('Y-m-d H:i:s'),
			'ip_address' => $this->input->ip_address()
		);

		$moved = array();
		$this->db->trans_begin();

		// Households and transect pastures are owned through added_by
		$moved['households'] = $this->move_contributor_rows('tbl_respondent_users', 'added_by', 'id', $batch, $filter_respondents);
		$moved['pastures'] = $this->move_contributor_rows('tbl_transect_pastures', 'added_by', 'id', $batch, $filter_pastures);

		// Assigned tasks, both the running and the expired ones
		$moved['tasks'] = $this->move_contributor_rows('tbl_survey_assignee', 'user_id', 'assignee_id', $batch, $filter_assignee);

		// The captured survey records, one table per live survey
		$moved['records'] = 0;
		$surveys = $this->db->select('id')->where('status', 1)->get('form')->result_array();
		foreach($surveys as $survey) {
			$moved['records'] += $this->move_contributor_rows('survey'.$survey['id'], 'user_id', 'id', $batch, $filter_survey);
		}

		// Only once every move went through is the old contributer taken out of service
		if($deactivate && $this->db->trans_status() !== FALSE) {
			$this->db->where('user_id', $contributor_id)->update('tbl_users', array('status' => 0));
		}

		if($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();

			$result['msg'] = 'Could not move the data to the new contributor, nothing has been changed.';

			echo json_encode($result);
			exit();
		}

		$this->db->trans_commit();

		$result['status'] = 1;
		$result['batch_id'] = $batch['batch_id'];
		$result['moved'] = $moved;
		$result['deactivated'] = $deactivate;
		$result['msg'] = 'Data moved to '.$replacement['first_name'].' '.$replacement['last_name'].'.';
		if($deactivate) {
			$result['msg'] .= ' The old contributor has been de-activated.';
		} elseif($deactivate_skipped) {
			$result['msg'] .= ' The old contributor still holds the records left unticked and has not been de-activated.';
		}

		echo json_encode($result);
		exit();
	}

	public function manage_cluster_location(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}

		//user data for profile info
		$this->load->model('Dynamicmenu_model');
		$profile_details = $this->Dynamicmenu_model->user_data();
		$menu_result = array('profile_details' => $profile_details);
		
		$result = array();

		$user_id='';
		if(($this->uri->segment(3)) != NULL){
			$user_id = $this->uri->segment(3);
		}
		$logged_in_user_id = $this->session->userdata('login_id');
		$result['user_id'] = ($user_id && strlen($user_id) > 0) ? $user_id : null;
		
		$this->load->model('User_model');
		
		// $contributers = $this->User_model->all_users(($user_id ? array($user_id) : array()), array(8));
		// $result['contributers'] = $this->security->xss_clean($contributers);

		$cluster_admins = $this->User_model->all_users(($user_id ? array($user_id) : array()), array(6));
		$result['cluster_admins'] = $cluster_admins;

		// Get all countries
		$countries = $this->db->where('status', 1)->get('lkp_country')->result_array();
		$result['countries'] = $countries;
		
		// if user id is not empty get user locations for display if already assign locations
		if($user_id && strlen($user_id) > 0){
			$this->db->distinct()->select('*');
			$this->db->where('user_id',$user_id);
			$locations = $this->db->where('status', 1)->get('tbl_user_unit_location')->result_array();
			$result['locations'] = $locations;
		}else{
			if($logged_in_user_id==1){
				$this->db->distinct()->select('*');
				$locations = $this->db->where('status', 1)->get('tbl_user_unit_location')->result_array();
				$result['locations'] = $locations;
			}else{
				$this->db->distinct()->select('*');
				$this->db->where('user_id',$logged_in_user_id);
				$locations = $this->db->where('status', 1)->get('tbl_user_unit_location')->result_array();
				$result['locations'] = $locations;
			}		
		}

        $postData_ = array(
            "page_no" => 1,
            "status" => 1,
            "record_per_page" => 100,
            "is_pagination" => false
        );
        $customData = $this->FormModel->get_all_forms_p($postData_);
		$this->load->view('header');
		$this->load->view('sidebar', ['customData' => $customData]);
		$this->load->view('menu',$menu_result);
		$this->load->view('user/manage_cluster_location', $result);
		$this->load->view('footer');
	}

	public function get_location_by_user(){
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);
		
		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}
		$user_id = $this->input->post('user_id');
		$this->db->distinct()->select('*');
		$this->db->where('user_id',$user_id);
		$locations = $this->db->where('status', 1)->get('tbl_user_unit_location')->result_array();
		$unique_uai_id = array();
		$unique_sub_loc_id = array();
		$unique_cluster_id = array();
		$unique_country_id = array();
		if(isset($locations)){
			$unique_uai_id = array_unique(array_column($locations, 'uai_id'));
			$unique_sub_loc_id = array_unique(array_column($locations, 'sub_loc_id'));
			$unique_cluster_id = array_unique(array_column($locations, 'cluster_id'));
			$unique_country_id = array_unique(array_column($locations, 'country_id'));
		}
		$result['country'] = $unique_country_id;
		$result['uais'] = $unique_uai_id;
		$result['sub_locs'] = $unique_sub_loc_id;
		$result['clusters'] = $unique_cluster_id;

		//fetch user country
		$usercountryinfo = $this->db->select('country_id')->where('user_id', $user_id)->get('tbl_users')->row_array();

		// Get all countries
		if($usercountryinfo['country_id']){
			$this->db->where('country_id', $usercountryinfo['country_id']);
		}
		$countries = $this->db->where('status', 1)->get('lkp_country')->result_array();
		$result['countries'] = $countries;
		// Get all uais
		if(!empty($unique_country_id)){
			$this->db->where_in('country_id', $unique_country_id);
		}
		$uai_list = $this->db->where('status', 1)->get('lkp_uai')->result_array();
		$result['uai_list'] = $uai_list;
		// Get all sub_location
		if(!empty($unique_country_id)){
			$this->db->where_in('country_id', $unique_country_id);
		}
		$sub_loc_list = $this->db->where('status', 1)->get('lkp_sub_location')->result_array();
		$result['sub_loc_list'] = $sub_loc_list;
		// Get all uais
		if(!empty($unique_country_id)){
			$this->db->where_in('country_id', $unique_country_id);
		}
		$cluster_list = $this->db->where('status', 1)->get('lkp_cluster')->result_array();
		$result['cluster_list'] = $cluster_list;

		echo json_encode($result);
		exit();
	}

	public function get_user_role(){
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);
		
		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}

		if(!$this->input->post('contributer') || $this->input->post('contributer') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}

		$contributer = $this->input->post('contributer');

		// Get user role
		$userDetails = $this->db->where('user_id', $contributer)->get('tbl_users');
		if($userDetails->num_rows() === 0) {
			$result['status'] = 0;
			$result['msg'] = 'Unable to get user details. Please refresh the page and try again.';
		} else {
			$userDetails = $userDetails->row_array();
			
			$result['status'] = 1;
			$result['role'] = $userDetails['role_id'];
		}

		echo json_encode($result);
		exit();
	}
	public function get_location_for_mapping(){
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);
		
		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}

		if(!$this->input->post('loc_type') || $this->input->post('loc_type') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}
		if(!$this->input->post('country') || $this->input->post('country') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}
		if(!$this->input->post('contributer') || $this->input->post('contributer') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}

		$loc_type = $this->input->post('loc_type');
		$country = $this->input->post('country');
		$contributer = $this->input->post('contributer');

		$assigned = array(
			'clusters' => array(),
			'sub_locs' => array()
		);
		// Get contributer's current location
		if($loc_type == 'uai') {
			$this->db->distinct()->select('sub_loc_id')->from('tbl_user_unit_location');
			$this->db->where('user_id', $contributer)->where('country_id', $country);
			$this->db->where('sub_loc_id IS NOT NULL')->where('status', 1);
			$sub_locs = $this->db->get()->result_array();
			foreach ($sub_locs as $key => $loc) {
				array_push($assigned['sub_locs'], $loc['sub_loc_id']);
			}
		} else if($loc_type == 'cluster') {
			$this->db->distinct()->select('cluster_id')->from('tbl_user_unit_location');
			$this->db->where('user_id', $contributer)->where('country_id', $country);
			$this->db->where('cluster_id IS NOT NULL')->where('status', 1);
			$clusters = $this->db->get()->result_array();
			foreach ($clusters as $key => $loc) {
				array_push($assigned['clusters'], $loc['cluster_id']);
			}
		}

		// Get all clusters
		$clusters = $this->db->where('country_id', $country)->where('status', 1)->get('lkp_cluster')->result_array();
		// Get all uais
		$uais = $this->db->where('country_id', $country)->where('status', 1)->get('lkp_uai')->result_array();
		for ($uaiIndex=0; $uaiIndex < count($uais); $uaiIndex++) { 
			$uai = $uais[$uaiIndex];

			// Get all sub_location
			$slocs = $this->db->where('uai_id', $uai['uai_id'])->where('status', 1)->get('lkp_sub_location')->result_array();
			$uais[$uaiIndex]['sub_locs'] = $slocs;
		}

		$result['status'] = 1;
		$result['uais'] = $uais;
		$result['clusters'] = $clusters;
		$result['assigned'] = $assigned;

		echo json_encode($result);
		exit();
	}
	public function get_location_for_cluster(){
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);
		
		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}

		if(!$this->input->post('contributer') || $this->input->post('contributer') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}

		// $loc_type = $this->input->post('loc_type');
		$country = $this->input->post('country');
		$contributer = $this->input->post('contributer');

		$assigned = array(
			'clusters' => array(),
			'sub_locs' => array()
		);
		// Get contributer's current location
		// if($loc_type == 'uai') {
			$this->db->distinct()->select('sub_loc_id')->from('tbl_user_unit_location');
			$this->db->where('user_id', $contributer)->where('country_id', $country);
			$this->db->where('sub_loc_id IS NOT NULL')->where('status', 1);
			$sub_locs = $this->db->get()->result_array();
			foreach ($sub_locs as $key => $loc) {
				array_push($assigned['sub_locs'], $loc['sub_loc_id']);
			}
		// } else if($loc_type == 'cluster') {
			$this->db->distinct()->select('cluster_id')->from('tbl_user_unit_location');
			$this->db->where('user_id', $contributer)->where('country_id', $country);
			$this->db->where('cluster_id IS NOT NULL')->where('status', 1);
			$clusters = $this->db->get()->result_array();
			foreach ($clusters as $key => $loc) {
				array_push($assigned['clusters'], $loc['cluster_id']);
			}
		// }

		// Get all clusters
		$clusters = $this->db->where('country_id', $country)->where('status', 1)->get('lkp_cluster')->result_array();
		// Get all uais
		$uais = $this->db->where('country_id', $country)->where('status', 1)->get('lkp_uai')->result_array();
		for ($uaiIndex=0; $uaiIndex < count($uais); $uaiIndex++) { 
			$uai = $uais[$uaiIndex];

			// Get all sub_location
			$slocs = $this->db->where('uai_id', $uai['uai_id'])->where('status', 1)->get('lkp_sub_location')->result_array();
			$uais[$uaiIndex]['sub_locs'] = $slocs;
		}

		$result['status'] = 1;
		$result['uais'] = $uais;
		$result['clusters'] = $clusters;
		$result['assigned'] = $assigned;

		echo json_encode($result);
		exit();
	}
	public function get_location_by_country(){
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);
		
		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}
		if(!$this->input->post('country') || $this->input->post('country') == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}
		

		$loc_type = $this->input->post('loc_type');
		$country = $this->input->post('country');
		// $contributer = $this->input->post('contributer');

		// Get all clusters
		$clusters = $this->db->where('country_id', $country)->where('status', 1)->get('lkp_cluster')->result_array();
		// Get all uais
		$uais = $this->db->where('country_id', $country)->where('status', 1)->get('lkp_uai')->result_array();
		// Get all sub_location
		$slocs = $this->db->where('country_id', $country)->where('status', 1)->get('lkp_sub_location')->result_array();

		$result['status'] = 1;
		$result['uais'] = $uais;
		$result['clusters'] = $clusters;
		$result['slocs'] = $slocs;

		echo json_encode($result);
		exit();
	}

	public function getSubLocationByUai(){
		$uai_id = $this->input->post('uai_id');
		$options = '';
		$options .= '<option value="">Select Sub Location </option>';
		if(!empty($uai_id)){
			$sub_locations = $this->db->where('uai_id', $uai_id)->where('status', 1)->get('lkp_sub_location')->result_array();
			if(!empty($sub_locations)){
				$columns = array_column($sub_locations, "location_name");
				array_multisort($columns, SORT_ASC, $sub_locations);
				foreach ($sub_locations as $key => $uvalue) {
					$options .= '<option value="'.$uvalue['sub_loc_id'].'">'.$uvalue['location_name'].'</option>';
				}
			}
			
		}
		echo $options;
		die();
	}

	/**
	 * Copy the locations currently mapped to a contributer into the history table
	 * before they are removed, so that the old assignments can be displayed for reference.
	 */
	private function archive_contributer_locations($user_id, $country_id){
		if(!$this->db->table_exists('tbl_user_unit_location_history')) {
			return;
		}

		$this->db->where('user_id', $user_id)->where('country_id', $country_id);
		$this->db->group_start()->where('sub_loc_id IS NOT NULL')->or_where('cluster_id IS NOT NULL')->group_end();
		$oldLocations = $this->db->get('tbl_user_unit_location')->result_array();

		if(count($oldLocations) === 0) {
			return;
		}

		$historyInsertArray = array();
		foreach ($oldLocations as $key => $location) {
			array_push($historyInsertArray, array(
				'user_id' => $location['user_id'],
				'country_id' => $location['country_id'],
				'uai_id' => $location['uai_id'],
				'sub_loc_id' => $location['sub_loc_id'],
				'cluster_id' => $location['cluster_id'],
				'assigned_by' => $location['added_by'],
				'assigned_datetime' => $location['added_datetime'],
				'deactivated_by' => $this->session->userdata('login_id'),
				'deactivated_datetime' => date('Y-m-d H:i:s'),
				'ip_address' => $this->input->ip_address(),
				'status' => 0
			));
		}

		$this->db->insert_batch('tbl_user_unit_location_history', $historyInsertArray);
	}

	/**
	 * Get the de-activated (previously assigned) locations of a contributer.
	 */
	public function get_inactive_locations(){
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);

		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}

		$user_id = $this->input->post('user_id');
		if(!$user_id || $user_id == '') {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}

		$result['status'] = 1;
		$result['locations'] = array();

		// The history table is created by uploads/db/tbl_user_unit_location_history.sql
		if(!$this->db->table_exists('tbl_user_unit_location_history')) {
			echo json_encode($result);
			exit();
		}

		$this->db->select('huul.history_id, huul.assigned_datetime, huul.deactivated_datetime');
		$this->db->select('lc.name AS country_name, lu.uai AS uai_name, ls.location_name AS sub_location_name, lcl.name AS cluster_name');
		$this->db->select('tu.username AS deactivated_by');
		$this->db->from('tbl_user_unit_location_history AS huul');
		$this->db->join('lkp_country AS lc', 'lc.country_id = huul.country_id', 'left');
		$this->db->join('lkp_uai AS lu', 'lu.uai_id = huul.uai_id', 'left');
		$this->db->join('lkp_sub_location AS ls', 'ls.sub_loc_id = huul.sub_loc_id', 'left');
		$this->db->join('lkp_cluster AS lcl', 'lcl.cluster_id = huul.cluster_id', 'left');
		$this->db->join('tbl_users AS tu', 'tu.user_id = huul.deactivated_by', 'left');
		$this->db->where('huul.user_id', $user_id);
		$this->db->order_by('huul.deactivated_datetime', 'DESC')->order_by('huul.history_id', 'DESC');
		$result['locations'] = $this->db->get()->result_array();

		echo json_encode($result);
		exit();
	}

	public function map_contributer_location(){
		try{
			date_default_timezone_set("UTC");
			$baseurl = base_url();
			$result = array(
				'csrfHash' => $this->security->get_csrf_hash(),
				'csrfName' => $this->security->get_csrf_token_name()
			);
			
			if($this->session->userdata('login_id') == '') {
				$result['session_err'] = 1;
				$result['msg'] = 'Session Expired! Please login again to continue.';

				echo json_encode($result);
				exit();
			}

			$loc_type = $this->input->post('loc_type');
			$country = $this->input->post('country');
			$contributer = $this->input->post('contributer');
			$uai = $this->input->post('uai');
			$sub_loc_id = $this->input->post('sub_loc');
			$cluster = $this->input->post('cluster');
			// $locatios = $this->input->post('location');
			if(!empty($uai)){
				if((!$uai)) {
					$result['status'] = 0;
					$result['msg'] = 'Please select some Uai location.';
		
					echo json_encode($result);
					exit();
				}
			}
			if(!empty($cluster)){
				// echo json_encode($cluster);
				// exit();
				if(!$cluster){
					$result['status'] = 0;
					$result['msg'] = 'Please select cluster.';
		
					echo json_encode($result);
					exit();
				}
			}
			// Archive the currently mapped locations before they get replaced, so the
			// previous assignments stay available as reference history
			if($loc_type == 'uai' || $loc_type == 'cluster') {
				$this->archive_contributer_locations($contributer, $country);
			}

			// Delete all previously assigned locations
			if($loc_type == 'uai') {
				$this->db->where('user_id', $contributer)->where('country_id', $country);
				$this->db->where('sub_loc_id IS NOT NULL')->delete('tbl_user_unit_location');

				$this->db->where('user_id', $contributer)->where('country_id', $country);
				$this->db->where('cluster_id IS NOT NULL')->delete('tbl_user_unit_location');
			} else if($loc_type == 'cluster') {

				$this->db->where('user_id', $contributer)->where('country_id', $country);
				$this->db->where('cluster_id IS NOT NULL')->delete('tbl_user_unit_location');

				$this->db->where('user_id', $contributer)->where('country_id', $country);
				$this->db->where('sub_loc_id IS NOT NULL')->delete('tbl_user_unit_location');
			}

			$locInsertArray = array();
			$locNamesArray = array();
			// foreach ($locatios as $key => $loc) {
				// Insert new location
				if($loc_type == 'uai') {
					// Get uai id of sub location
					// $locDetail = $this->db->where('sub_loc_id', $loc)->where('status', 1)->get('lkp_sub_location')->row_array();
					// Get uai name
					$uaiDetail = $this->db->where('uai_id', $uai)->get('lkp_uai')->row_array();
					array_push($locNamesArray, $uaiDetail['uai']);

					array_push($locInsertArray, array(
						'user_id' => $contributer,
						'country_id' => $country,
						'uai_id' => $uai,
						'sub_loc_id' => $sub_loc_id,
						'added_by' => $this->session->userdata('login_id'),
						'added_datetime' => date('Y-m-d H:i:s'),
						'ip_address' => $this->input->ip_address()
					));
				} else if($loc_type == 'cluster') {
					// print_r("test");exit();
					// Get cluster name
					$clusterDetail = $this->db->where('cluster_id', $cluster)->get('lkp_cluster')->row_array();
					array_push($locNamesArray, $clusterDetail['name']);
					
					array_push($locInsertArray, array(
						'user_id' => $contributer,
						'country_id' => $country,
						'cluster_id' => $cluster,
						'added_by' => $this->session->userdata('login_id'),
						'added_datetime' => date('Y-m-d H:i:s'),
						'ip_address' => $this->input->ip_address()
					));
				}
			// }
			if(count($locNamesArray) > 0) {
				$this->db->insert_batch('tbl_user_unit_location', $locInsertArray);

				// Send Push to Contributer
				$pushtoken = array();
				// Get user's device tokens to send push
				$this->db->distinct()->select('token');
				$this->db->where('user_id', $this->input->post('contributer'))->where('status', 1);
				$usertoken = $this->db->get('tbl_push_notification')->result_array();
				foreach ($usertoken as $tkey => $utoken) {
					array_push($pushtoken, $utoken['token']);
				}

				// Get contributer details
				$contriDetails = $this->db->where('user_id', $contributer)->get('tbl_users')->row_array();

				define('FIREBASE_API_KEY', 'AAAAU3aENuY:APA91bGj_Jb-rjYNw2QKjAq-aMKCVvvFL-GzwMJwzjVgXq-f07IkWGX8H3r06Ym6n_7bFKleq9o8Qg0nxcilKsLobX-ma8nQIv-S7EVC7x-owiACt2hTQJBC43igp-swHz1_wlnsOxRe');

				if(count($pushtoken) > 0) {
					$msg = array(
						'body'		=> "Dear ".$contriDetails['first_name']." ".$contriDetails['last_name'].",\n
									".implode(', ', $locNamesArray)." has been mapped to your account by the Administrator. Please sync the application and you can submit the data for the new location(s).\n
									Kindly reach out to the administrator adminkaznet@ilri.org in case of any further questions or assistance",
						'title'		=> "Location ".implode(', ', $locNamesArray)." have been assigned to you.",
						// 'content'	=> json_encode($content),
						'type'		=> "general",
						'vibrate'	=> 1,
						'sound'		=> 1,
					);

					$fields = array(
						'registration_ids' => $pushtoken,
						'priority' => 'high',
						'data' => $msg
					);

					$headers = array(
						'Authorization: key=' . FIREBASE_API_KEY,
						'Content-Type: application/json'
					);
					$ch = curl_init();
					if ($ch === false) {
						die('Failed to initialize cURL');
					}
					curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
					curl_setopt( $ch,CURLOPT_POST, true );
					curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
					curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
					curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
					curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );

					$chResult = curl_exec($ch );
					curl_close( $ch );
				}
			}

			$result['status'] = 1;
			$result['msg'] = 'Location assigned successfully.';

			echo json_encode($result);
			exit();
		}catch (Exception $e) {
			// Handle the exception
			echo 'Caught exception: ',  $e->getMessage(), "\n";
		}
	}
	public function map_cluster_location(){
		date_default_timezone_set("UTC");
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);
		
		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}

		// $loc_type = $this->input->post('loc_type');
		$country = $this->input->post('country');
		$contributer = $this->input->post('contributer');
		$cluster_location = $this->input->post('cluster_location');
		$uai_location = $this->input->post('uai_location');

		$uailocInsertArray = array();
		$locInsertArray = array();
		$locNamesArray = array();
		if(!empty($cluster_location)){
			if(!$cluster_location || count($cluster_location) == 0) {
				$result['status'] = 0;
				$result['msg'] = 'Please select some cluster.';
	
				echo json_encode($result);
				exit();
			}
			
			// Delete all previously assigned locations
			$this->db->where('user_id', $contributer)->where('country_id', $country);
			$this->db->where('cluster_id IS NOT NULL')->delete('tbl_user_unit_location');

			foreach($cluster_location as $key => $loc){
				// Get cluster name
				$clusterDetail = $this->db->where('cluster_id', $loc)->get('lkp_cluster')->row_array();
				array_push($locNamesArray, $clusterDetail['name']);
				
				array_push($locInsertArray, array(
					'user_id' => $contributer,
					'country_id' => $country,
					'cluster_id' => $loc,
					'added_by' => $this->session->userdata('login_id'),
					'added_datetime' => date('Y-m-d H:i:s'),
					'ip_address' => $this->input->ip_address()
				));
			}
			$this->db->insert_batch('tbl_user_unit_location', $locInsertArray);
		}
			
		
		if(!empty($uai_location)){
			if(!$uai_location || count($uai_location) == 0) {
				$result['status'] = 0;
				$result['msg'] = 'Please select some uai.';
	
				echo json_encode($result);
				exit();
			}
			// Delete all previously assigned locations
			$this->db->where('user_id', $contributer)->where('country_id', $country);
			$this->db->where('sub_loc_id IS NOT NULL')->delete('tbl_user_unit_location');
			
			foreach ($uai_location as $key => $loc) {
				// Insert new UAI location
				// Get uai id of sub location
				$locDetail = $this->db->where('sub_loc_id', $loc)->where('status', 1)->get('lkp_sub_location')->row_array();
				// Get uai name
				$uaiDetail = $this->db->where('uai_id', $locDetail['uai_id'])->get('lkp_uai')->row_array();
				array_push($locNamesArray, $uaiDetail['uai']);

				array_push($uailocInsertArray, array(
					'user_id' => $contributer,
					'country_id' => $country,
					'uai_id' => $locDetail['uai_id'],
					'sub_loc_id' => $loc,
					'added_by' => $this->session->userdata('login_id'),
					'added_datetime' => date('Y-m-d H:i:s'),
					'ip_address' => $this->input->ip_address()
				));
			}
			$this->db->insert_batch('tbl_user_unit_location', $uailocInsertArray);
		}
		
		if(count($locNamesArray) > 0) {
			// Send Push to Contributer
			$pushtoken = array();
			// Get user's device tokens to send push
			$this->db->distinct()->select('token');
			$this->db->where('user_id', $this->input->post('contributer'))->where('status', 1);
			$usertoken = $this->db->get('tbl_push_notification')->result_array();
			foreach ($usertoken as $tkey => $utoken) {
				array_push($pushtoken, $utoken['token']);
			}

			// Get contributer details
			$contriDetails = $this->db->where('user_id', $contributer)->get('tbl_users')->row_array();

			define('FIREBASE_API_KEY', 'AAAAU3aENuY:APA91bGj_Jb-rjYNw2QKjAq-aMKCVvvFL-GzwMJwzjVgXq-f07IkWGX8H3r06Ym6n_7bFKleq9o8Qg0nxcilKsLobX-ma8nQIv-S7EVC7x-owiACt2hTQJBC43igp-swHz1_wlnsOxRe');

			if(count($pushtoken) > 0) {
				$msg = array(
					'body'		=> "Dear ".$contriDetails['first_name']." ".$contriDetails['last_name'].",\n
								".implode(', ', $locNamesArray)." has been mapped to your account by the Administrator. Please sync the application and you can submit the data for the new location(s).\n
								Kindly reach out to the administrator adminkaznet@ilri.org in case of any further questions or assistance",
					'title'		=> "Location ".implode(', ', $locNamesArray)." have been assigned to you.",
					// 'content'	=> json_encode($content),
					'type'		=> "general",
					'vibrate'	=> 1,
					'sound'		=> 1,
				);

				$fields = array(
					'registration_ids' => $pushtoken,
					'priority' => 'high',
					'data' => $msg
				);

				$headers = array(
					'Authorization: key=' . FIREBASE_API_KEY,
					'Content-Type: application/json'
				);
				$ch = curl_init();
				curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
				curl_setopt( $ch,CURLOPT_POST, true );
				curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
				curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
				curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
				curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );

				$chResult = curl_exec($ch );
				curl_close( $ch );
			}

			$result['status'] = 1;
			$result['msg'] = 'Location assigned successfully.';
		}
		echo json_encode($result);
		exit();
	}


	public function map(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}

		// $this->load->model('Dynamicmenu_model');
		// $main_menu = $this->Dynamicmenu_model->menu_details();
		// $main_menu = $this->security->xss_clean($main_menu);
		// $header_result = array('main_menu' => $main_menu);
		
		$result = array();
		
		$this->load->model('User_model');
		$all_users = $this->User_model->all_users();
		$result['users'] = $all_users;

		$this->load->model('Helper_model');
		$all_units = $this->Helper_model->all_units();
		$result['units'] = $all_units;

		
        $postData_ = array(
            "page_no" => 1,
            "status" => 1,
            "record_per_page" => 100,
            "is_pagination" => false
        );
        $customData = $this->FormModel->get_all_forms_p($postData_);
		$this->load->view('header');
		$this->load->view('sidebar', ['customData' => $customData]);
		$this->load->view('user/map', $result);
		$this->load->view('footer');
	}
	
	public function get_user_locations_old(){
		$baseurl = base_url();
		$result = array(
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);
		
		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}

		// if(!$this->input->post('agency') || !$this->input->post('user_id')) {
		if(!$this->input->post('user_id')) {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}

		$agency = $this->input->post('agency');
		$user_id = $this->input->post('user_id');
		// if(strlen($agency) == 0 || strlen($user_id) == 0) {
		if(strlen($user_id) == 0) {
			$result['status'] = 0;
			$result['msg'] = 'Invalid request. Please refresh the page and try again.';

			echo json_encode($result);
			exit();
		}

		$result['status'] = 1;
		ini_set('memory_limit', '-1');

		// Get all locations
		$this->load->model('Helper_model');
		$states = $this->Helper_model->all_states();
		// $districts = $this->Helper_model->all_districts();
		// $tehsils = $this->Helper_model->all_tehsils();
		// $blocks = $this->Helper_model->all_blocks();
		// $gps = $this->Helper_model->all_gps();
		// $villages = $this->Helper_model->all_villages();
		foreach ($states as $skey => $state) {
			$districts = $this->Helper_model->all_districts($state['state_id']);
			
			foreach ($districts as $dkey => $dist) {
				$tehsils = $this->Helper_model->all_tehsils($dist['district_id']);

				foreach ($tehsils as $tkey => $tehsil) {
					$blocks = $this->Helper_model->all_blocks($tehsil['tehsil_id']);

					// foreach ($blocks as $bkey => $block) {
					// 	$gps = $this->Helper_model->all_gps($block['block_id']);

					// 	foreach ($gps as $gkey => $gp) {
					// 		$villages = $this->Helper_model->all_villages($gp['grampanchayat_id']);
							
					// 		$gps[$gkey]['villages'] = $villages;
					// 	}
						
					// 	$blocks[$bkey]['gps'] = $gps;
					// }
					
					$tehsils[$tkey]['blocks'] = $blocks;
				}
				
				$districts[$dkey]['tehsils'] = $tehsils;
			}

			$states[$skey]['districts'] = $districts;
		}
		$result['states'] = $states;
		
		// Get locations assigned to user
		$this->db->select('state_id, district_id, tehsil_id, block_id, grampanchayat_id, village_id');
		$this->db->where('UNIT_ID', $agency)->where('user_id', $user_id);
		$assignedLoc = $this->db->where('status', 1)->get('tbl_user_unit_location');
		if($assignedLoc->num_rows() === 0) { $selectedLoc = array(); }
		else { $selectedLoc = array(
			'states' => array(),
			'districts' => array(),
			'tehsils' => array(),
			'blocks' => array(),
			'gps' => array(),
			'villages' => array()
		); }
		$assignedLoc = $assignedLoc->result_array();
		foreach ($assignedLoc as $key => $loc) {
			if(!in_array($loc['state_id'], $selectedLoc['states'])) array_push($selectedLoc['states'], $loc['state_id']);
			if(!in_array($loc['district_id'], $selectedLoc['districts'])) array_push($selectedLoc['districts'], $loc['district_id']);
			if(!in_array($loc['tehsil_id'], $selectedLoc['tehsils'])) array_push($selectedLoc['tehsils'], $loc['tehsil_id']);
			if(!in_array($loc['block_id'], $selectedLoc['blocks'])) array_push($selectedLoc['blocks'], $loc['block_id']);
			if(!in_array($loc['grampanchayat_id'], $selectedLoc['gps'])) array_push($selectedLoc['gps'], $loc['grampanchayat_id']);
			if(!in_array($loc['village_id'], $selectedLoc['villages'])) array_push($selectedLoc['villages'], $loc['village_id']);
		}
		$result['selectedLoc'] = json_encode($selectedLoc);

		echo json_encode($result);
		exit();
	}

	public function get_user_locations()
	{
		$baseurl = base_url();
		
		if($this->session->userdata('login_id') == '') {
			echo json_encode(array(
				'session_err' => 1,
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'msg' => 'Session Expired! Please login again to continue.'
			));
			exit();
		}

		// if(!$this->input->post('partner_id')) {
		// 	echo json_encode(array(
		// 		'status' => 0,
		// 		'csrfName' => $this->security->get_csrf_token_name(),
		// 		'csrfHash' => $this->security->get_csrf_hash(),
		// 		'msg' => 'Invalid request. Please refresh the page and try again.'
		// 	));
		// 	exit();
		// }
		// $partner_id = $this->input->post('partner_id');
		// if(strlen($partner_id) == 0) {
		// 	echo json_encode(array(
		// 		'status' => 0,
		// 		'csrfName' => $this->security->get_csrf_token_name(),
		// 		'csrfHash' => $this->security->get_csrf_hash(),
		// 		'msg' => 'Invalid request. Please refresh the page and try again.'
		// 	));
		// 	exit();
		// }
		$partner_id=1;
		$user_id = $this->input->post('user_id');
		
		$data = array(
			'partner_id' => $partner_id,
			'user_id' => $user_id
		);
		$this->load->model('Helper_model');
		$user_details = $this->Helper_model->get_user_details($data);
		if(count($user_details) === 0) {
			echo json_encode(array(
				'status' => 2,
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'msg'=>'No location has been assigned to this partner.'
			));
			exit();
		}
		if(!$user_details) {
			echo json_encode(array(
				'status' => 0,
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'msg'=>'Sorry! Please try after sometime.'
			));
			exit();
		}

		$countries = $this->Helper_model->get_partner_locations_nested($data);
		echo json_encode(array(
			'status' => 1,
			'user_details' => $user_details,
			'countries' => $countries,
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash()
		));
		exit();
	}

	public function update_user_mapping(){
		date_default_timezone_set("UTC");
		$baseurl = base_url();
		$result = array(
			'status' => 0,
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);

		if($this->session->userdata('login_id') == '') {
			$result['session_err'] = 1;
			$result['msg'] = 'Session Expired! Please login again to continue.';

			echo json_encode($result);
			exit();
		}

		$user_id = $this->input->post('user');
		// $agency_id = $this->input->post('agency');
		// if(strlen($user_id) == 0 || strlen($agency_id) == 0) {
		// 	$result['status'] = 1;
		// 	$result['form'] = 'Invalid request. Please refresh the page and try again.';

		// 	echo json_encode($result);
		// 	exit();
		// }

		$villages = $this->input->post('villages');
		if(!$villages || count($villages) == 0) {
			$error['villages'] = 'Location selection is mandatory.';
			$error['status'] = 1;
		}

		if($result['status'] == 1) {
			echo json_encode($result);
			exit();
		}

		// Clear previous maaping
		// Location
		$this->db->where('user_id', $user_id);
		$this->db->delete('tbl_user_unit_location');

		// Get all villages inside the block
		// $villages = $this->db->where_in('block_id', $blocks)->where('village_status', 1)->get('lkp_village')->result_array();
		foreach ($villages as $vkey => $village) {
			$location = $this->db->where('village_id', $village)->get('lkp_village')->row_array();
			// Insert new location mappings
			$this->db->insert('tbl_user_unit_location', array(
				'user_id' => $user_id,
				'country_id' => $location['country_id'],
				'state_id' => $location['state_id'],
				'district_id' => $location['district_id'],
				'block_id' => $location['block_id'],
				'village_id' => $location['village_id'],
				'added_by' => $this->session->userdata('login_id'),
				'added_datetime' => date('Y-m-d H:i:s'),
				'ip_address' => $this->input->ip_address()
			));
		}

		$result['updatestatus'] = 1;
		$result['msg'] = 'User mapping comleted successfully.';

		echo json_encode($result);
		exit();
	}

	public function view()
	{
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}else{
			$this->load->model('Dynamicmenu_model');
			$main_menu = $this->Dynamicmenu_model->menu_details();

			//get all user
			
			$users = $this->User_model->all_users();

			$header_result = array('main_menu' => $main_menu);

			$result = array('users' => $users);
			$result = $result;
			$this->load->view('header', $header_result);
			$this->load->view('user/view', $result);
			$this->load->view('footer');
		}
	}
	//get user details
	public function get_user_details()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}
		
		$result = array(
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash()
		);
		$result = $result;
		
		
		$user_details = $this->User_model->get_user_details($_POST['user_id']);
		$result['user_details'] = $user_details;
		// if($user_details['status']==1){

		// }
		// $result['user_details'] = $this->security->xss_clean($user_details);
		echo json_encode($result);
		exit();
	}

	//get user phone number already exists
	public function check_user_number()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}
		
		$result = array(
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash()
		);
		$result = $result;
		$usernumber = $this->input->post('usernumber');
		$this->db->select('users.user_id, users.username, users.email_id, users.first_name, users.last_name, users.mobile_number');
		$this->db->from('tbl_users as users');
		// $this->db->join('tbl_role as role', 'role.role_id = users.role_id');
		$this->db->where('users.mobile_number', $_POST['usernumber']);
		$this->db->where('users.status', 1);
		// $this->db->where('role.status', 1);
		$user_details = $this->db->get()->row_array();
		print($this->db->last_query());exit();
		
		// $user_details = $this->User_model->get_user_details($_POST['usernumber']);
		$result['user_details'] = $user_details;
		// if($user_details['status']==1){

		// }
		// $result['user_details'] = $this->security->xss_clean($user_details);
		echo json_encode($result);
		exit();
	}
		

	public function edit(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}else{
			$this->load->model('Dynamicmenu_model');
			$main_menu = $this->Dynamicmenu_model->menu_details();

			$result = array();
			//get all user
			
			$users = $this->User_model->all_users();
			$result['users'] = $users;

			
			$all_roles = $this->User_model->all_roles();
			$result['all_roles'] = $all_roles;

			$this->load->model('Projects_model');
			$projects = $this->Projects_model->all_project();
			$result['projects'] = $projects;

			$header_result = array('main_menu' => $main_menu);
			$this->load->view('header', $header_result);
			$this->load->view('user/edit', $result);
			$this->load->view('footer');
		}
	}
	//update user details
	public function update_user_details()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}else{
			$data = array(
				'first_name' => htmlspecialchars($_POST['fname'], ENT_QUOTES),
				'last_name' => htmlspecialchars($_POST['lname'], ENT_QUOTES),
				'mobile_number' => htmlspecialchars($_POST['mobile_number'], ENT_QUOTES),
				'email_id' => htmlspecialchars($_POST['email'], ENT_QUOTES),
				'username' => htmlspecialchars($_POST['username'], ENT_QUOTES),
			);
			$data = $data;
			$update_user = $this->db->where('user_id', $_POST['user_id'])->update('tbl_users', $data);
			if($update_user){
				$result = array(
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
					'msg' => 'User Updated successfully !', 
					'status' => 1
				);
			} else {
				$result = array(
					'msg' => 'Something went wrong. Please try again later',
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
					'status' => 0
				);
			}
			$result = $result;
			echo json_encode($result);
			exit();
		}
	}
	//update user details professional
	public function update_user_details_professional()
	{
		if($this->session->userdata('login_id') == '') {
			echo json_encode(array(
				'session_err' => 1,
				'msg' => 'Session Expired! Please login again to continue.',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
			));
			exit();
		}

		$error = array(
			'status' => 0,
			'csrfHash' => $this->security->get_csrf_hash(),
			'csrfName' => $this->security->get_csrf_token_name()
		);

		$role = $this->input->post('user_role');
		if(empty($role)) {
			$error['user_role'] = 'Role selection is mandatory.';
			$error['status'] = 1;
		}

		$projects = $this->input->post('user_project');
		if(!$projects || count($projects) == 0) {
			$error['user_project'] = 'Project selection is mandatory.';
			$error['status'] = 1;
		}

		$partner = $this->input->post('user_agency');
		if(empty($partner)) {
			$error['user_agency'] = 'Agency selection is mandatory.';
			$error['status'] = 1;
		}

		$villages = $this->input->post('villages');
		if(!$villages || count($villages) == 0) {
			$error['villages'] = 'Location selection is mandatory.';
			$error['status'] = 1;
		}

		if($error['status'] > 0) {
			echo json_encode($error);
			exit();
		}

		date_default_timezone_set("UTC");
		$data = array(
			'role_id' => $_POST['user_role']
		);
		$data = $data;
		$update_user = $this->db->where('user_id', $_POST['user_id'])->update('tbl_users', $data);
		if($update_user){
			// Delete all the old mappings
			$this->db->where('user_id', $_POST['user_id'])->where('lkp_project_id', 1)->delete('rpt_project_partner_user_location');
			// Insert new mappings
			foreach ($projects as $key => $project) {
				foreach ($villages as $key => $village) {
					$location = $this->db->where('village_id', $village)->get('lkp_village')->row_array();
					$mapuser = array(
						'lkp_project_id' => htmlspecialchars($project, ENT_QUOTES),
						'lkp_partner_id' => htmlspecialchars($this->input->post('user_agency'), ENT_QUOTES),
						'user_id' => $_POST['user_id'],
						'lkp_country_id' => $location['country_id'],
						'lkp_state_id' => $location['state_id'],
						'lkp_district_id' => $location['dist_id'],
						'lkp_block_id' => $location['block_id'],
						'lkp_village_id' => $location['village_id'],
						'added_by' => $this->session->userdata('login_id'),
						'added_datetime' => date('Y-m-d H:i:s'),
						'ip_address' => $this->input->ip_address(),
						'project_user_loc_status' => 1
					);
					$insert = $this->db->insert('rpt_project_partner_user_location', $mapuser);
				}
			}
			
			$result = array(
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'msg' => 'User Details Updated successfully !', 
				'updatestatus' => 1
			);
		} else {
			$result = array(
				'msg' => 'Something went wrong. Please try again later',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'updatestatus' => 0
			);
		}

		echo json_encode($result);
		exit();
	}

	public function delete(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}else{
			$this->load->model('Dynamicmenu_model');
			$main_menu = $this->Dynamicmenu_model->menu_details();

			//get all user
			
			$users = $this->User_model->all_users();

			$header_result = array('main_menu' => $main_menu);

			$result = array('users' => $users);
			$result = $result;
			$this->load->view('header', $header_result);
			$this->load->view('user/delete', $result);
			$this->load->view('footer');
		}
	}
	//delete User
	public function active_deactive_user()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}else{
			$active_deactive_user = $this->db->where('user_id', $_POST['user_id'])->update('tbl_users', array('status' => $_POST['status']));
			if($active_deactive_user){
				$result = array(
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
					'msg' => 'User Updated Successfully!',
					'status'=> 1
				);
			} else {
				$result = array(
					'msg' => 'Something went wrong. Please try again later !',
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
					'status'=> 0
				);
			}
			echo json_encode($result);
			exit();
		}
	}

	//reset user password
	public function reset_user_password()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}

		$password = 'Mpro@123';
		$salt = bin2hex(random_bytes(32));
		$saltedPW = $password.$salt;
		$hashedPW = hash('sha256', $saltedPW);
		$reset_user_password = $this->db->where('user_id', $_POST['user_id'])->update('tbl_users', array(
			'password' => $hashedPW,
			'salt' => $salt
		));

		echo json_encode(array(
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash(),
			'msg' => 'User Password Updated Successfully!',
			'status'=> 1
		));
		exit();
	}
	//Reject user
	public function reject_user()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}
		$reject_user = $this->db->where('user_id', $_POST['user_id'])->update('tbl_users', array(
			'status' => 2
		));

		echo json_encode(array(
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash(),
			'msg' => 'User Rejected Successfully!',
			'status'=> 1
		));
		exit();
	}
	//Delete user
	public function delete_user()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}
		$reject_user = $this->db->where('user_id', $_POST['user_id'])->update('tbl_users', array(
			'status' => -1
		));

		echo json_encode(array(
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash(),
			'msg' => 'User Deleted Successfully!',
			'status'=> 1
		));
		exit();
	}

	public function role_capabilities()
	{
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}else{
			$this->load->model('Dynamicmenu_model');
			$main_menu = $this->Dynamicmenu_model->menu_details();

			
			$roles_list = $this->User_model->get_rolelist();
			$capability_list = $this->User_model->get_capabilitylist();

			$result = array('roles_list' => $roles_list, 'capability_list' => $capability_list);

			$header_result = array('main_menu' => $main_menu);
			$result = $result;
			$this->load->view('header', $header_result);
			$this->load->view('user/roles_capabilities', $result);
			$this->load->view('footer');
		}
	}
	public function update_permissions()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}else{
			
			$update_permissions = $this->User_model->update_permissions();
			
			if(!$update_permissions){
				echo json_encode(array(
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
					'msg'=>'Sorry! Please try after sometime.',
					'status' => 0
				));
				exit();
			}else{
				echo json_encode(array(
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
					'msg'=>'Permission updated successfully.',
					'status' => 1
				));
				exit();
			}
		}
	}

	public function add_role()
	{
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}else{
			$this->load->model('Dynamicmenu_model');
			$main_menu = $this->Dynamicmenu_model->menu_details();

			
			$roles_list = $this->User_model->get_rolelist();

			$result = array('roles_list' => $roles_list);

			$header_result = array('main_menu' => $main_menu);
			$result = $result;
			$this->load->view('header', $header_result);
			$this->load->view('user/add_role', $result);
			$this->load->view('footer');
		}
	}
	public function insert_role()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}else{
			
			$insert_role = $this->User_model->insert_role();
			
			if(!$insert_role){
				echo json_encode(array(
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
					'msg'=>'Sorry! Please try after sometime.',
					'status' => 0
				));
				exit();
			}else{
				echo json_encode(array(
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
					'msg'=>'Role added successfully.',
					'status' => 1
				));
				exit();
			}
		}
	}

	public function edit_role()
	{
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}else{
			$this->load->model('Dynamicmenu_model');
			$main_menu = $this->Dynamicmenu_model->menu_details();

			//get all roles
			
			$roles_list = $this->User_model->get_rolelist();

			$result = array('roles' => $roles_list);			
			$header_result = array('main_menu' => $main_menu);
			$result = $result;
			$this->load->view('header', $header_result);
			$this->load->view('user/edit_role', $result);
			$this->load->view('footer');
		}
	}
	public function update_role()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}else{
			//declare vriables
			$role_id = $this->input->post('role_id');
			$role_name = htmlspecialchars($this->input->post('role_name'), ENT_QUOTES);
			$role_description = htmlspecialchars($this->input->post('role_description'), ENT_QUOTES);

			//declare role data array
			$role_data = array(
				'role_name' => $role_name,
				'role_description' => $role_description
			);
			$role_data = $role_data;
			//update role name and description
			$update_role = $this->db->where('role_id', $role_id)->update('tbl_role', $role_data);
			//check role updated or not
			if($update_role){
				$result = array(
					'status' => 1,
					'msg' => 'Role updated successfully.',
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
				);
			} else {
				$result = array(
					'status' => 0,
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
					'msg' => 'Something went wrong, please try again later',
				);
			}
			echo json_encode($result);
			exit();
		}
	}

	public function delete_role()
	{
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}else{
			$this->load->model('Dynamicmenu_model');
			$main_menu = $this->Dynamicmenu_model->menu_details();

			//get all roles
			
			$roles_list = $this->User_model->get_rolelist();
	
			$result = array('roles' => $roles_list);
			$header_result = array('main_menu' => $main_menu);
			$result = $result;
		    $this->load->view('header', $header_result);
		    $this->load->view('user/delete_role', $result);
		    $this->load->view('footer');
		}
	}
	public function remove_role()
	{
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash(),
				'status' => 0
			));
			exit();
		}else{
			//check this role is assigned to someone or not
			$this->db->select();
			$this->db->from('tbl_users');
			$this->db->where('role_id', $_POST['role_id']);
			$this->db->where('status',1);
			$check = $this->db->get()->num_rows();
			
			if($check == 0) {
				$delete_role = $this->db->where('role_id', $_POST['role_id'])->update('tbl_role', array(
				'status' => 0));
				if($delete_role){
					$result = array(
						'status' => 1,
						'msg' => 'Role Deleted successfully.',
						'csrfName' => $this->security->get_csrf_token_name(),
						'csrfHash' => $this->security->get_csrf_hash(),
					);
				} else {
					$result = array(
						'status' => 0,
						'csrfName' => $this->security->get_csrf_token_name(),
						'csrfHash' => $this->security->get_csrf_hash(),
						'msg' => 'Something went wrong, please try again later'
					);
				}
			} else {
				$result = array(
					'status' => 2,
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash(),
					'msg' => 'This role could not be deleted, role is assigned to some user !'
				);
			}
			echo json_encode($result);
			exit();
		}
	}

	//date august 11 2020, Niranjan

	public function track(){
		if(($this->session->userdata('login_id') == '')) {
			$baseurl = base_url();
			redirect($baseurl);
		}

		$result = array();
		
		$result['all_users'] = $this->User_model->all_users();

        $postData_ = array(
            "page_no" => 1,
            "status" => 1,
            "record_per_page" => 100,
            "is_pagination" => false
        );
        $customData = $this->FormModel->get_all_forms_p($postData_);
		$this->load->view('header');
		$this->load->view('sidebar', ['customData' => $customData]);
		$this->load->view('user/track', $result);
		$this->load->view('footer');
	}

	public function get_circlebydivision(){
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'status' => 0
			));
			exit();
		}

		$division_ids = $this->input->post('division_ids');

		
		$get_circlebydivision = $this->Helper_model->all_circles($division_ids);

		$result['get_circlebydivision'] = $get_circlebydivision;
		$result['status'] = 1;

		echo json_encode($result);
		exit();
	}

	public function get_user_checkin_checkout_data(){
		if(($this->session->userdata('login_id') == '')) {
			echo json_encode(array(
				'msg' => 'Your session has expired. Please login and try again',
				'status' => 0
			));
			exit();
		}

		$user_ids = $this->input->post('user_ids');
		$date = $this->input->post('date');

		$data = array(
			'user_ids' => $user_ids,
			'date' => $date
		);

		
		$get_user_checkin_checkout_data = $this->User_model->get_user_checkin_checkout_data($data);

		$result['get_user_checkin_checkout_data'] = $get_user_checkin_checkout_data;
		$result['status'] = 1;

		echo json_encode($result);
		exit();
	}

	/**
	 * Notifies a single contributor immediately when their "Multiple Transact" /
	 * "Multiple Submit" flag is checked or unchecked from Manage User > Contributors,
	 * using the shared Fcm_lib (the same FCM HTTP v1 flow as Reports::verify_data()).
	 */
	private function notify_contributor_flag_change($user_id, $contributorDetails, $flag_label, $value){
		$pushtoken = array();
		$this->db->distinct()->select('token');
		$this->db->where('user_id', $user_id);
		$usertoken = $this->db->where('status', 1)->get('tbl_push_notification')->result_array();
		foreach ($usertoken as $utoken) {
			array_push($pushtoken, $utoken['token']);
		}

		if(count($pushtoken) == 0) {
			return;
		}

		$status_text = $value ? 'enabled' : 'disabled';
		$body = "Dear ".$contributorDetails['first_name']." ".$contributorDetails['last_name'].",\n
		Your \"".$flag_label."\" setting has been ".$status_text." by the administrator.\n
		Please sync the application to see the updated setting.";

		$msg = array(
			'body'    => (string) $body,
			'title'   => (string) $flag_label.' '.$status_text,
			'type'    => "data",
			'vibrate' => "1",
			'sound'   => "1",
		);

		$this->fcm_lib->send_to_tokens($pushtoken, $msg);
	}

	public function termsandconditions()
	{
		$result = array();
		
		$this->load->view('header');
		// $this->load->view('menu');
		// $this->load->view('sidebar');
		$this->load->view('user/terms_conditions', $result);
		$this->load->view('footer');
		
	}
}