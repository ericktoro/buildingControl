<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	 if (isset($_REQUEST['var2temp']))
     {
          $var2temp = $_REQUEST['var2temp'];
     }	
	 if (isset($_REQUEST['start_date']))
     {
          $start_date = $_REQUEST['start_date'];
     }
 	 if (isset($_REQUEST['end_date']))
     {
          $end_date = $_REQUEST['end_date'];
     }
	      
	 $idProyecto=$_COOKIE['Obra'];
	 
	 //print $idProveedor;
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	 
		
		
//if($var2temp != '' || ($start_date != '' && $end_date != '' )){
$sql="SELECT m.*, date_format(m.movimientobodega_digitacion,'%d-%m-%Y') AS movimientobodega_digitacion, 
	  t.tipomovimiento_nombre, t.tipomovimiento_es 
	  FROM movimientobodega m 
	  JOIN tipomovimiento t ON m.tipomovimiento_id = t.tipomovimiento_id 
	  WHERE m.proyecto_id = '$idProyecto' ";
if($var2temp != ''){ $sql.=" AND (movimientobodega_foliodoc = '".$var2temp."' OR ordencompra_id = '".$var2temp."') "; }
if($start_date != '' && $end_date != ''){ $sql.=" AND date_format(m.movimientobodega_digitacion,'%Y-%m-%d') >= '".$start_date."' AND date_format(m.movimientobodega_digitacion,'%Y-%m-%d') <= '".$end_date."'"; }
 $sql.=" ORDER BY movimientobodega_fecha DESC";
$resultado= $base8->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
//print $sql;
//}
?>
		
         <br><br>		 
		 <table class="table table-bordered table-striped">
		 	
<?				  
if($var2temp != '' || ($start_date != '' && $end_date != '' )){
?>
                <tr>
				  <th width="100%" style="text-align: right" colspan="7"> 
				  	       <a href="informeBodega.php?var2temp=<?=$var2temp?>&start_date=<?=$start_date?>&end_date=<?=$end_date?>"><img src="<?=IMAGENES_DIR?>pdf.png" width="45px" height="45px" border="0" /></a>
                           <a href="contenido/logobr/exportaciones/informeValesBodegaExcel.php?var2temp=<?=$var2temp?>&start_date=<?=$start_date?>&end_date=<?=$end_date?>"><img src="<?=IMAGENES_DIR?>xls.png" width="45px" height="45px" border="0" /></a>
                  </th>
				</tr>
<?php 
}		
?>		

               <tr>
				  <th width="10%" style="text-align: center">N Folio</th>
                  <th width="20%" style="text-align: center">Documento</th>
                  <th width="20%" style="text-align: center">Tipo</th>
				  <th width="20%" style="text-align: center">Fecha</th>
				  <th width="10%" style="text-align: center">Guía de Despacho</th>
				  <th width="10%"></th>
				  <th width="10%"></th>
			   </tr>

<?php                

foreach($results AS $result)
{
if($result['tipomovimiento_es'] == 'E'){ $tipos='ENTRADA'; }
else {$tipos='SALIDA'; }
$movimiento_archivo = $result['movimientobodega_archivo'];
if($movimiento_archivo != ""){
	$movimiento_archivo = utf8_encode($movimiento_archivo);
	$movimientoArchivoDescarga = '<a href="repositorio/'.$movimiento_archivo.'" target="_blank"><img src="'.IMAGENES_DIR.'pdf.png" width="25px" height="25px" border="0" /></a>';
}else{
	$movimientoArchivoDescarga = "";
}
?>		
      <tr >
           <td style="text-align: center"><?=$result['movimientobodega_foliodoc']?></td>
           <td style="text-align: left"><?=$result['tipomovimiento_nombre'] ?> </td>
           <td style="text-align: left"><?=$tipos?></td>
		   <td style="text-align: center"><?=$result['movimientobodega_digitacion']?></td>
		   <td style="text-align: center"><?=$movimientoArchivoDescarga?></td>
		   <td style="text-align: center"><a href="valeBodega.php?id_get=<?=$result['movimientobodega_id'] ?>"><img src="<?=IMAGENES_DIR?>pdf.png" width="25px" height="25px" border="0" /></a></td>
		   <td style="text-align: center"><?if($tipos=="ENTRADA"){?><button class="btn btn-primary" data-toggle="modal" type="button" onclick="guardarArchivo(<?=$result['movimientobodega_id']?>,0)"><i class="icon-arrow-up icon-white"></i> Subir Guia Desp.</button><?}?></td>
		   <input type="hidden" id="id<?=$result['movimientobodega_id']?>" value="<?=$result['movimientobodega_id']?>"/>
	  </tr>
<?php 

}
?>

             <tr><td class="total" colspan="7" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
		
<?php  include_once('paginacionTablaAjaxValesImprimir.php'); ?> 


<?

}

?>

<form id="formArchivo" enctype="multipart/form-data" action="administrador.php?go=adjuntarArchivo"  method="post" class="modal hide overlay in" >
    <div class="modal-header">
        <a data-dismiss="modal" onclick="ocultarFormArchivo()" class="close">×</a>
        <h3>Adjuntar guía de despacho</h3>
     </div>
     <div style="margin: 5%">
         <input type="file" id="archivo" name="archivo" value="">
         <input type="hidden" id="idHidden" name="idHidden">             
    </div>
    <div class="modal-footer">
    	<input type="submit" value="Guardar" class="btn btn-primary" />
        <a onclick="ocultarFormArchivo()" data-dismiss="modal" class="btn">Cerrar</a>
	</div>
</form>	
<div id="fondo"></div>