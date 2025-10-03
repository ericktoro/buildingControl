<?
include("../../lib/config.php");
include("../../lib/funciones_BD.php");

//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['start_date']))
     {
          $start_date = $_REQUEST['start_date'];
     }
	 if (isset($_REQUEST['end_date']))
     {
          $end_date = $_REQUEST['end_date'];
     }
	 if (isset($_REQUEST['busqueda']))
     {
          $busqueda = $_REQUEST['busqueda'];
     }
	
     $idProyecto=$_COOKIE['Obra'];
	 	  
	 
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
     
	 $sql=" SELECT 
			  inventario.inventario_codigo,
			  DATE_FORMAT(inventario.inventario_fecha, '%d-%m-%Y') AS inventario_fecha,
			  inventario.inventario_estado,
			  inventario.usuario_codigo
			FROM
			  inventario
			WHERE
			  inventario.proyecto_codigo = $idProyecto AND
			  inventario.inventario_fecha >= '$start_date' AND 
			  inventario.inventario_fecha <= '$end_date'";
	 if($busqueda != ""){ $sql.=" AND inventario.inventario_codigo = '$busqueda' "; }	
	 $sql.="ORDER BY
			  inventario.inventario_codigo";
	 
	 //	print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql);



?>
<br><br>
<p>Detalle</p>


<table class="table table-bordered table-striped">
    <tr>
	  		<th width="5%" style="text-align: center">Folio</th>
			<th width="5%" style="text-align: center"></th>
			<th width="1%" style="text-align: center">VB</th>
			<th width="1%" style="text-align: center">VP</th>
			<th width="1%" style="text-align: center">VS</th>
			<th width="1%" style="text-align: center">VGC</th>
            <th width="1%" style="text-align: center">VCG</th>
			<th width="35%" style="text-align: center">Fecha</th>
			<th width="20%" style="text-align: center">Usuario</th>
	</tr>

<?     
     $x=1;
	 
 	 ////////////////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////////////////		 
     foreach($results AS $result) 
     {	

	 
	 if($result['inventario_estado'] == 1 || $result['inventario_estado'] == 2 || $result['inventario_estado'] == 4 || $result['inventario_estado'] == 6 || $result['inventario_estado'] == 8
	    || $result['inventario_estado'] == 10 || $result['inventario_estado'] == 12){ 
	    $vb='<i class="icon-ban-circle"></i>';
		$vp='<i class="icon-ban-circle"></i>';
		$vs='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vcg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['inventario_estado'] == 3){  
	 	$vb='<i class="icon-ok"></i>';
		$vp='<i class="icon-ban-circle"></i>';
		$vs='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vcg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['inventario_estado'] == 5){  
	 	$vb='<i class="icon-ok"></i>';
		$vp='<i class="icon-ok"></i>';
		$vs='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vcg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['inventario_estado'] == 7){  
	 	$vb='<i class="icon-ok"></i>';
		$vp='<i class="icon-ok"></i>';
		$vs='<i class="icon-ok"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vcg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['inventario_estado'] == 9){  
	 	$vb='<i class="icon-ok"></i>';
		$vp='<i class="icon-ok"></i>';
		$vs='<i class="icon-ok"></i>';
		$vgc='<i class="icon-ok"></i>';
		$vcg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['inventario_estado'] == 11){  
	 	$vb='<i class="icon-ok"></i>';
		$vp='<i class="icon-ok"></i>';
		$vs='<i class="icon-ok"></i>';
		$vgc='<i class="icon-ok"></i>';
		$vcg='<i class="icon-ok"></i>';
	 }

     
	 
?>
  <tr>
       <td style="text-align: center"><?=$result['inventario_codigo']; ?></td>
	   <td style="text-align: center"><a href="contenido/logobr/exportaciones/excelControlInventarioDetalle.php?inventario_codigo=<?= $result['inventario_codigo']?>"><img src="<?= IMAGENES_DIR ?>xls.png" width="25px" height="25px" border="0" /></a>  </td>
	   <td style="text-align: center"><?=$vb?></td>
	   <td style="text-align: center"><?=$vp?></td>
	   <td style="text-align: center"><?=$vs?></td>
	   <td style="text-align: center"><?=$vgc?></td>
	   <td style="text-align: center"><?=$vcg?></td>
	   <td style="text-align: center"><?=$result['inventario_fecha']; ?> </td>
	   <td style="text-align: center"><?=$result['usuario_codigo']; ?></td>

  </tr>
         
<?

     } 
	 
	 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	 
?>
 <tr height="20">
       <td  align="left" colspan="9">VB = Visacion Bodeguero</td>

  </tr>
  <tr height="20">
       <td  align="left" colspan="9">VP = Visacion Profesional</td>

  </tr>
  <tr height="20">
       <td  align="left" colspan="9">VS = Visacion Supervisor</td>

  </tr>
  <tr height="20">
       <td align="left" colspan="9">VGC = Visacion Gerente Construccion</td>

  </tr>
  <tr height="20">
       <td align="left" colspan="9">VCG = Visacion Control de Gestion</td>

  </tr>
</table>	
<?   include_once('paginacionTablaAjaxExaminadorControlInventario.php'); 
?>
</fieldset>

<?
}
?>
