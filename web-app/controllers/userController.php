<?php
require_once('./models/userModel.php');
class userController {
    
    public function createUser(){
        $input=file_get_contents('php://input');
        $data=json_decode($input, true);
        $model= new userModel;
        $create=$model->createUser($data);
        if($create){
            return ["status" => true, "message" => "Usuario creado con exito", "data" => $create];
        }else{
            return ["status" => false, "message" => "Error al crear usuario", "data" => false];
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
                return ["status" => true, "message" => "login exitoso", "data" => $verify];
            }else{
                return ["status" => false, "message" => "Login incorrecto", "data" => false];
                }
        } catch(Exception $e){
            return ["success"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }
    public function editUser(){
        $input=file_get_contents('php://input');
        $data=json_decode($input, true);
        $model= new userModel;
        $edit=$model->editUser($data);
        if($edit){
            return ["status" => true, "message" => "Usuario editado con exito", "data" => $edit];
        }else{
            return ["status" => false, "message" => "Error al editar", "data" => false];
        }
    }
    public function banUser(){
        $id=$_GET['id'];
        $model= new userModel;
        $ban=$model->banUser($id);
        if($ban){
            echo json_encode(["status" => true, "message" => "Usuario baneado con exito", "data" => $ban]);
        }else{
            echo json_encode(["status" => false, "message" => "Error al banear", "data" => false]);
        }
    }
    public function deleteUser(){
        $id=$_GET['id'];
        $model= new userModel;
        $delete= $model->deleteUser($id);
        if($delete){
            echo json_encode(["status" => true, "message" => "Usuario borrado con exito", "data" => $delete]);
        }else{
            echo json_encode(["status" => false, "message" => "Error al borrar", "data" => false]);
        }
    }
}

?>