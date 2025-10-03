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

<p>Extension de Arriendo</p>

<table class="table table-bordered table-striped">
    <tr >
	  		<th colspan="6" style="text-align: center"></th>
	  		<th colspan="2" width="14%" style="text-align: center">Dias</th>
			<th width="5%" style="text-align: center"></th>
			<th width="5%" style="text-align: center"></th>
			<th width="5%" style="text-align: center"></th>
	</tr>
    <tr >
	  		<th width="5%"  style="text-align: center">Folio</th>
	  		<th width="20%" style="text-align: center">Arriendo</th>
			<th width="8%"  style="text-align: center">O.C.</th>
			<th width="7%"  style="text-align: center">Valor Dia</th>
			<th width="15%" style="text-align: center">Fecha Desde/Hasta</th>
			<th width="10%" style="text-align: center">Periodo</th>
			<th width="7%"  style="text-align: center">Arriendo</th>
			<th width="7%"  style="text-align: center">Restantes</th>
			<th width="10%" style="text-align: center">Solicitud Extension</th>
			<th width="5%"  style="text-align: center"></th>
			<th width="10%"  style="text-align: center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
	 
	 $sql="SELECT COUNT(solicitudarriendo_id) FROM `solicitudarriendo` WHERE  arriendo_id = ".$result['arriendo_id']." AND solicitudarriendo_estado < 2";
     $cantidad= $base8->GetOne($sql);
	 
	 if($cantidad > 0 ){ $imagen='<i class="icon-ok"></i>'; }
	 else{  $imagen='<i class="icon-remove"></i>'; }

?>
  <tr>
       <td style="text-align: center" ><?=$result['arriendo_id']; ?></td>
	   <td style="text-align: left" ><?=$result['arriendo_nombre']; ?> </td>
	   <td style="text-align: center" ><?=$result['ordencompra_id']; ?> </td>
	   <td style="text-align: right" ><?=formatoNumero($result['arriendo_valordia']); ?></td>
	   <td style="text-align: center" ><?=$result['arriendo_fdesde']; ?> / <?=$result['arriendo_fhasta']; ?></td>
	   <td style="text-align: left" ><?=$result['arriendoperiodo_nombre']; ?></td>
	   <td style="text-align: center" ><?=$result['dias']; ?></td>
	   <td style="text-align: center" ><?=$result['diasRest']; ?></td>
	   <td style="text-align: center" ><?=$imagen; ?></td>
	   <td style="text-align: center"><a href="pdfArriendo.php?id_get=<?= $result['arriendo_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a> </td>
       <td style="text-align: center"><? if($cantidad == 0 ){ ?><button class="btn btn-primary" type="button" onclick="javascript:ventana(68,<?= $result['arriendo_id']; ?>)"><i class="icon-plus icon-white"></i></button><? } ?></td>
 </tr>
<?	

     }
	
?>
<tr>
       <td style="text-align: center" colspan="11">Numero de registros encontrados: <?=$cuenta_registros?></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxArriendosSolicitud.php'); ?>


<?
}
?>
