<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Shared Firebase Cloud Messaging (HTTP v1) sender.
 * Mints an OAuth access token from the service account key and sends
 * data-only push messages one device token at a time.
 */
class Fcm_lib {
	var $CI;

	public function __construct($params = array())
	{
		$this->CI =& get_instance();
	}

	private function resolve_ca_bundle(){
		$configured = ini_get('curl.cainfo') ?: ini_get('openssl.cafile');
		if($configured && file_exists($configured)){
			return null;
		}
		$candidates = array('C:/wamp64/cacert.pem', APPPATH.'third_party/cacert.pem');
		foreach ($candidates as $candidate) {
			if(file_exists($candidate)){
				return $candidate;
			}
		}
		return null;
	}

	/**
	 * Mints a short-lived OAuth access token from the Firebase service account
	 * key for the FCM HTTP v1 API.
	 */
	public function get_access_token(){
		$keyFilePath = APPPATH.'config/kaznet-6dc97-firebase-adminsdk.json';
		if(!file_exists($keyFilePath)){
			log_message('error', 'FCM: service account key file not found at '.$keyFilePath);
			return null;
		}
		$serviceAccount = json_decode(file_get_contents($keyFilePath), true);
		if(!$serviceAccount || empty($serviceAccount['private_key']) || empty($serviceAccount['client_email'])){
			log_message('error', 'FCM: invalid service account key file.');
			return null;
		}

		$now = time();
		$header = array('alg' => 'RS256', 'typ' => 'JWT');
		$claims = array(
			'iss'   => $serviceAccount['client_email'],
			'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
			'aud'   => $serviceAccount['token_uri'],
			'iat'   => $now,
			'exp'   => $now + 3600,
		);

		$base64UrlEncode = function($data){
			return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
		};

		$signingInput = $base64UrlEncode(json_encode($header)).'.'.$base64UrlEncode(json_encode($claims));

		$signature = '';
		$signed = openssl_sign($signingInput, $signature, $serviceAccount['private_key'], 'SHA256');
		if(!$signed){
			log_message('error', 'FCM: failed to sign JWT with service account private key.');
			return null;
		}

		$jwt = $signingInput.'.'.$base64UrlEncode($signature);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $serviceAccount['token_uri']);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array(
			'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
			'assertion'  => $jwt,
		)));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$caBundle = $this->resolve_ca_bundle();
		if($caBundle){
			curl_setopt($ch, CURLOPT_CAINFO, $caBundle);
		}
		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if($httpCode !== 200){
			log_message('error', 'FCM: OAuth token request failed ('.$httpCode.'): '.$response);
			return null;
		}

		$tokenData = json_decode($response, true);
		return isset($tokenData['access_token']) ? $tokenData['access_token'] : null;
	}

	/**
	 * Sends a single data-only push message via the FCM HTTP v1 API.
	 * v1 sends one message per device token (no multicast "registration_ids"),
	 * and all "data" payload values must be strings.
	 */
	public function send($accessToken, $deviceToken, $data){
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/kaznet-6dc97/messages:send');
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Authorization: Bearer '.$accessToken,
			'Content-Type: application/json',
		));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(array(
			'message' => array(
				'token' => $deviceToken,
				'data'  => $data,
				'android' => array('priority' => 'high'),
			),
		)));
		$caBundle = $this->resolve_ca_bundle();
		if($caBundle){
			curl_setopt($ch, CURLOPT_CAINFO, $caBundle);
		}

		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if($httpCode !== 200){
			log_message('error', 'FCM: send failed for token '.$deviceToken.' ('.$httpCode.'): '.$response);
			return false;
		}
		return true;
	}

	/**
	 * Convenience wrapper: mints one access token and sends $data to every
	 * token in $deviceTokens. Returns the number of sends that succeeded.
	 */
	public function send_to_tokens($deviceTokens, $data){
		if(empty($deviceTokens)){
			return 0;
		}
		$accessToken = $this->get_access_token();
		if(!$accessToken){
			return 0;
		}
		$sent = 0;
		foreach ($deviceTokens as $deviceToken) {
			if($this->send($accessToken, $deviceToken, $data)){
				$sent++;
			}
		}
		return $sent;
	}
}
