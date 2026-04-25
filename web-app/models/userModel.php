<?php 
require_once('./database/database.php');
class userModel {
    private $db;
    public function __construct() {
        $this->db = new database;
    }

    public function createUser($user){
        $name=$user['name'];
        $pw=$user['password'];
        $role=$user['rol'];
        $sql="CALL persistir_usuario(0,'".$name."','".$pw."',".$role.");";
        $query=$this->db->runQuery($sql);
        if($query){
            $row=mysqli_fetch_assoc($query);
            if($row){
                return $row;
            }else{
                return false;
                }
            }else{
            return false;
        }
    }
    public function verify($user){
        $name=$user['name'];
        $pw=$user['password'];
        $sql="CALL verificacion('".$name."','".$pw."');";
        $query=$this->db->runQuery($sql);
        if($query){
            $row=mysqli_fetch_assoc($query);
            if($row){
                return $row;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
    public function banUser($id){
        $sql="CALL banear_usuarios(".$id.")";
        $query=$this->db->runQuery($sql);
        if($query){
            $row=mysqli_fetch_assoc($query);
            return $row;
        }else{
            return false;
        }
    }
    public function deleteUser($id){
        $sql="CALL borrarUsuarios(".$id.")";
        $query=$this->db->runQuery($sql);
        if($query){
            return true;
        }else{
            return false;
        }
    }
    public function editUser($user){
        $id=$user['id'];
        $name=$user['name'];
        $pw=$user['password'];
        $role=$user['rol'];
        $sql="CALL persistir_usuario(".$id.",'".$name."','".$pw."',".$role.");";
        $query=$this->db->runQuery($sql);
        if($query){
            $row=mysqli_fetch_assoc($query);
            if($row){
                return $row;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
}

?>