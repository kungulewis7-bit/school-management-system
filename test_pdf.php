<?php

require_once 'dompdf/dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();

$html = "
<h1>Hello Lewis</h1>
<p>Your PDF system works!</p>
";

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

$dompdf->stream("test.pdf");

?>