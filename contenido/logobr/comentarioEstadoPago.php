<?php 
//$base8->debug=true;
$idEstadoPago=$_GET['idEstadoPago'];

$sql="  SELECT 
		  `estadopagoF`.estadopago_comentario
		FROM
		  `estadopagoF`
		WHERE
		  `estadopagoF`.estadopago_transaccion = $idEstadoPago
		GROUP BY
		  `estadopagoF`.estadopago_transaccion";
$results=$base8->GetArray($sql);
	

$contenido='<table width="100%">
                <tr height="25px">
					<th align="center"> Comentario </th>
				</tr>';
				
foreach($results as $result){			

$contenido.='   <tr height="25px">
					<td class="total" align="left"> '.$result['estadopago_comentario'].' </td>
				</tr>';

}				

$contenido.='	</table>';


?>