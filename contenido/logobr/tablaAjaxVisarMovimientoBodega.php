<?php
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	$folioMovimiento = $_REQUEST['folioMovimiento'];
	
	$fechaHoy=date('Y-m-d');
	$idProyecto=$_COOKIE['Obra'];
	
	if($folioMovimiento>0)
	{
		//  print 'dd'.$folioMovimiento;
		$condicion=' AND  (movimientobodega.movimientobodega_id = '.$folioMovimiento.' OR  movimientobodega.movimientobodega_foliodoc = '.$folioMovimiento.')';
	}
	
	session_start();
    $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
	$sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
	$perfilCodigo=$base->GetOne($sql);
	
	if($perfilCodigo == 10){ $condicion.="AND movimientobodega.movimientobodega_estado != 5"; }
	if($perfilCodigo == 40){ $condicion.=" AND (movimientobodega.movimientobodega_estado = 0 OR movimientobodega.movimientobodega_estado = 3)"; }
	if($perfilCodigo == 60){ $condicion.=" AND movimientobodega.movimientobodega_estado = 1"; }
	
	
	
	
	
	$TAMANO_PAGINA =50;	 
	$pagina = $_REQUEST['pagina'];
	if ($pagina == 'undefined' || !$pagina) {
    $inicio = 0;
	$pagina=1;
	}
	else {
	$inicio = ($pagina - 1) * $TAMANO_PAGINA;
	}
	
	
	$sql="
	SELECT 
    movimientobodega.movimientobodega_id,
    movimientobodega.movimientobodega_digitacion,
    date_format(movimientobodega.movimientobodega_fecha,'%d-%m-%Y') as movimientobodega_fecha,
    movimientobodega.documento_id,
    movimientobodega.movimientobodega_foliodoc,
    movimientobodega.usuario_id,
	movimientobodega.movimientobodega_estado,
    movimientobodega.ordencompra_id,
    movimientobodega.tipomovimiento_id,
    movimientobodega.movimientobodega_archivo,
    `tipomovimiento`.tipomovimiento_nombre,
    `".$prefijo."finanzas`.`tipodocumento`.documento_nombre,
    `tipomovimiento`.tipomovimiento_es,
	 if(tipomovimiento_es='E','Entrada','Salida') as tipoMovimiento
	 FROM
     movimientobodegadetalle
    INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
    INNER JOIN `tipomovimiento` ON (movimientobodega.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
    INNER JOIN `".$prefijo."finanzas`.`tipodocumento` ON (movimientobodega.documento_id = `".$prefijo."finanzas`.`tipodocumento`.documento_codigo)
    WHERE
    movimientobodega.proyecto_id = $idProyecto  $condicion AND
    movimientobodega.movimientobodega_archivo != '' 
	GROUP BY movimientobodega.movimientobodega_id
	
	";
	// AND 
    //date_format(movimientobodega.movimientobodega_digitacion, '%Y-%m-%d') = '$fechaHoy' $condicion
	
	//print $sql;
	$resultado= $base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$tabla= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");	
?>   
	<input name="" type="hidden" id="user" value="<?=$nombreUsuario?>">
    <input name="" type="hidden" id="idObra" value="<?=$idProyecto?>">
    
    <br><br>
    <table class="table table-bordered table-striped">
    <tr>
        <th style="text-align: center">Folio Movimiento</td>
        <th style="text-align: center">Tipo Documento</td>
        <th style="text-align: center">Documento</td>
        <th style="text-align: center">Entrada / Salida</td>
        <th style="text-align: center">Orden Compra</td>
        <th style="text-align: center">Fecha Movimiento</td>
        <th style="text-align: center">Folio Documento</td>
        <th style="text-align: center">Guía de Despacho</td>	
        <th style="text-align: center">Detalle</td>
        <th style="text-align: center">Aprobar</td>
        <th style="text-align: center">Rechazar</td>
    <tr>
    <?
    foreach($tabla as $fila)
	{
		
		if($fila['movimientobodega_estado']==0)//visa jefe bodega
		{
			$opcion1='<button class="btn btn-primary" type="button" onclick="ventanaDialegs15(1,'.$fila['movimientobodega_id'].')"><i class="icon-ok icon-white"></i></button>';
			$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(97,2,'.$fila['movimientobodega_id'].')"><i class="icon-minus icon-white"></i></button>';
		}
		if($fila['movimientobodega_estado']==1)//visa profesional de obra
		{
			$opcion1='<button class="btn btn-primary" type="button" onclick="ventanaDialegs15(3,'.$fila['movimientobodega_id'].')"><i class="icon-ok icon-white"></i></button>';
			$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(97,4,'.$fila['movimientobodega_id'].')"><i class="icon-minus icon-white"></i></button>';
		}
		$movimiento_archivo = $fila['movimientobodega_archivo'];
		$movimiento_archivo = utf8_encode($movimiento_archivo);
		$movimientoArchivoDescarga = '<a href="repositorio/'.$movimiento_archivo.'" target="_blank"><img src="'.IMAGENES_DIR.'pdf.png" width="25px" height="25px" border="0" /></a>';
		?>
    <tr>
        <td style="text-align: center"><?=$fila['movimientobodega_id'];?></td>
        <td style="text-align: left"><?=$fila['tipomovimiento_nombre'];?></td>
        <td style="text-align: left"><?=$fila['documento_nombre'];?></td>
        <td style="text-align: left"><?=$fila['tipoMovimiento'];?></td>
        <td style="text-align: center"><?=$fila['ordencompra_id'];?></td>
        <td style="text-align: center"><?=$fila['movimientobodega_fecha'];?></td>
        <td style="text-align: center"><?=$fila['movimientobodega_foliodoc'];?></td>
        <td style="text-align: center"><?=$movimientoArchivoDescarga?></td>
       <td style="text-align: center">
                <a href="valeBodega.php?id_get=<?=$fila['movimientobodega_id'];?>"><img src="<?=IMAGENES_DIR?>pdf.png" width="25" height="25"/></a>   
       </td>  
        <td style="text-align: center"><?=$opcion1?></td>
        <td style="text-align: center"><?=$opcion2?></td> 
    <tr>
		<?
	}
	?>  
    <tr>
    	<th colspan="11" style="text-align: center">Registros Encontrados : <?=$cuenta_registros?></td>
    </tr>
    </table>
    <? /* include_once('paginarVisacionMovimientoBodega.php'); */ ?>
 
<?
}
?>   