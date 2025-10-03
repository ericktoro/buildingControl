<?php 
//$base8->debug=true;
$idSubContrato=$_GET['idSubContrato'];

$sql="  SELECT 
		  anexosubcontratovisacion.tipovisacionsubcontrato_fecha,
		  anexosubcontratovisacion.tipovisacionsubcontrato_comentario,
		  anexosubcontratovisacion.usuario_codigo,
		  anexosubcontratovisacion.subcontrato_version
		FROM
		  anexosubcontratovisacion
		WHERE
		  anexosubcontratovisacion.subcontrato_codigo = $idSubContrato
		GROUP BY
		  anexosubcontratovisacion.tipovisacionsubcontrato_fecha,
		  anexosubcontratovisacion.tipovisacionsubcontrato_comentario,
		  anexosubcontratovisacion.usuario_codigo,
		  anexosubcontratovisacion.subcontrato_version
		HAVING
		  MAX(anexosubcontratovisacion.subcontrato_version)
		ORDER BY
		  anexosubcontratovisacion.tipovisacionsubcontrato_fecha DESC";
$results=$base8->GetArray($sql);
	

$contenido='<table class="table table-bordered table-striped">
                <tr >
					<th style="text-align: center"> Comentario </th>
					<th style="text-align: center"> Fecha</th>
					<th style="text-align: center"> Usuario</th>
				</tr>';
				
foreach($results as $result){			

$contenido.='   <tr>
					<td style="text-align: left"> '.$result['tipovisacionsubcontrato_comentario'].' </td>
					<td style="text-align: center"> '.$result['tipovisacionsubcontrato_fecha'].'</td>
					<td style="text-align: center"> '.$result['usuario_codigo'].'</td>
				</tr>';

}				

$contenido.='	</table>';


?>