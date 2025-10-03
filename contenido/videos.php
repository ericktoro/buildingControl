

<?

$nombreVideo=$_GET['nombreVideo'];	  
	
//$script_body='OnContextMenu="return false"';
$contenido.='<center>';

$contenido.='	<div> <a  href="videotutoriales/'.$nombreVideo.'" style="display:block;width:500px;height:300px"  id="player">  </a> 	</div>';

			 
$validacion_obj.='<script>flowplayer("player", "videotutoriales/flowplayer-3.2.7.swf", { clip:  { autoPlay: false, autoBuffering: true }});</script>';			 


?>
