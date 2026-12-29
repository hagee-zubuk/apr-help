<?php
class Attachment_model extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->load->database();
	}


	public function fetchTxnSummary($filt='') {
		$sql = <<<NOWISTHETIMEFORALLGOODMENTO
SELECT
	txn.[guid], COALESCE(txn.[txn_no], '-') AS [txn_no]
	, txn.[ts]
	, txn.[create_at] AS [date_created]
	, txn.[fy_id] AS [fy]
	, txn.[ofn]
	, txn.[create_user] AS [requester]
	, COALESCE(DATALENGTH(txn.[upload]),0) AS ulen
FROM [transactions] AS txn			
WHERE txn.[txn_no] > 100 
$filt
ORDER BY txn.[txn_no]
NOWISTHETIMEFORALLGOODMENTO;

		$qry = $this->db->query($sql);
		if ($qry->num_rows() > 0 ) {
			return $qry->result();
		} else {
			return FALSE;
		}
	}


	public function fetchTxn($txnguid = '') {
		$txnguid = trim($txnguid);
		$guid = $this->db->escape($txnguid);

		$sql = <<<IHAVENOTSEASONEDTHEMEAT
SELECT txn.[guid], COALESCE(txn.[txn_no], '-') AS [txn_no] 
	, txn.[ts]
	, txn.[create_at] AS [date_created] 
	, txn.[fy_id] AS [fy] 
	, txn.[ofn]
	, txn.[create_user] AS [requester] 
	, txn.[upload] 
FROM [transactions] AS txn 
WHERE txn.[txn_no] > 100 
	AND txn.[guid] = $guid
IHAVENOTSEASONEDTHEMEAT;
		
		$qry = $this->db->query($sql);
		if ($qry->num_rows() > 0 ) {
			return $qry->result();
		} else {
			return FALSE;
		}
	}



}