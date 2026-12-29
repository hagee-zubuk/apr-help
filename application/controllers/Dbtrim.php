<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dbtrim extends CI_Controller {
	
	public function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('Attachment_model');
	}


	public function index($code = null) {
		echo 'blam!';
	}


	public function list() {
		$dd['rows'] = $this->Attachment_model->fetchTxnSummary(" AND [ts] >= '2026-01-01' AND [ts] < '2027-01-01' ");
		$this->load->view('attach', $dd);
	}


	public function getAttachment($guid = '') {
		if (strlen($guid) < 10) show_404();
		
	}
}