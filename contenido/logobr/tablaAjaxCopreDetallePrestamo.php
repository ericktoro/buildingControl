<?php 
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
     
	 if (isset($_REQUEST['idRecurso']))
     {
          $idRecurso = $_REQUEST['idRecurso'];
         // print $ordenCompra;
     }
	 if (isset($_REQUEST['idProyecto']))
     {
          $idProyecto = $_REQUEST['idProyecto'];
         // print $tipoDocumento;
     }
	 if (isset($_REQUEST['idProyectoDestino']))
     {
          $idProyectoDestino = $_REQUEST['idProyectoDestino'];
         // print $tipoDocumento;
     }
	
	$sql = "SELECT 
			  movimientobodega.movimientobodega_id,
			  DATE_FORMAT(movimientobodega.movimientobodega_fecha,'%d-%m-%Y') as movimientobodega_fecha,
			  movimientobodega.movimientobodega_foliodoc,
			  `".$prefijo."LOGABA`.`umedida`.umedida_corto,
			  movimientobodegadetalle.movimientobodegadetalle_punitario,
			  movimientobodegadetalle.movimientobodegadetalle_cantidad,
			  (movimientobodegadetalle.movimientobodegadetalle_cantidad * movimientobodegadetalle.movimientobodegadetalle_punitario) AS TOTAL
			FROM
			  movimientobodega
			  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
			  INNER JOIN ".$prefijo."GESPRO.proyecto ON (movimientobodega.proyecto_destinoid = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (movimientobodegadetalle.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			WHERE
			  movimientobodega.tipomovimiento_id = 'SPTM' AND 
			  movimientobodega.proyecto_id = $idProyecto AND
			  movimientobodega.proyecto_destinoid = $idProyectoDestino AND 
			  ".$prefijo."LOGABA.recurso.recurso_id = $idRecurso";
	$resultados= $base8->Execute($sql);
	$cuenta_registros=$resultados->RecordCount();
	$results= $base8->GetArray($sql);
	//print $sql;
?>	
	

			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			    <tr>
			    	<th width="10%" align="center">Codigo</th>
					<th width="20%" align="center">Fecha</th>
					<th width="10%" align="center">Folio</th>
					<th width="15%" align="center">UM</th>
					<th width="15%" align="center">P. Unitario</th>
					<th width="15%" align="center">Cantidad</th>
					<th width="15%" align="center">Valor</th>
				</tr>
<?php 						 
			////////////////////////////////////LISTADO COMPLETO		 
			foreach($results AS $result) 
			{	
?>						     
              <tr height="25">
			       <td class="total" align="center"><?=$result['movimientobodega_id']?></td>
				   <td class="total" align="center"><?=$result['movimientobodega_fecha']?></td>
				   <td class="total" align="center"><?=$result['movimientobodega_foliodoc']?></td>
				   <td class="total" align="center"><?=$result['umedida_corto']?></td>
				   <td class="total" align="right"><?=$result['movimientobodegadetalle_punitario']?></td>
				   <td class="total" align="right"><?=$result['movimientobodegadetalle_cantidad']?></td>
				   <td class="total" align="right"><?=formatoNumero2($result['TOTAL'],0)?></td>
			  </tr>
<?php 		$suma = $suma + $result['TOTAL'];  

			}
?>
			 <tr height="25">
			       <th align="right" colspan="5"></th>
			       <th align="right" colspan="1"></th>
			       <th align="right" colspan="1"><?=formatoNumero2($suma,0)?></th>
			  </tr>
			  <tr height="25">
			       <th align="center" colspan="7">Total de Registros: <?=$cuenta_registros?></th>
			  </tr>	
			</table>

			</fieldset>	
<?php 	
}
	
?>