<?PHP
//$base8->debug=true;

$id_get=$_GET['id_get'];

$sql="  SELECT 
		  presupuestovisacion.presupuestovisacion_comentario,
		  presupuestovisacion.presupuestovisacion_fecha,
		  presupuestovisacion.presupuestoestado_id,
		  presupuestovisacion.usuario_codigo,
		  presupuestovisacion.presupuesto_id
		FROM
		  presupuestovisacion
		WHERE
		  presupuestovisacion.presupuesto_id = $id_get";
$results=$base4->GetArray($sql);		


$contenido.='<fieldset>
			<legend>Bitacora</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			    <tr height="25">
				  <th width="20%" align="center">Usuario</th>
				  <th width="60%" align="center">Comentario</th>
				  <th width="20%" align="center">Fecha</th>
				</tr>'; 
				
		foreach($results as $result){
			
$contenido.=' <tr height="25">
				  <td align="left">'.$result['usuario_codigo'].'</td>
				  <td align="left">'.$result['presupuestovisacion_comentario'].'</td>
				  <td align="center">'.$result['presupuestovisacion_fecha'].'</td>
				</tr>';							
			
		}		
				
$contenido.='	
			</table>
			</fieldset>';

?>