<?PHP
//$base4->debug= true;
include("../../../lib/config.php");
//$base8->debug=true;
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=examinador_evaluacion_provedores.xls");
header("Pragma: no-cache");
header("Expires: 0");
 

	$sql="	SELECT 
			  evaluacionproveedor.evaluacionproveedor_codigo,
			  evaluacionproveedor.usuario_codigo,
			  evaluacionproveedor.proyecto_codigo,
			  evaluacionproveedor.proveedor_codigo,
			  DATE_FORMAT(evaluacionproveedor.evaluacionproveedor_fecha, '%d-%m-%Y') AS evaluacionproveedor_fecha,
			  evaluacionproveedor.evaluacionproveedor_periodo,
			  evaluacionproveedor.nota1,
			  evaluacionproveedor.nota2,
			  evaluacionproveedor.nota3,
			  evaluacionproveedor.nota4,
			  evaluacionproveedor.nota5,
			  evaluacionproveedor.nota6,
			  evaluacionproveedor.nota7,
			  evaluacionproveedor.nota8,
			  evaluacionproveedor.nota9,
			  evaluacionproveedor.nota10,
			  evaluacionproveedor.nota11,
			  evaluacionproveedor.nota12,
			  evaluacionproveedor.promedio1,
			  evaluacionproveedor.promedio2,
			  evaluacionproveedor.promedio3,
			  evaluacionproveedor.promedio4,
			  evaluacionproveedor.promedio5,
			  evaluacionproveedor.ponderado1,
			  evaluacionproveedor.ponderado2,
			  evaluacionproveedor.ponderado3,
			  evaluacionproveedor.ponderado4,
			  evaluacionproveedor.ponderado5,
			  evaluacionproveedor.notafinal,
			  evaluacionproveedor.comentario,
			  ".$prefijo."logistica.proveedor.proveedor_nombre,
			  ".$prefijo."logistica.proveedor.proveedor_dv,
			  ".$prefijo."logistica.proveedor.proveedor_rut,
			  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
			  `".$prefijo."remuneracion`.`personal`.personal_amaterno,
			  `".$prefijo."remuneracion`.`personal`.personal_apaterno,
			  `".$prefijo."remuneracion`.`personal`.personal_nombre
			FROM
			  ".$prefijo."logistica.proveedor
			  INNER JOIN evaluacionproveedor ON (".$prefijo."logistica.proveedor.proveedor_id = evaluacionproveedor.proveedor_codigo)
			  LEFT OUTER JOIN ".$prefijo."GESPRO.proyecto ON (evaluacionproveedor.proyecto_codigo = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
			  INNER JOIN `".$prefijo."remuneracion`.`personal` ON (evaluacionproveedor.usuario_codigo = `".$prefijo."remuneracion`.`personal`.personal_usuariosistema)
			ORDER BY
			  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
			  ".$prefijo."logistica.proveedor.proveedor_nombre";
				//if($var2temp != ""){ $sql.=" WHERE rubro_nombre LIKE '%$var2temp%'"; }
	$resultado= $base12->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base12->GetArray($sql);

?>
	 
	            <center><table width="97%" cellpadding="0" cellspacing="0" border="1" >
				   <tr>
					  <th colspan="5"></th>
                      <th colspan="6">Calidad</th>
					  <th colspan="4">Costos</th>
                      <th colspan="2">Plazos</th>
                      <th colspan="3">Servicio al Cliente</th>
                      <th colspan="2">Atención del Vendedor</th>
                      
                      <th width="20%"></th>
				   </tr>
                    <tr>
                      <th width="20%">Folio Evaluacion</th>
					  <th width="20%">Proyecto</th>
					  <th width="20%">Proveedor</th>
                      <th width="20%">Rut Proveedor</th>
					  <th width="20%">Evaluador</th>

                       <th width="20%">1.1 Producto o Servicio acorde a Especificación</th>
                       <th width="20%">1.2 Productos sin Reclamos</th>
                       <th width="20%">1.3 Ante Problemas o Fallas del Producto o Servicio el Proveedor Responde Rapidamente</th>
                       <th width="20%">1.4 Entrega Supervisor Tecnica antes Durante o Despues de la Venta</th>
                       <th width="20%">1.5 Entrega Certificación de los Recursos que Provee</th>
                       <th width="20%">Promedio</th>
                       
                       <th width="20%">2.1 Valores cotizados estan acorde al PPTO.</th>
                       <th width="20%">2.2 Al Momento de la Negociación es Flexible a los cambios de Precios</th>
                       <th width="20%">2.3 Lineas de Credito y Forma de Pago Acorde a las Compras Realizadas</th>
                       <th width="20%">Promedio</th>
                       
                       <th width="20%">3.1 Cumplimiento Plazos de Entrega Acordados del Producto o Servicio</th>
                       <th width="20%">Promedio</th>
                       
                       <th width="20%">4.1 Entrega Servicio Post Venta de sus Productos o Servicios</th>
                       <th width="20%">4.2 Flexibilidad para Cambio de Productos ante Fallas Presentadas por Estos al Momento de la Utilización</th>
                       <th width="20%">Promedio</th>

                       <th width="20%">5.1 Atención del Vendedor</th>
                       <th width="20%">Promedio</th>
                       
                       
                       <th width="20%">Promedio Final</th>
                       <th width="20%">Observacion</th>
				   </tr>

<?				   
  
	foreach($results as $result)
	{
?>
	              <tr height="20">
                       <td class="total" align="left"><?=$result['evaluacionproveedor_codigo']?> </td>
					   <td class="total" align="left"><?=$result['proyecto_nombre']?> </td>
					   <td class="total" align="left"><?=$result['proveedor_nombre'] ?></td>
                       <td class="total" align="left"><?=formatoNumero($result['proveedor_rut']) ?> - <?=$result['proveedor_dv'] ?></td>
					   <td class="total" align="left"><?=$result['personal_nombre'] ?> <?=$result['personal_apaterno'] ?> <?=$result['personal_amaterno'] ?></td>
                       
                       <td class="total" align="center"><?=formatoNumero2($result['nota1'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['nota2'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['nota3'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['nota4'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['nota5'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['promedio1'],1) ?></td>
                       
                       <td class="total" align="center"><?=formatoNumero2($result['nota6'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['nota7'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['nota8'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['promedio2'],1) ?></td>
                       
                       <td class="total" align="center"><?=formatoNumero2($result['nota9'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['promedio3'],1) ?></td>
                       
                       <td class="total" align="center"><?=formatoNumero2($result['nota10'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['nota11'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['promedio4'],1) ?></td>
                       
                       <td class="total" align="center"><?=formatoNumero2($result['nota12'],0) ?></td>
                       <td class="total" align="center"><?=formatoNumero2($result['promedio5'],1) ?></td>           

                       
                       <td class="total" align="center"><?=formatoNumero2($result['notafinal'],1) ?></td>
                       <td class="total" align="left"><?=$result['comentario']?> </td>
				  </tr>
	
<?	} ?>
	
	                  <tr><td colspan="24" align="center" height="20" class="total">Numero de registros encontrados:  <?=$cuenta_registros?></td></tr>
				</table>	

<?

?>