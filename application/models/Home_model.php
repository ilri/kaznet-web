<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home_model extends CI_Model {

	public function __construct() {
		parent::__construct();
	}

	public function get_homepage_stats(){
		$stats = array();

		$stats['locations'] = $this->db->where('status', 1)->count_all_results('lkp_uai');

		$stats['contributors'] = $this->db->where('role_id', 8)->where('status', 1)->count_all_results('tbl_users');

		$stats['households'] = $this->db->where('status', 1)->where('pa_verified_status', 2)->count_all_results('tbl_respondent_users');

		$stats['transect_pastures'] = $this->db->where('status', 1)->where('pa_verified_status', 2)->count_all_results('survey9');

		$stats['milk_production'] = $this->db->where('status', 1)->where('pa_verified_status', 2)->count_all_results('survey3');

		$stats['body_condition_weight'] = $this->db->where('status', 1)->where('pa_verified_status', 2)->count_all_results('survey4');

		$stats['livestock_prices_quality'] = $this->db->where('status', 1)->where('pa_verified_status', 2)->count_all_results('survey5');

		$stats['livestock_volumes'] = $this->db->where('status', 1)->where('pa_verified_status', 2)->count_all_results('survey11');

		return $stats;
	}

	public function get_survey_task_counts(){
		$result = array('household' => array(), 'market' => array(), 'rangeland' => array());

		$forms = $this->db->select('id, type')->where('status', 1)->get('form')->result_array();

		foreach($forms as $form){
			$survey_table = 'survey'.(int) $form['id'];
			$count = $this->db->where('status', 1)->where('pa_verified_status', 2)->count_all_results($survey_table);

			if($form['type'] == 'Household Task'){
				$result['household'][$form['id']] = $count;
			} else if($form['type'] == 'Market Task'){
				$result['market'][$form['id']] = $count;
			} else if($form['type'] == 'Rangeland Task'){
				$result['rangeland'][$form['id']] = $count;
			}
		}

		$result['rangeland_registered'] = $this->db->where('status', 1)->where('pa_verified_status', 2)->count_all_results('tbl_transect_pastures');

		return $result;
	}
}
