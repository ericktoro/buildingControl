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
			  cajachica.cajachica_foliodocto,
			  cajachica.cajachica_monto as monto,
			  cajachica.cajachica_fecha,
			  cajachica.documento_id
			FROM
			  cajachica
			  INNER JOIN LOGABA.recurso ON (cajachica.recurso_id = LOGABA.recurso.recurso_id)
			WHERE
			  cajachica.proyecto_id = $idProyecto AND 
			  cajachica.cajachica_fecha <= '$fechaActual' AND 
			  cajachica.presupuestopartida_id = $idPartida AND 
			  cajachica.recurso_id = $idRecurso
			ORDER BY LOGABA.recurso.recurso_nombre";
	$resultados= $base8->Execute($sql);
	$cuenta_registros=$resultados->RecordCount();
	$results= $base8->GetArray($sql);
	//print $sql;
?>	
	

			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			    <tr>
					<th width="50%" align="center">Fecha</th>
					<th width="50%" align="center">Folio</th>
					<th width="50%" align="center">Monto</th>
				</tr>
<?php 						 
			////////////////////////////////////LISTADO COMPLETO		 
			foreach($results AS $result) 
			{	
?>						     
              <tr height="25">
			       <td class="total" align="center"><?=$result['cajachica_fecha']?></td>
			       <td class="total" align="center"><?=$result['cajachica_foliodocto']?></td>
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