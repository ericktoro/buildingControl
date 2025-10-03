<?PHP
//$base2->debug= true;

$id_get=$_GET['id_get'];

$sql="SELECT * 
	  FROM solicitudmaterialvisacion
	  WHERE solicitudmaterial_id = '$id_get'";
$results= $base8->GetArray($sql);		 	
			 
$contenido='
			<table class="table table-bordered table-striped">
               <tr>
				  <th style="text-align: center" width="10%">Codigo</th>
                  <th style="text-align: center" width="30%">Comentario</th>
                  <th style="text-align: center" width="30%">Usuario</th>
               </tr> ';
   
foreach($results AS $result)
{
		if($result['solicitudmaterialvisacion_comentario'] != ""){
$contenido.=' <tr>
                   <td style="text-align: center">'.$result['solicitudmaterialvisacion_id'].' </td>
                   <td style="text-align: left">'.$result['solicitudmaterialvisacion_comentario'] .' </td>
				   <td style="text-align: left">'.$result['usuario_id'] .' </td>
				   </tr>';
		}
}

$contenido .='</table>';	


			  
			  


?>