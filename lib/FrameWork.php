<?php
	class FrameWork{
	   
       public function combobox($rs,$nombre,$default,$fjs){
            $html = '';
            $html .= "\t\t\n".'<select id="'.$nombre.'" name="'.$nombre.'" '.$fjs.'>';
            $html .= "\t\t\t\n".'<option value="0">-- SELECCIONAR --</option>';
            if(count($rs)>0){
                foreach($rs as $row){
                    $descripcion = isset($row['descripcion'])   && $row['descripcion']!=''  ? $row['descripcion'] : '';
                    $id          = isset($row['id'])            && $row['id']!=''           ? $row['id'] : '';
                    if($id==$default){
                        $html .= "\t\t\t\n".'<option value="'.$id.'" selected="selected">'.$descripcion.'</option>';   
                    }elseif($row['periodoproyecto_estado']=='A'){
                        $html .= "\t\t\t\n".'<option value="'.$id.'" selected="selected">'.$descripcion.'</option>'; 
                    }else{
                        $html .= "\t\t\t\n".'<option value="'.$id.'">'.$descripcion.'</option>';
                    }                    
                }
            }
            
            $html .= "\t\t\n".'</select>';
            
            return $html;
         } 
       
	}
?>