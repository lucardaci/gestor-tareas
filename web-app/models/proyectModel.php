<?php
require_once('../database/database.php');
class proyectModel{
    private $db;
    public function __construct() {
        $this->db = new database;
    }
    public function createProyect($proyect){
        $name=$proyect['name'];
        $desc=$proyect['desc'];
        $creator=$proyect['creator'];
        $sql='CALL persistirProyectos(0,"'.$name.'", "'.$desc.'", '.$creator.');';
        $query=$this->db->runQuery($sql);
        if($query){
            return $query;
        }else{
            return false;
        }
    }
    public function deleteProyect($id){
        $sql="CALL borrarProyectos(".$id.")";
        $query=$this->db->runQuery($sql);
        if($query){
            return true;
        }else{
            return false;
        }
    }
    public function editProyect($proyect){
        $id=$proyect['id'];
        $name=$proyect['name'];
        $desc=$proyect['desc'];
        $sql='CALL persistirProyectos('.$id.',"'.$name.'", "'.$desc.'", NULL);';
        $query=$this->db->runQuery($sql);
        if($query){
            return $query;
        }else{
            return false;
        }
    }
    public function getById($id){
        $sql="CALL obtenerProyectos(".$id.",'',0);";
        $query=$this->db->runQuery($sql);
        if($query){
            return $query;
        }else{
            return false;
        }
    }
    public function getByName($name){
        $sql='CALL obtenerProyectos(0,"'.$name.',0");';
        $query=$this->db->runQuery($sql);
        if($query){
            return $query;
        }else{
            return false;
        }
    }
    public function getAll(){
        $sql='CALL obtenerProyectos(0,"",0);';
        $query=$this->db->runQuery($sql);
        if($query){
            return $query;
        }else{
            return false;
        }
    }
    public function getProyectByUser($user){
        $sql='CALL obtenerProyectos(0,"",'. $user .');';
        $query=$this->db->runQuery($sql);
        if($query){
            return $query;
        }else{
            return false;
        }
    }
}