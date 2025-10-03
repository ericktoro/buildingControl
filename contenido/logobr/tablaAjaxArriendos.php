<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
       
	 if (isset($_REQUEST['busqueda']))
     {
          $busqueda = $_REQUEST['busqueda'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 
	 $fechaActual=date('Y-m-d');
	 
	 session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
	 $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
     $perfilCodigo=$base->GetOne($sql);
     //print $perfilCodigo;
     //paginar
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
     
	 $sql="SELECT *, date_format(arriendo_fdesde,'%d-%m-%Y') AS arriendo_fdesde
	 	   , date_format(arriendo_fhasta,'%d-%m-%Y') AS arriendo_fhasta
	 	   , arriendoperiodo.arriendoperiodo_nombre, 
		   DATEDIFF(arriendo_fhasta,arriendo_fdesde) + 1 dias, 
		   DATEDIFF(arriendo_fhasta,'$fechaActual') + 1 diasRest
			FROM arriendo  
			INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id = arriendoperiodo.arriendoperiodo_id) 
			WHERE arriendo_nombre LIKE '%$busqueda%' AND proyecto_id = '$idProyecto' 
			AND arriendo_estado = 1   
			ORDER BY arriendo_nombre";
	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 
	 
	 
    //<a href="javascript:ventana(66)">.</a>
?>

<p>Detalle Ingresado</p>
<input type="hidden" id="usuario" value="<?=$nombreUsuario?>" />
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
<tr><td align="left">
		 <button class="btn btn-primary" type="button" onclick="javascript:ventana(66)"><i class="icon-plus icon-white"></i> Nuevo</button>
	</td>
</tr>
</table>

<table class="table table-bordered table-striped" >
    <tr>
	  		<th colspan="6" style="text-align: center"></th>
	  		<th colspan="2" width="14%" style="text-align: center">Dias</th>
			<th colspan="4" width="10%" style="text-align: center"></th>
	</tr>
    <tr height="20">
	  		<th width="5%" style="text-align: center">Folio</th>
	  		<th width="17%" style="text-align: center">Arriendo</th>
			<th width="6%" style="text-align: center">O.C.</th>
			<th width="5%" style="text-align: center">Valor Dia</th>
			<th width="10%" style="text-align: center">Fecha Desde/Hasta</th>
			<th width="8%" style="text-align: center">Periodo</th>
			<th width="7%" style="text-align: center">Arriendo</th>
			<th width="7%" style="text-align: center">Restantes</th>
			<th width="7%" style="text-align: center">Guía De Despacho</th>
			<th width="5%" style="text-align: center">Comprobante</th>
			<th width="8%" style="text-align: center"></th>
			<th width="8%" style="text-align: center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
     
?>
  <tr height="20">
       <td style="text-align: center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['arriendo_id']; ?></td>
	   <td style="text-align: left" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['arriendo_nombre']; ?> </td>
	   <td style="text-align: center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['ordencompra_id']; ?> </td>
	   <td style="text-align: right" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)">$<?=formatoNumero($result['arriendo_valordia']); ?></td>
	   <td style="text-align: center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['arriendo_fdesde']; ?> / <?=$result['arriendo_fhasta']; ?></td>
	   <td style="text-align: left" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['arriendoperiodo_nombre']; ?></td>
	   <td style="text-align: center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['dias']; ?></td>
	   <td style="text-align: center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['diasRest']; ?></td>
	   <td style="text-align: center"><?if($result['arriendo_nombreArchivo']){?><a href="repositorio/<?=$result['arriendo_nombreArchivo']?>" target="_blank"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a><?}?> </td>
	   <td style="text-align: center"><a href="pdfArriendo.php?id_get=<?=$result['arriendo_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a> </td>
       <td style="text-align: center"><? if($perfilCodigo == 10 || $perfilCodigo == 190 || $perfilCodigo == 210) { ?><button class="btn btn-primary" type="button" id="buscar" onclick="eliminarArriendo(<?= $result['arriendo_id']; ?>,<?= $pagina; ?>)"><i class="icon-minus icon-white"></i></button><? } ?></td>
       <td style="text-align: center"><button class="btn btn-primary" data-toggle="modal" type="button" onclick="guardarArchivo(<?=$result['arriendo_id']?>,0)">Subir Guía</button></td>
  </tr>
<?	

     }
	
?>
<tr height="25">
       <td style="text-align: center" colspan="12">Numero de registros encontrados: <?=$cuenta_registros?></td>
  </tr>
</table>	
</div>
<? include_once('paginacionTablaAjaxArriendos.php'); ?>


<?
}
?>

<form id="formArchivo" enctype="multipart/form-data" action="administrador.php?go=adjuntarArchivo"  method="post" class="modal hide overlay in" >
    <div class="modal-header">
        <a data-dismiss="modal" onclick="ocultarFormArchivo()" class="close">×</a>
        <h3>Adjuntar guía de despacho</h3>
     </div>
     <div style="margin: 5%">
         <input type="file"  class="input-medium search-query" id="archivo" name="archivo" value="">	 
         <input type="hidden" id="idHidden" name="idHidden">             
    </div>
    <div class="modal-footer">
    	<input type="submit" value="Guardar" class="btn btn-primary" />
    	<input type="hidden" value="arriendos" id="vieneDe" name="vieneDe" />
        <a onclick="ocultarFormArchivo()" data-dismiss="modal" class="btn">Cerrar</a>
	</div>
</form>	
<div id="fondo"></div>

