<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Key-based (session-less) versions of Reports::get_submited_data(),
 * Reports::get_approved_data() and Reports::get_rejected_data().
 * Intended for server-to-server calls from other applications.
 * Same filters/response shape as their Reports:: counterparts, except:
 *  - Auth is a static API key (X-API-KEY header) instead of a login session.
 *  - No pagination: always returns the complete result set.
 */
class Reports extends CI_Controller {

	private static $lookup_cache = [];

	// adm1_id is labeled differently per country (e.g. "Zone" in Ethiopia, "County" in Kenya, "State" in Nigeria)
	private static $adm1_label_by_country = [
		1 => 'Zone',   // Ethiopia
		2 => 'County', // Kenya
		3 => 'State'   // Nigeria
	];

	// adm2_id is labeled differently per country (e.g. "Woreda" in Ethiopia, "Ward" in Kenya, "Local Government Area" in Nigeria)
	private static $adm2_label_by_country = [
		1 => 'Woreda',                 // Ethiopia
		2 => 'Ward',                   // Kenya
		3 => 'Local Government Area'   // Nigeria
	];

	public function __construct()
	{
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
		header("Content-Type: Application/json");
		header("Accept: application/json");
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
		$method = $_SERVER['REQUEST_METHOD'];
		if($method == "OPTIONS") {
			die();
		}

		parent::__construct();
		$this->load->helper('url');
		$this->load->model('Reports_model');
	}

	private function authenticate()
	{
		$api_key = $this->input->get_request_header('X-API-KEY', TRUE);
		if(empty($api_key)) {
			$api_key = $this->input->post('api_key');
		}

		if(empty($api_key) || !hash_equals(REPORTS_API_KEY, (string) $api_key)) {
			http_response_code(401);
			echo json_encode([
				'status' => 0,
				'msg' => 'Invalid or missing API key.'
			]);
			exit;
		}
	}

	// Common input parameters shared by get_submited_data/get_approved_data/get_rejected_data
	private function base_input_data()
	{
		$data = [
			'country_id' => $this->input->post('country_id'),
			'uai_id' => $this->input->post('uai_id'),
			'sub_location_id' => $this->input->post('sub_location_id'),
			'cluster_id' => $this->input->post('cluster_id'),
			'contributor_id' => $this->input->post('contributor_id'),
			'respondent_id' => $this->input->post('respondent_id'),
			'start_date' => $this->input->post('start_date'),
			'end_date' => $this->input->post('end_date'),
			'user_id' => null,
			'survey_id' => $this->input->post('survey_id'),
			'survey_type' => $this->input->post('survey_type'),
			'page_no' => 1,
			'record_per_page' => 100,
			'search_input' => '',
			'is_search' => false,
			'pa_verified_status' => '',
			'is_pa_verified_status' => false,
			'is_pagination' => false // always false: these endpoints never paginate
		];

		// Handle search
		if ($this->input->post('search')) {
			$search = $this->input->post('search');
			$data['search_input'] = $search['search_input'] ?? '';
			$data['is_search'] = !empty($data['search_input']);
		}

		// Handle pa_verified_status
		if ($this->input->post('pa_verified_status')) {
			$data['pa_verified_status'] = $this->input->post('pa_verified_status');
			$data['is_pa_verified_status'] = !empty($data['pa_verified_status']);
		}

		return $data;
	}

	// Config for the lookup/meta tables shared by all endpoints
	private static $lookup_table_config = [
		'lkp_country' => ['table' => 'lkp_country', 'select' => '*'],
		'lkp_cluster' => ['table' => 'lkp_cluster', 'select' => '*'],
		'lkp_uai' => ['table' => 'lkp_uai', 'select' => '*'],
		'lkp_adm_loc_1' => ['table' => 'lkp_adm_loc_1', 'select' => '*'],
		'lkp_adm_loc_2' => ['table' => 'lkp_adm_loc_2', 'select' => '*'],
		'lkp_sub_location' => ['table' => 'lkp_sub_location', 'select' => '*'],
		'lkp_location_type' => ['table' => 'lkp_location_type', 'select' => '*'],
		'lkp_animal_type_lactating' => ['table' => 'lkp_animal_type_lactating', 'select' => '*'],
		'lkp_market' => ['table' => 'lkp_market', 'select' => '*'],
		'lkp_lr_body_condition' => ['table' => 'lkp_lr_body_condition', 'select' => '*'],
		'lkp_sr_body_condition' => ['table' => 'lkp_sr_body_condition', 'select' => '*'],
		'lkp_animal_type' => ['table' => 'lkp_animal_type', 'select' => '*'],
		'lkp_animal_herd_type' => ['table' => 'lkp_animal_herd_type', 'select' => '*'],
		'lkp_food_groups' => ['table' => 'lkp_food_groups', 'select' => '*'],
		'lkp_transect_pasture' => ['table' => 'lkp_transect_pasture', 'select' => '*'],
		'lkp_dry_wet_pasture' => ['table' => 'lkp_dry_wet_pasture', 'select' => '*'],
		'lkp_transport_means' => ['table' => 'lkp_transport_means', 'select' => '*'],
		'respondent_name' => ['table' => 'tbl_respondent_users', 'select' => 'first_name, last_name, data_id'],
		'cluster_admin' => ['table' => 'tbl_users', 'select' => 'CONCAT(first_name, " ", last_name) as verified_by, user_id', 'where' => ['role_id' => 6]],
		'form' => ['table' => 'form', 'select' => '*']
	];

	// Fetches (and caches per-request) a single lookup table by its key in $lookup_table_config
	private function fetch_lookup_table($key)
	{
		if (!isset(self::$lookup_cache[$key])) {
			$config = self::$lookup_table_config[$key];
			$query = $this->db->select($config['select'])->where('status', 1);
			if (!empty($config['where'])) {
				foreach ($config['where'] as $field => $value) {
					$query->where($field, $value);
				}
			}
			self::$lookup_cache[$key] = $query->get($config['table'])->result_array();
		}

		return self::$lookup_cache[$key];
	}

	// Lookup/meta data shared by all endpoints, cached per-request
	private function lookup_data()
	{
		$result = [];
		foreach (array_keys(self::$lookup_table_config) as $key) {
			$result[$key] = $this->fetch_lookup_table($key);
		}

		// Attach the country-specific adm1_id label (e.g. Zone/County/State)
		foreach ($result['lkp_country'] as &$country) {
			$country['adm1_label'] = self::$adm1_label_by_country[$country['country_id']] ?? null;
			$country['adm2_label'] = self::$adm2_label_by_country[$country['country_id']] ?? null;
		}
		unset($country);

		return $result;
	}

	public function get_submited_data()
	{
		$this->authenticate();

		$data = $this->base_input_data();

		if (empty($data['country_id'])) {
			http_response_code(400);
			echo json_encode([
				'status' => 0,
				'msg' => 'country_id is required.'
			]);
			exit;
		}

		if (empty($data['uai_id']) && empty($data['cluster_id'])) {
			http_response_code(400);
			echo json_encode([
				'status' => 0,
				'msg' => 'Either uai_id or cluster_id is required.'
			]);
			exit;
		}

		$result = ['status' => 1, 'title' => $this->Reports_model->export_survey_title($data['survey_id'])];

		// Fetch survey details and submitted data (no pagination: full result set)
		$result = array_merge($result, $this->Reports_model->survey_details($data['survey_id']));
		unset($result['form_details'], $result['form_id']); // 'form_details' covered by 'title' above; 'form_id' is the requested survey_id
		$survey_data = $this->Reports_model->survey_submited_data($data);
		$submited_data = $this->flag_contributer_location_mismatch($survey_data['data']);
		$submited_data = $this->add_uai_admin_locations($submited_data, $this->fetch_lookup_table('lkp_uai'));
		$submited_data = $this->replace_ids_with_names($submited_data);
		$result['submited_data'] = $this->strip_fields($submited_data, ['user_id', 'first_name', 'respondent_data_id']);
		$result['total_records'] = $survey_data['total_records'];

		echo json_encode($result);
		exit;
	}

	public function get_approved_data()
	{
		$this->authenticate();

		$data = $this->base_input_data();

		$result = $this->Reports_model->survey_details($data['survey_id']);
		unset($result['form_details'], $result['form_id']); // 'form_details' covered by 'title' below; 'form_id' is the requested survey_id
		$result['status'] = 1;
		$result['title'] = $this->Reports_model->export_survey_title($data['survey_id']);

		// Fetch approved data (no pagination: full result set)
		$survey_data = $this->Reports_model->survey_approved_data($data);
		$submited_data = $this->flag_contributer_location_mismatch($survey_data['data']);
		$submited_data = $this->replace_ids_with_names($submited_data);
		$result['submited_data'] = $this->strip_fields($submited_data, ['user_id', 'first_name', 'respondent_data_id']);
		$result['total_records'] = $survey_data['total_records'];

		echo json_encode($result);
		exit;
	}

	public function get_rejected_data()
	{
		$this->authenticate();

		$data = $this->base_input_data();

		$result = ['status' => 1, 'title' => $this->Reports_model->export_survey_title($data['survey_id'])];

		// Fetch survey details and rejected data (no pagination: full result set)
		$result = array_merge($result, $this->Reports_model->survey_details($data['survey_id']));
		unset($result['form_details'], $result['form_id']); // 'form_details' covered by 'title' above; 'form_id' is the requested survey_id
		$survey_data = $this->Reports_model->survey_rejected_data($data);
		$submited_data = $this->flag_contributer_location_mismatch($survey_data['data']);
		$submited_data = $this->replace_ids_with_names($submited_data);
		$result['submited_data'] = $this->strip_fields($submited_data, ['user_id', 'first_name', 'respondent_data_id']);
		$result['total_records'] = $survey_data['total_records'];

		echo json_encode($result);
		exit;
	}

	// Lookup/meta data shared by get_submited_data/get_approved_data/get_rejected_data,
	// split out into its own endpoint so callers only fetch it when they need it.
	public function get_meta_data()
	{
		$this->authenticate();

		$result = array_merge(['status' => 1], $this->lookup_data());

		echo json_encode($result);
		exit;
	}

	// Renames country_id/cluster_id/uai_id/sub_location_id/market_id to their _name equivalent in each record,
	// with the id looked up to its label. Must run after any step that still needs the raw ids
	// (e.g. add_uai_admin_locations, flag_contributer_location_mismatch).
	private function replace_ids_with_names($survey_data) {
		if (empty($survey_data)) {
			return $survey_data;
		}

		// record field => [renamed field, lookup table key, id column in that table, name column in that table]
		$id_to_name_fields = [
			'country_id' => ['country_name', 'lkp_country', 'country_id', 'name'],
			'cluster_id' => ['cluster_name', 'lkp_cluster', 'cluster_id', 'name'],
			'uai_id' => ['uai_name', 'lkp_uai', 'uai_id', 'uai'],
			'sub_location_id' => ['sub_location_name', 'lkp_sub_location', 'sub_loc_id', 'location_name'],
			'market_id' => ['market_name', 'lkp_market', 'market_id', 'name']
		];

		$names_by_field = [];
		foreach ($id_to_name_fields as $record_field => list($renamed_field, $table_key, $id_column, $name_column)) {
			$names_by_field[$record_field] = array_column($this->fetch_lookup_table($table_key), $name_column, $id_column);
		}

		foreach ($survey_data as $index => $record) {
			$renamed_record = [];
			foreach ($record as $field => $value) {
				if (!isset($id_to_name_fields[$field])) {
					$renamed_record[$field] = $value;
					continue;
				}

				$renamed_field = $id_to_name_fields[$field][0];
				$names = $names_by_field[$field];
				$renamed_record[$renamed_field] = (!empty($value) && isset($names[$value])) ? $names[$value] : $value;
			}
			$survey_data[$index] = $renamed_record;
		}

		return $survey_data;
	}

	// Drops keys from each record that should not be exposed in the API response
	private function strip_fields($survey_data, $fields) {
		if (empty($survey_data)) {
			return $survey_data;
		}

		foreach ($survey_data as &$record) {
			foreach ($fields as $field) {
				unset($record[$field]);
			}
		}
		unset($record);

		return $survey_data;
	}

	// Adds adm_loc_1/adm_loc_2 (as labels, not ids) to each record based on its uai_id,
	// looked up from lkp_uai (adm1_id/adm2_id) and then lkp_adm_loc_1/lkp_adm_loc_2 (adm1_name/adm2_name)
	private function add_uai_admin_locations($survey_data, $lkp_uai) {
		if (empty($survey_data)) {
			return $survey_data;
		}

		$uai_admin_locations = [];
		foreach ($lkp_uai as $row) {
			$uai_admin_locations[$row['uai_id']] = [
				'adm1_id' => $row['adm1_id'],
				'adm2_id' => $row['adm2_id']
			];
		}

		$adm1_names = array_column($this->fetch_lookup_table('lkp_adm_loc_1'), 'adm1_name', 'adm1_id');
		$adm2_names = array_column($this->fetch_lookup_table('lkp_adm_loc_2'), 'adm2_name', 'adm2_id');

		foreach ($survey_data as &$record) {
			$record['adm_loc_1'] = null;
			$record['adm_loc_2'] = null;

			$uai_id = isset($record['uai_id']) ? $record['uai_id'] : '';
			if ($uai_id === '' || $uai_id === null || !isset($uai_admin_locations[$uai_id])) {
				continue;
			}

			$adm1_id = $uai_admin_locations[$uai_id]['adm1_id'];
			$adm2_id = $uai_admin_locations[$uai_id]['adm2_id'];
			$record['adm_loc_1'] = $adm1_names[$adm1_id] ?? $adm1_id;
			$record['adm_loc_2'] = $adm2_names[$adm2_id] ?? $adm2_id;
		}
		unset($record);

		return $survey_data;
	}

	// Copy of Reports::flag_contributer_location_mismatch() (private there, so duplicated here)
	private function flag_contributer_location_mismatch($survey_data) {
		if (empty($survey_data)) {
			return $survey_data;
		}

		$user_ids = array_unique(array_filter(array_column($survey_data, 'user_id')));
		if (empty($user_ids)) {
			return $survey_data;
		}

		$this->db->select('user_id, country_id, uai_id, sub_loc_id, cluster_id')
				->from('tbl_user_unit_location')
				->where_in('user_id', $user_ids)
				->where('status', 1);
		$assigned_rows = $this->db->get()->result_array();

		// Group the location ids assigned to every contributer, level by level
		$levels = ['country_id', 'uai_id', 'sub_loc_id', 'cluster_id'];
		$assigned = [];
		foreach ($assigned_rows as $row) {
			if (!isset($assigned[$row['user_id']])) {
				$assigned[$row['user_id']] = array_fill_keys($levels, []);
			}
			foreach ($levels as $level) {
				if (!empty($row[$level])) {
					$assigned[$row['user_id']][$level][] = $row[$level];
				}
			}
		}

		foreach ($survey_data as &$record) {
			$record['location_mismatch'] = 0;

			$user_id = isset($record['user_id']) ? $record['user_id'] : '';
			// Nothing is assigned to this contributer, so there is nothing to compare against
			if ($user_id === '' || !isset($assigned[$user_id])) {
				continue;
			}

			$record_levels = [
				'country_id' => isset($record['country_id']) ? $record['country_id'] : '',
				'uai_id' => isset($record['uai_id']) ? $record['uai_id'] : '',
				'sub_loc_id' => isset($record['sub_location_id']) ? $record['sub_location_id'] : '',
				'cluster_id' => isset($record['cluster_id']) ? $record['cluster_id'] : ''
			];

			foreach ($record_levels as $level => $value) {
				// Only compare the levels the contributer actually has an assignment for
				if (empty($value) || count($assigned[$user_id][$level]) === 0) {
					continue;
				}

				if (!in_array($value, $assigned[$user_id][$level])) {
					$record['location_mismatch'] = 1;
					break;
				}
			}
		}
		unset($record);

		return $survey_data;
	}
}
