<?php 
//$base8->debug=true;
$idSubContrato=$_GET['idSubContrato'];

$sql="  SELECT 
            DATE_FORMAT(subcontratovisacion_fecha,'%d-%m-%Y') as subcontratovisacion_fecha,
	  		usuario_id,
	 		subcontratovisacion_comentario			 
	    FROM
  			subcontratovisacion
	    WHERE
		  subcontrato_id = $idSubContrato AND subcontratovisacion_comentario IS NOT NULL
		ORDER BY
		  subcontratovisacion_id";
$results=$base8->GetArray($sql);
	

$contenido='<br><br>		 
		    <table class="table table-bordered table-striped">
                <tr >
					<th style="text-align: center"> Comentario </th>
					<th style="text-align: center"> Fecha</th>
					<th style="text-align: center"> Usuario</th>
				</tr>';
				
foreach($results as $result){			

$contenido.='   <tr>
					<td style="text-align: left"> '.$result['subcontratovisacion_comentario'].' </td>
					<td style="text-align: center"> '.$result['subcontratovisacion_fecha'].'</td>
					<td style="text-align: center"> '.$result['usuario_id'].'</td>
				</tr>';

}				

$contenido.='	</table>';


?>