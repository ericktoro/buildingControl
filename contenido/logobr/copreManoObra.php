<?php 
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$idPartida=$_GET['idPartida'];
	//print $idPartida;
	$fechaActual=$_GET['fecha'];
	
	$script_body='onload="refrescarInformeCopreDetalleManoObra('.$idPartida.',\''.$fechaActual.'\')"';

	$contenido.='<table border="0" cellpadding="1" cellspacing="1" align="center">
			<tr>
			 	<td align="center" width="100%" valign="top"><div id="detalle"></div></td>
			</tr>
			</table>';
	
	
?>