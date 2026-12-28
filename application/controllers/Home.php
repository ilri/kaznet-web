<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');
		$this->load->model('Home_model');
		$this->load->model('Dashboard_model');
		$this->load->model('Publications_model');
		$this->load->model('Blog_model');
	}

	public function index(){
		$baseurl = base_url();
		if($this->session->userdata('login_id') != null && $this->session->userdata('login_id') != '') {
			redirect($baseurl.'login/profile');
		}

		$params = array();
		$params['stats'] = $this->Home_model->get_homepage_stats();
		$params['survey_counts'] = $this->Home_model->get_survey_task_counts();
		$params['uai_contributors_chart'] = $this->Dashboard_model->uai_contributor_number_graph_array(array());
		$params['milk_production_chart'] = $this->Dashboard_model->milked_sold_data_graph_array(array());
		$params['livestock_gender_1_chart'] = $this->Dashboard_model->animal_gender_1_graph_array(array());
		$params['livestock_gender_2_chart'] = $this->Dashboard_model->animal_gender_2_graph_array(array());
		$params['births_deaths_chart'] = $this->Dashboard_model->animal_births_deaths_graph_array(array());
		$params['animal_sales_chart'] = $this->Dashboard_model->animal_sales_graph_array(array());
		$params['animal_purchases_chart'] = $this->Dashboard_model->animal_purchases_graph_array(array());
		$params['muac_measurement_chart'] = $this->Dashboard_model->muac_measurement_graph_array(array());
		$params['food_groups_chart'] = $this->Dashboard_model->rcsi_stacked_bar_graph_array(array());
		$params['camel_selling_price_chart'] = $this->Dashboard_model->camel_selling_price_graph_array(array());
		$params['goats_selling_price_chart'] = $this->Dashboard_model->goats_selling_price_graph_array(array());
		$params['grazing_animal_types_chart'] = $this->Dashboard_model->animal_types_are_currently_grazing_graph_array(array());
		$params['protected_grazing_chart'] = $this->Dashboard_model->protected_grazing_area_graph_array(array());
		$params['cattle_milk_uai_chart'] = $this->Dashboard_model->cattle_milk_uai_graph_array(array());
		$params['wheat_uai_chart'] = $this->Dashboard_model->wheat_uai_graph_array(array());
		$params['publications'] = $this->Publications_model->get_active_for_homepage();
		$params['blog_posts'] = $this->Blog_model->get_active_for_homepage();
		$this->load->view('homepage', $params);
	}
}
