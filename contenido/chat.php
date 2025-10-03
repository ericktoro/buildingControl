<?php
$fecha=date('Y-m-d');
$hora=date('H:i:s');
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

//$script_body='onload="refrescarTablaChat(\''.$usuarioId.'\'); refrescarDiv(\''.$usuarioId.'\')"';
//if ($usuarioId == ""){ $usuarioId="Todos"; }	
/*
function RestarHoras($hora,$hors)
{
	$horai=substr($hors,0,2);
	$mini=substr($hors,3,2);
	$segi=substr($hors,6,2);
	$horaf=substr($hora,0,2);
	$minf=substr($hora,3,2);
	$segf=substr($hora,6,2);
	$ini=((($horai*60)*60)+($mini*60)+$segi);
	$fin=((($horaf*60)*60)+($minf*60)+$segf);
	$dif=$fin-$ini;
	$difh=floor($dif/3600);
	$difm=floor(($dif-($difh*3600))/60);
	$difs=$dif-($difm*60)-($difh*3600); 
	//return date("H:i:s",mktime($difh,$difm,$difs));
	return $difh.$difm.$difs;
}

$fecha=date('Y-m-d');
$hora=date("H:i:s");

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
//print $nombreUsuario;

$sql="SELECT temp_usuario_id FROM temp WHERE temp_fecha = '$fecha'";
$sql.=" AND temp_usuario_id <> '$nombreUsuario' ORDER BY temp_usuario_id";
$results=$base5->GetArray($sql);
 
//se empieza a armar la tabla:
  
$chats.='<div id="caja_chat">
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr>
				<td width="100%" height="10%" valign="bottom" bgcolor='.$color6.'>Amigos Conectados</td>
			 </tr>';
	          $par ="even";    
     			foreach($results AS $result)
     			{
     				$cantidad=0;
				$sql = "SELECT MAX(chat_hora) FROM msg WHERE usuario_id = '".$result['temp_usuario_id']."'";
				$hors=$base5->GetOne($sql);
				
				$sql="SELECT COUNT(chat_destino) FROM msg WHERE chat_destino = '$nombreUsuario' AND usuario_id ='".$result['temp_usuario_id']."' AND chat_estado = 1 AND chat_fecha >= '$fecha'";
				$cantidad=$base5->GetOne($sql);
				
				//echo RestarHoras($hora,$hors); 
		      // if (RestarHoras($hora,$hors) > 0001 ){
			  // $icono='<img src="'.IMAGENES_DIR.'user.png" width="10px" height="10px" border="0" />';
			 //  }
			//   if (RestarHoras($hora,$hors) > 3000){
			//   $icono='<img src="'.IMAGENES_DIR.'user2.png" width="10px" height="10px" border="0" />';
			//   }
			//   if (RestarHoras($hora,$hors) > 5900){
			   $icono='<img src="'.IMAGENES_DIR.'user3.png" width="10px" height="10px" border="0" />';
		//	   }
$chats.='	<tr>
	        		<td width="100%" align="left">
						<a href="#" onClick="abrirChatPrivado(\''.$result['temp_usuario_id'].'\')" >'.$icono.' '.$result['temp_usuario_id'].'';
if($cantidad > 0){
$chats.='						('.$cantidad.')';
}
$chats.='			</a>
					</td>
	    		</tr>';
     			} 
$chats.='</table>
			 </div>';


/*
$chats='<table width="100%" height="200" border="0" bgcolor="'.$color7.'">
			 <tr>
				<td width="100%" height="10%" valign="bottom" bgcolor='.$color6.'>Amigos Conectados</td>
			 </tr>
			 <tr>
				<td width="100%" height="90%" valign="top"><div id="tablaUsuarios"></div></td>
			 </tr>
			 </table>';

*/
		
?>