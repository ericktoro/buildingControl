<?
//$base3->debug= true;

if (isset($_GET['ordencompra_id'])) { $ordencompra_id = $_GET['ordencompra_id']; }
else { $ordencompra_id = $_POST['ordencompra_id']; }

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=nuevo;
$empresa_codigo=$_POST["empresa_codigo"];

///////////////////////////////////// Operaciones ////////////////////////////////////
//eliminacion Usuario
if($operacion=="Guardar"){	
	$sql="UPDATE ordencompra SET ordencompra_facturar = $empresa_codigo WHERE ordencompra_id = $ordencompra_id";
	$base2->Execute($sql);
   // header("Location: ?go=proveedores");
  
 	
}


///////////////////////////////////// Opciones ////////////////////////////////////

    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
		    <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";


$sql = "SELECT empresa_nombre, empresa_codigo FROM `empresa` ORDER BY empresa_nombre";
$menuEmpresa = $base3->Execute($sql);	

$sql = "SELECT 
		  empresa.empresa_nombre
		FROM
		  `".$prefijo."LOGABA`.`ordencompra`
		  INNER JOIN empresa ON (`".$prefijo."LOGABA`.`ordencompra`.ordencompra_facturar = empresa.empresa_codigo)
		WHERE
		  `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id = $ordencompra_id";
$nombreEmpresa = $base3->GetOne($sql);	



/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido='<br><br>
            <form id="validacion" name="form1" method="post" action="?go=facturarA" >
			<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" align="center">
  			<tr height="25">
  			
  			<input name="ordencompra_id" type="hidden" size="2" value="'.$ordencompra_id.'"/>
  			

  			<tr height="25">
    			<td  align="center">Facturar a * 
				'.$menuEmpresa->GetMenu('empresa_codigo',$nombreEmpresa,true,'','','id="empresa_codigo" class="validate-selection" '.$disabled.'').'      			</td>
  			</tr>  
 		
 			<tr align="center">
    			<td width="100%" >
      			'.$boton.'

				</td>
  			</tr>
			</table>';
  



















?>
