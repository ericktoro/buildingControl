<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
	 if (isset($_REQUEST['idProceso']))
     {
          $idProceso = $_REQUEST['idProceso'];
	 }
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion'];
	 }
	 
	 $idProyecto=$_COOKIE['Obra'];
	 
	 if($opcion == undefined){ $opcion = 0; }
	 if($opcion == 0){

		$sql = "SELECT empresa_nombre, empresa_codigo FROM empresa ORDER BY empresa_nombre";
		$menu_proyectos = $base3->Execute($sql);	
		//if ($opcion!="nuevo"){		
		$sql = "SELECT `empresa`.empresa_nombre
				FROM `".$prefijo."GESPRO`.`proyecto`
				  INNER JOIN `empresa` ON (`".$prefijo."GESPRO`.`proyecto`.empresa_codigo = `empresa`.empresa_codigo)
				WHERE `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";		
		$nombreProyecto=$base3->GetOne($sql);
		//print $sql;
		$sql = "SELECT retiro_nombre, retiro_id FROM retiro ORDER BY retiro_nombre";
		$menu_retiros = $base2->Execute($sql);	
		//if ($opcion!="nuevo"){		
		$sql = "SELECT retiro_nombre FROM retiro WHERE retiro_id = ".$resultados['proyecto_codigo'];		
		$nombreRetiro=$base2->GetOne($sql);
		
		$sql=" SELECT 
				  solicitudmaterialvisacion.solicitudmaterialvisacion_comentario
				FROM
				  detallesolicitudmaterial
				  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra ON (detallesolicitudmaterial.detallesolicitudmaterial_id = ".$prefijo."LOGABA.detalleprocesocompra.detallesolicitudmaterial_id)
				  INNER JOIN solicitudmaterial ON (detallesolicitudmaterial.solicitudmaterial_id = solicitudmaterial.solicitudmaterial_id)
				  INNER JOIN solicitudmaterialvisacion ON (solicitudmaterial.solicitudmaterial_id = solicitudmaterialvisacion.solicitudmaterial_id)
				WHERE
				  ".$prefijo."LOGABA.detalleprocesocompra.procesocompra_id = $idProceso AND
				  solicitudmaterialvisacion.solicitudmaterialvisacion_comentario != 'Se Genera Proceso de Compra' AND
				  solicitudmaterialvisacion.solicitudmaterialvisacion_comentario != ''";
		$comentarios=$base8->GetArray($sql);

		foreach ($comentarios as $comentario) {
		
		$comentariox.= $comentario['solicitudmaterialvisacion_comentario'].', ';
		
		}
		
//se empieza a armar la tabla:
?>

<br>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
	  		<td width="20%" align="left">Facturar a:</td>
			<td width="80%" align="left"><?= $menu_proyectos->GetMenu('proyecto_codigo',$nombreProyecto,false,'','','id="proyecto_codigo"') ?></td>
	</tr>
	<tr height="25">
	  		<td width="20%" align="left">Retiro:</td>
			<td width="80%" align="left"><?= $menu_retiros->GetMenu('retiro_codigo',$nombreRetiro,false,'','','id="retiro_codigo"') ?></td>
	</tr>
	<tr height="25">
	  		<td width="20%" align="left">Observaciones:</td>
			<td width="80%" align="left"><textarea rows="3" cols="38" id="observacion"><?=$comentariox; ?></textarea>
			</td>
	</tr>
	<tr height="25">
			<td width="100%" align="center" colspan="2"><button class="btn btn-primary" type="button" id="ordenCompra" onclick="generarOrdenCompra(<?=$idProceso;?>)"><i class="icon-ok icon-white"></i> Generar</button>
			</td>
	</tr>

</table>

<?
}
else{
$imagenPdf=IMAGENES_DIR."pdf.png";
?><br><br><br><br><br>
	<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
			<td width="100%" align="center">Orden(es) Genereda(s) - <a href="reporteOrdenCompraPdf.php?idProceso=<?=$idProceso?>"><img src="<?=$imagenPdf; ?>" alt="PDF" border="0" width="35" height="35" /></a></td>
	</tr>
	</table>
<?php 
}	
}
?>
