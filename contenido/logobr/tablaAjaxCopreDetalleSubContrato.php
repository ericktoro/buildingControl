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
	 if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
         // print $tipoDocumento;
     }
	 if (isset($_REQUEST['fecha']))
     {
          $fechaActual = $_REQUEST['fecha'];
         // print $tipoDocumento;
     }
	
	$sql = "SELECT 
			  estadopago.estadopago_fecha,
			  estadopago.estadopago_valor AS monto
			FROM
			  estadopago
			  INNER JOIN subcontratopartida ON (estadopago.subcontratopartida_id = subcontratopartida.subcontratopartida_id)
			  INNER JOIN subcontrato ON (subcontratopartida.subcontrato_id = subcontrato.subcontrato_id)
			WHERE
			  subcontrato.proyecto_id = $idProyecto AND 
			  subcontratopartida.presupuestopartida_id = $idPartida AND 
			  estadopago.estadopago_fecha <= '$fechaActual' AND
			  subcontrato.subcontrato_id = $idRecurso  ";
	$resultados= $base8->Execute($sql);
	$cuenta_registros=$resultados->RecordCount();
	$results= $base8->GetArray($sql);
	//print $sql;
?>	
	

			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			    <tr>
					<th width="50%" align="center">Fecha</th>
					<th width="50%" align="center">Monto</th>
				</tr>
<?php 						 
			////////////////////////////////////LISTADO COMPLETO		 
			foreach($results AS $result) 
			{	
?>						     
              <tr height="25">
			       <td class="total" align="center"><?=$result['estadopago_fecha']?></td>
				   <td class="total" align="right"><?=formatoNumero2($result['monto'],3)?></td>
			  </tr>
<?php 		$suma = $suma + $result['monto'];  
			}
?>
			 <tr height="25">
			       <th align="right" colspan="7"><?=formatoNumero2($suma,3)?></th>
			  </tr>
			  <tr height="25">
			       <th align="center" colspan="7">Total de Registros: <?=$cuenta_registros?></th>
			  </tr>	
			</table>

			</fieldset>	
<?php 	
}
	
?>