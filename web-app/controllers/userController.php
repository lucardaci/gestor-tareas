<?php


require_once('./models/userModel.php');
class userController {
    
    public function createUser($data){
        try{
            if (!isset($data['name']) || !isset($data['password'])) {
                return false; 
            }
            $model= new userModel;
            $create=$model->createUser($data);
            if($create){
                return ["status" => true, "message" => "Usuario creado con exito", "data" => $create];
            }else{
                return ["status" => false, "message" => "Error al crear usuario", "data" => false];
            }
        }catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }
    public function logout(){
        try{
            if(isset($_COOKIE["session_user"])){
                $userId = $_COOKIE["session_user"];
                setcookie("session_user", $userId, time() - 3600, "/", "", false, true);
                return["status" => true, "message" => "Sesion cerrada", "data" =>false];
            }else{
                return["status" => false, "message" => "Sesion no cerrada", "data" =>false];
            }
        }catch(Exception $e){
            return ["status"=> false, "message"=>"error inesperado", "data" =>"error"];
        }
    }
    public function verify($data){
        try{
            if (!isset($data['name']) || !isset($data['password'])) {
            return false; 
        }
            $model= new userModel;
            $verify=$model->verify($data);
            if($verify){
                $userId=$verify['id'];
                setcookie("session_user", strval($userId), time() + 3600, "/", "", false, true);
                return ["status" => true, "message" => "login exitoso", "data" => $verify];
            }else{
                return ["status" => false, "message" => "Login incorrecto", "data" => false];
                }
        } catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }
    public function editUser($data){
        try{
            if (!isset($data['id'])) {
            return false;
            }
        $model= new userModel;
        $edit=$model->editUser($data);
        if($edit){
            return ["status" => true, "message" => "Usuario editado con exito", "data" => $edit];
        }else{
            return ["status" => false, "message" => "Error al editar", "data" => false];
        }
        }catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }
    public function banUser($data){
        try{
            $model= new userModel;
            $ban=$model->banUser($data);
            if($ban){
                return ["status" => true, "message" => "Usuario baneado con exito", "data" => $ban];
            }else{
                return ["status" => false, "message" => "Error al banear", "data" => false];
            }
        }catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }
    public function deleteUser($data){
        try{
            $model= new userModel;
            $delete= $model->deleteUser($id);
            if($delete){
                return ["status" => true, "message" => "Usuario borrado con exito", "data" => $delete];
            }else{
                return ["status" => false, "message" => "Error al borrar", "data" => false];
            }
        }catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }
}

?>