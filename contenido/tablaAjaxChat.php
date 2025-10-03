<?
//include ("../lib/config.php");
//$base5->debug=true;
//session_start();

if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

	if (isset($_REQUEST['destino']))
     {
          $destino = $_REQUEST['destino'];
		  //print $destino;
     }
     
	$sql="UPDATE msg SET chat_estado = 0 WHERE chat_destino = '$nombreUsuario' AND usuario_id = '$destino'";
	$base5->Execute($sql);     
     
$fecha=date('Y-m-d');
$sql = "SELECT temp_fecha, temp_hora FROM temp WHERE temp_usuario_id = '$nombreUsuario'";
$registros=$base5->GetRow($sql);

$sql = "SELECT * FROM msg WHERE (chat_destino = '$destino' AND usuario_id = '$nombreUsuario') OR 
		(usuario_id = '$destino' AND chat_destino = '$nombreUsuario') AND
		chat_fecha >= '".$registros[0]."' 
		ORDER BY chat_id DESC";
$results=$base5->GetArray($sql);
 //print $sql;
//se empieza a armar la tabla:
  
$contenido.='<div id="caja_chat">
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">';
	          $par ="even";    
     			foreach($results as $result)
     			{
$contenido.='	<tr>
	        		<td width="100%" align="left">'.$result['chat_hora'].' '.$result['usuario_id'].' dijo -> <strong>'.$result['chat_msg'].'</strong>
					</td>
	    		</tr>';
     			} 
$contenido.='</table>
			 </div>';
}
