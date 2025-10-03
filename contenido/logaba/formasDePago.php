<?PHP
//$base4->debug= true;
class buscar{
   var $var2temp; 
   
   function busqueda($var2){
			return $this->var2temp = "%$var2%";     
   }
}


$buscar_now = new buscar();

$sql="	SELECT 
		  `formapago`.formapago_id,
		  `formapago`.formapago_nombre,
		  `formapago`.formapago_dias
		FROM
		  `formapago`";
$sql.=" WHERE `formapago`.formapago_nombre LIKE '".$buscar_now->busqueda($_POST['var2temp'])."'";
$resultado= $base2->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base2->GetArray($sql);

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];


$contenido.='<div class="hero-unit">
			 <p>Formas de Pago</p>
             <center>             
             <form id="form2" ACTION="?go=formasDePago" METHOD=POST >
			 Buscar Por:
			 <input type="text" class="cajas_form" name="var2temp" size="20" value="'.$_POST['var2temp'].'">
			 <button class="btn btn-primary" type="submit" name="viewnotes"><i class="icon-search icon-white"></i> Buscar</button>
             </form>
			 <br>';
	 	 
$contenido.='<table width="100%"><tr><td align="left">
             <form id="form5" action="?go=operacionFormasDePago" method="post" >
             <button class="btn btn-primary" type="submit"><i class="icon-plus icon-white"></i> Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr></table>
			 ';		
		 			 
$contenido.='<center><table class="table table-bordered table-striped">
               <tr>
				  <th width="15%" style="text-align: center">Codigo</th>
                  <th width="40%" style="text-align: center">Nombre</th>
				  <th width="25%" style="text-align: center">Dias</th>
				  <th width="15%"></th>
               </tr>
               <tbody>';
  
foreach($results AS $result)
{
$contenido.=' <tr >
                   <td style="text-align: center">'.$result['formapago_id'].' </td>
                   <td style="text-align: left">'.$result['formapago_nombre'] .' </td>
				   <td style="text-align: center">'.$result['formapago_dias'].' </td>
				   
				   <td style="text-align: center">';
				   
$contenido.='	   <form id="form3" action="?go=operacionFormasDePago" method=post >
                   <button class="btn btn-primary" type="submit"><i class="icon-edit icon-white"></i> Modificar</button>
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['formapago_id'].'">';
				   
$contenido.='	   </form>
                   </td>				   
				   </tr>';
}

$contenido .='</tbody>';

$contenido .='<tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  '. $cuenta_registros . '</td>
			  </tr></table>
			  </div>';	

?>