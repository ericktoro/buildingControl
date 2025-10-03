<?
//$base4->debug= true;
//creacion de objeto para validacion


//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$proveedor_replegal=$_POST['proveedor_replegal'];
$proveedor_repleg_rut=$_POST['proveedor_repleg_rut'];
$proveedor_repleg_rut_dv=$_POST['proveedor_repleg_rut_dv'];
$proveedor_id=$_POST['proveedor_id'];

///////////////////////////////////// Operaciones ////////////////////////////////////

//modificacion Usuario
if($operacion=="Modificar"){
	$sql="UPDATE proveedor SET proveedor_replegal = '$proveedor_replegal', proveedor_repleg_rut = '$proveedor_repleg_rut', 
		  proveedor_repleg_rut_dv = '$proveedor_repleg_rut_dv' 
		  WHERE proveedor_id = '$proveedor_id'";
	$base9->Execute($sql);
	//header("Location: ?go=proveedores");
}

///////////////////////////////////// Opciones ////////////////////////////////////
//if ($opcion=="nuevo"){
    $boton='<button class="btn btn-primary" id="guarda" type="submit" onclick="javascript:history.go(-1);"><i class="icon-ok icon-white"></i> Modificar</button>
		    <input name="operacion" type="hidden" class="boton" value="Modificar" />';	
    $titulo="Editar ";
	//$numeroFolio=0;
	//$ordenCompra=0;
//}
/*
if ($opcion=="modificar"){
	$sql="SELECT * FROM proveedor WHERE proveedor_rut = '$id_get'";
	$results=$base9->GetRow($sql);
	$boton='<input type="submit" value="Modificar" class="boton" />
			<input name="operacion" type="hidden" class="boton" value="Modificar" />';		
	$titulo="Modificacion de ";
	$disabled2='onKeyDown="return false"';
}
*/

$sql = "SELECT 
		  `proveedor`.proveedor_nombre,
		  `proveedor`.proveedor_id
		FROM
		  `proveedor`
		ORDER BY
		  `proveedor`.proveedor_nombre";
		$menuProveedor = $base9->Execute($sql);	

	//print 'ddd'.$results['proveedor_estado'];
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido='
            <div class="hero-unit">
			<p>'.$titulo.'subcontratista</p>
            <form id="validacion" name="form1" method="post" action="?go=editarDatosSubcontratista" >
			<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" align="center">

  			<tr height="25">
				<td width="100%" align="center" colspan="2">'.$menuProveedor->GetMenu('proveedor_id',$nombreComuna,true,'','','id="proveedor_id" '.$disabled.'').'   
				                                            <button class="btn btn-primary" type="button" onclick="ventana(46)"><i class="icon-search icon-white"></i> Buscar</button>
				                                            <button class="btn btn-primary" type="button" onclick="cargarDatosSubcontratista()"><i class="icon-ok icon-white"></i> Cargar Datos</button></td>
  			</tr>  
			
			<tr height="25">
    			<td width="40%" align="right">Nombre Representante Legal  </td>
    			<td width="60%" align="left"><input name="proveedor_replegal" type="text" id="proveedor_replegal" value="'.$results['proveedor_replegal'].'" '.$disabled.' size="32"/>
			</tr>
			
			<tr height="25">
    			<td width="40%" align="right">Rut Representante Legal</td>
    			<td width="60%" align="left"><input name="proveedor_repleg_rut" class="input-medium" type="text" id="proveedor_repleg_rut" value="'.$results['proveedor_repleg_rut'].'" size="10" '.$disabled.'/>
      			  							 - <input name="proveedor_repleg_rut_dv" class="input-mini" type="text" id="proveedor_repleg_rut_dv" size="2" value="'.$results['proveedor_repleg_rut_dv'].'" '.$disabled.'/>(Rut Sin Puntos, Ej: 96990630)</td> 
  			</tr> 

			<tr align="center"  height="25">
    			<td width="100%" colspan="2">
      			'.$boton.'
	             <button class="btn btn-primary" type="button" onclick="javascript:history.go(-1);"><i class="icon-refresh icon-white"></i> Cancelar</button>
				</td>
  			</tr>
			</table
			</div>';
  
?>