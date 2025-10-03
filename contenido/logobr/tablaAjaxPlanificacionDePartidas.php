<?php
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	
	//paginar
	 	$TAMANO_PAGINA = 20;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
	
	$sql="
			SELECT p.partida_nombre,
		       pp.presupuestopartida_id
		FROM presupuestopartida AS pp
		     JOIN partida AS p ON pp.partida_id = p.partida_codigo
		     JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
		WHERE pr.proyecto_codigo = '$idProyecto' AND
		      presupuesto_version =
		      (SELECT MAX(presupuesto_version) FROM presupuesto WHERE proyecto_codigo =
		       '$idProyecto')
		ORDER BY p.partida_nombre
	";
    $resultas= $base4->Execute($sql);
	$cuenta_registros=$resultas->RecordCount();
	$results= $base4->GetArray($sql);	
   
?>


<table width="60%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="20">
	  		<th width="25%">Planificar</th>
	  		<th width="75%">Partida</th>
	</tr>
<?     
 	 $x=0;
	 ////////////////////////////////////LISTADO COMPLETO////////////////////////////		 
     foreach($results AS $result) 
     {		
		?>
		<tr height="20">
		           <td class="total" align="center">
		           		<input type="checkbox" value="<?=$result['presupuestopartida_id'];?>" name="partida" id="partida"
		           </td>
		           <td class="total" align="left">
		           		<?=$result['partida_nombre'];?>
		           </td>	
		</tr>		  
		<?php 	
		$x++;
     }
?>
        <tr><td colspan="2" align="center"><input type="button" value="Siguiente >>" onclick="cargarPlanificacionDetalle();"></td></tr>
        <tr><td colspan="2" align="center" height="25" class="total">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr>
</table>	
<?
//include_once('logobr/paginacionTablaAjaxPlanificacionDePartidas.php');
}
?>