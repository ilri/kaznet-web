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
		$params['publications'] = $this->Publications_model->get_active_for_homepage();
		$params['blog_posts'] = $this->Blog_model->get_active_for_homepage();
		$this->load->view('homepage', $params);
	}

	/**
	 * Request 1 of 2 for the homepage: lightweight counters.
	 * Fetched by the browser after the page has painted.
	 */
	public function ajax_overview_stats(){
		$response = array(
			'stats' => $this->Home_model->get_homepage_stats(),
			'survey_counts' => $this->Home_model->get_survey_task_counts(),
		);
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}

	/**
	 * Dashboard charts, split one request per tab (Users / Households /
	 * Markets / Transect pastures) instead of one single heavy request, so
	 * the tab shown by default finishes first and each tab's charts appear
	 * as soon as that tab's own queries are done.
	 */
	public function ajax_charts_users(){
		$response = array(
			'uai_contributors_chart' => $this->Dashboard_model->uai_contributor_number_graph_array(array()),
		);
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}

	public function ajax_charts_households(){
		$response = array(
			'milk_production_chart' => $this->Dashboard_model->milked_sold_data_graph_array(array()),
			'livestock_gender_1_chart' => $this->Dashboard_model->animal_gender_1_graph_array(array()),
			'livestock_gender_2_chart' => $this->Dashboard_model->animal_gender_2_graph_array(array()),
			'births_deaths_chart' => $this->Dashboard_model->animal_births_deaths_graph_array(array()),
			'animal_sales_chart' => $this->Dashboard_model->animal_sales_graph_array(array()),
			'animal_purchases_chart' => $this->Dashboard_model->animal_purchases_graph_array(array()),
			'muac_measurement_chart' => $this->Dashboard_model->muac_measurement_graph_array(array()),
			'food_groups_chart' => $this->Dashboard_model->rcsi_stacked_bar_graph_array(array()),
		);
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}

	public function ajax_charts_markets(){
		$response = array(
			'camel_selling_price_chart' => $this->Dashboard_model->camel_selling_price_graph_array(array()),
			'goats_selling_price_chart' => $this->Dashboard_model->goats_selling_price_graph_array(array()),
			'cattle_milk_uai_chart' => $this->Dashboard_model->cattle_milk_uai_graph_array(array()),
			'wheat_uai_chart' => $this->Dashboard_model->wheat_uai_graph_array(array()),
		);
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}

	public function ajax_charts_transect(){
		$response = array(
			'grazing_animal_types_chart' => $this->Dashboard_model->animal_types_are_currently_grazing_graph_array(array()),
			'protected_grazing_chart' => $this->Dashboard_model->protected_grazing_area_graph_array(array()),
		);
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}
}
