<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['idArriendo']))
     {
          $idArriendo = $_REQUEST['idArriendo'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 
	 session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
	 $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
     $perfilCodigo=$base->GetOne($sql);
	 

	 $sql=" SELECT *,
			  date_format(arriendocontrol_fdesde, '%d-%m-%Y') AS arriendocontrol_fdesde,
			  date_format(arriendocontrol_fhasta, '%d-%m-%Y') AS arriendocontrol_fhasta,
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre, 
			   DATEDIFF(arriendocontrol_fhasta,arriendocontrol_fdesde) + 1 dias
			FROM
			  `".$prefijo."LOGPRE`.`presupuestopartida`
			  INNER JOIN arriendocontrol ON (`".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id = arriendocontrol.presupuestopartida_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			WHERE
			  arriendo_id = $idArriendo
			ORDER BY
			  arriendocontrol_fdesde";

	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);
	 
	 $sql = "select arriendo_nombreArchivo from arriendo where arriendo_id = $idArriendo";
	 $archivoArriendo = $base8->GetOne($sql);
?>
<p>Detalle Control</p>

<table class="table table-bordered table-striped">
 	<tr>
	  		<th width="13%" style="text-align: center">Desde</th>
	  		<th width="13%" style="text-align: center">Hasta</th>
	  		<th width="20%" style="text-align: center">Partida</th>
			<th width="13%" style="text-align: center">Dias de Consumo</th>
			<th width="7%" style="text-align: center">Comprobante</th>
			<th width="7%" style="text-align: center"></th>
			<th width="7%" style="text-align: center; border-left: 0"></th>
			<th width="7%" style="text-align: center; border-left: 0"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result){   	
     
?>
	<tr height="20">
		<td style="text-align: center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['arriendocontrol_fdesde']; ?></td>
	    <td style="text-align: center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['arriendocontrol_fhasta']; ?></td>
	    <td class="total" align="left" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['partida_nombre']; ?></td>
	    <td style="text-align: center" id="diasConsumo" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['dias']; ?></td>
	    <td style="text-align: center"><a href="pdfArriendoConsumo.php?id_get=<?= $result['arriendocontrol_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a> </td>
        <td style="text-align: center"><? if((($perfilCodigo == 40 && $result['arriendocontrol_estado']==0) || ($perfilCodigo == 60 && $result['arriendocontrol_estado']==1)  || ($perfilCodigo == 10)) && $result['arriendocontrol_estado'] < 2 && $archivoArriendo !=""){?>
	        	<button class="btn btn-primary" onclick="aprobacionArriendo(<?=$result['arriendocontrol_id'].",".$result['arriendo_id'].",".$perfilCodigo?>)"  data-toggle="tooltip" title="Visar">
	        		<i class="icon-ok icon-white"></i>
	        	</button>
	        <?}?>
        </td>
        <td style="text-align: center"><? if($perfilCodigo == 10 || $perfilCodigo == 190 || $perfilCodigo == 210) { ?>
			<button class="btn btn-primary" type="button" onclick="eliminarArriendoControl(<?= $result['arriendocontrol_id']; ?>,<?= $result['arriendo_id']; ?>)"  data-toggle="tooltip" title="Eliminar">
				<i class="icon-minus icon-white"></i>
			</button><? } ?>
		</td>
	    <td style="text-align: center"><? if($perfilCodigo == 10 || $perfilCodigo == 40 || $perfilCodigo == 60 || $perfilCodigo == 190 || $perfilCodigo == 210) { ?>
	    	<button class="btn btn-primary" type="button" onclick="ventana(91,<?= $result['arriendocontrol_id']; ?>,<?= $result['arriendo_id']; ?>)" data-toggle="tooltip" title="Editar">
	    		<i class="icon-edit icon-white"></i>
	    	</button><?}?>
	    </td>       
	</tr>
	<?}?>
</table>	
<? include_once('paginacionTablaAjaxArriendos.php'); ?>
</fieldset>
<?
}
?>

<div id="window_principal" class="dialog" style="left: 700px; top: 300px; z-index: 52; width: 514px; height: 172px; overflow: visible; display: none">
	<div onclick="cancelarVisacion()" id="window_principal_close" class="alphacube_close"></div>
    <table class="top table_window" id="window_principal_row1">
	    <tbody>
	    	<tr>
	    		<td class="alphacube_nw top_draggable"></td>
	    		<td class="alphacube_n">
	    			<div class="title_window alphacube_title" id="window_principal_top">Visar Arriendo</div>
	    		</td>
	    		<td class="alphacube_ne top_draggable"></td>
	    	</tr>
	    </tbody>
	</table>
	<table class="mid table_window" id="window_principal_row2">
		<tbody>
			<tr>
				<td class="alphacube_w"></td>
				<td valign="top" class="alphacube_content" id="window_principal_table_content">
					<div id="contenidoVisacionArriendo"></div>
				</td>
				<td class="alphacube_e"></td>
	        </tr>
	    </tbody>
	</table>
	<table class="bot table_window" id="window_principal_row3">
		<tbody>
			<tr>
				<td class="alphacube_sw bottom_draggable"></td>
				<td class="alphacube_s bottom_draggable">
					<div class="status_bar" id="window_principal_bottom">
						<span style="float:left; width:1px; height:1px"></span>
					</div>
				</td>
				<td id="window_principal_sizer" class="alphacube_sizer"></td>
			</tr>
		</tbody>
	</table>
</div>
<div id="fondoPrincipal" style="z-index: 1"></div>

