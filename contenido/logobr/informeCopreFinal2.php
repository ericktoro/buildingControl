<?php 

$copreqperiodo_id = $_GET['copreqperiodo_id'];
$copreqperiodo_id2 = $_GET['copreqperiodo_id2'];

$script_body='onload="refrescarInformeCopreFinal2('.$copreqperiodo_id.','.$copreqperiodo_id2.')"';

$contenido.='<table width="1000px" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr>
			 	<td align="center" width="100%" valign="top"><div id="detalle"></div></td>
			</tr>
			</table>';


?>