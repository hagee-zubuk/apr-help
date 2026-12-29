<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function formatBytes($bytes, $precision = 2) { 
    $units = ['B', 'KB', 'MB', 'GB', 'TB']; 
   
    $bytes = max($bytes, 0); 
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024)); 
    $pow = min($pow, count($units) - 1); 
   
    $bytes /= pow(1024, $pow);
    // this will also work in place of the above line:
    // $bytes /= (1 << (10 * $pow)); 
   
    return round($bytes, $precision) . $units[$pow]; 
} 

$title = isset($title)? $title : 'Report';
$morehead = isset($morehead) ? $morehead : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<link rel="icon" href="<?= base_url('favicon.ico')?>" />
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Found Attachments</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bulma/1.0.4/css/bulma.min.css"
			integrity="sha512-yh2RE0wZCVZeysGiqTwDTO/dKelCbS9bP2L94UvOFtl/FKXcNAje3Y2oBg/ZMZ3LS1sicYk4dYVGtDex75fvvA=="
			crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/regular.min.css"
			integrity="sha512-qiqIzB1QO9jGOxfzFFbQipiNRu0pLW2NOASTcXCf72M6MFHk4JAsDj/BnTJ0YKQ6xb0N500LJPwPJNf+AVU0HQ=="
			crossorigin="anonymous" referrerpolicy="no-referrer" />
	<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/js/regular.min.js"
			integrity="sha512-g7PzJ7veB7jx7omc5/NnRjQaYp+SS6zERAEfpojGY8zyANk0o1i5TIXli0KZKShg2QGizGtAoOIUb559lx44mw=="
			crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>
<section class="section" style="padding-top: 10px;">

<div class="container">
	<h1 class="subtitle">Attachments</h1>
	<p>&nbsp;</p>
	<table class="table">
		<thead>
			<tr><td></td><th>d/t</th><th>Txn #</th><th>FY</th><th>Rqstr</th><th>Size</th></tr>
		</thead>
		<tbody>
<?php
if ($rows === FALSE) {
	echo '<tr><td colspan="5">(no rows)</td></tr>'. PHP_EOL;
} else {
	$idx = 0;
	$tot = 0;
	foreach($rows as $r) {
		if ($r->ulen > 1) {
			echo sprintf("<tr><td style='font-size: 60%%;'>%d</td><td>%s</td><td>%d</td>".
					'<td style="font-size: 80%%; font-family: consolas,fixed;">%s</td>'.
					"<td>%s</td><td>%s</td>".
					'<td><a href="%s" target="#"> <i class="fa-solid fa-circle-down"></i> </a></tr>'. PHP_EOL
						, ++$idx
						, date('m/d/y', strtotime($r->ts))
						, $r->txn_no
						, $r->ofn
						, $r->requester
						, formatBytes($r->ulen)
						, base_url('Dbtrim/getAttachment/' . $r->guid)
				);
			$tot += $r->ulen;
		}
	}
	echo '<tr><td colspan="5">&nbsp;</td><td>'. formatBytes($tot) .'</td><td>&nbsp;</td></tr>';
}

?>			
		</tbody>
	</table>
	<p>&nbsp;</p>
</div>

</section>
	<footer class="footer">
		T/D: <span class="foot_ts"><?= date("Y-m-d H:i:s") ?></span>
		&nbsp;|&nbsp;
		Rendered in: <span class="foot_ts">{elapsed_time}seconds</span>
		&nbsp;|&nbsp;	
	</footer>
</body>
</html>