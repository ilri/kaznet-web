<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Publications extends CI_Controller {

	function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');
		$this->load->model('Publications_model');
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

	public function manage(){
		$this->require_product_admin();

		$this->load->model('Dynamicmenu_model');
		$profile_details = $this->Dynamicmenu_model->user_data();
		$menu_result = array('profile_details' => $profile_details);

		$result = array();
		$result['publications'] = $this->Publications_model->get_all();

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
		$this->load->view('publications/manage', $result);
		$this->load->view('footer');
	}

	public function save(){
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
				'msg' => 'You do not have permission to manage publications.',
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

		$id = $this->input->post('id');
		$title = trim($this->input->post('title'));
		$category = $this->input->post('category');
		$description = trim($this->input->post('description'));
		$publish_date = $this->input->post('publish_date');
		$external_url = trim($this->input->post('external_url'));

		if(empty($title)) {
			$error['title'] = 'Title is mandatory.';
			$error['status'] = 1;
		}

		if(!in_array($category, array('report', 'brief', 'dataset'))) {
			$error['category'] = 'Please select a valid category.';
			$error['status'] = 1;
		}

		if(empty($publish_date)) {
			$error['publish_date'] = 'Publish date is mandatory.';
			$error['status'] = 1;
		}

		if($error['status'] == 1) {
			$error['insertstatus'] = 0;
			echo json_encode($error);
			exit();
		}

		$data = array(
			'title' => $title,
			'category' => $category,
			'description' => $description,
			'publish_date' => $publish_date,
			'external_url' => !empty($external_url) ? $external_url : null
		);

		if(!empty($_FILES['file']['name'])) {
			if(!defined('UPLOAD_DIR')) define('UPLOAD_DIR', 'uploads/publications/');
			$allowed_ext = array('pdf');
			$ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
			if(!in_array($ext, $allowed_ext)) {
				echo json_encode(array(
					'status' => 1,
					'insertstatus' => 0,
					'file' => 'Only PDF files are allowed.',
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash()
				));
				exit();
			}
			$file_name = 'publication_' . time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $_FILES['file']['name']);
			if(move_uploaded_file($_FILES['file']['tmp_name'], UPLOAD_DIR . $file_name)) {
				$data['file_name'] = $file_name;
			}
		}

		if(!empty($id)) {
			$existing = $this->Publications_model->get_by_id($id);
			if(empty($existing)) {
				echo json_encode(array(
					'status' => 0,
					'insertstatus' => 0,
					'msg' => 'Publication not found.',
					'csrfName' => $this->security->get_csrf_token_name(),
					'csrfHash' => $this->security->get_csrf_hash()
				));
				exit();
			}
			$save = $this->Publications_model->update($id, $data);
			$msg = 'Publication updated successfully.';
		} else {
			$save = $this->Publications_model->insert($data);
			$msg = 'Publication added successfully.';
		}

		if($save) {
			echo json_encode(array(
				'status' => 0,
				'insertstatus' => 1,
				'msg' => $msg,
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash()
			));
		} else {
			echo json_encode(array(
				'status' => 0,
				'insertstatus' => 0,
				'msg' => 'Please try again.',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash()
			));
		}
		exit();
	}

	public function get(){
		if($this->session->userdata('login_id') == '') {
			echo json_encode(array('status' => 0));
			exit();
		}
		$id = $this->input->post('id');
		$publication = $this->Publications_model->get_by_id($id);
		echo json_encode(array('status' => 1, 'data' => $publication));
		exit();
	}

	public function delete(){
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
				'msg' => 'You do not have permission to manage publications.',
				'csrfName' => $this->security->get_csrf_token_name(),
				'csrfHash' => $this->security->get_csrf_hash()
			));
			exit();
		}

		$id = $this->input->post('id');
		$delete = $this->Publications_model->delete($id);

		echo json_encode(array(
			'status' => $delete ? 1 : 0,
			'msg' => $delete ? 'Publication deleted successfully.' : 'Please try again.',
			'csrfName' => $this->security->get_csrf_token_name(),
			'csrfHash' => $this->security->get_csrf_hash()
		));
		exit();
	}
}
