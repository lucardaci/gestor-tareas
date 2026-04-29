<?php 
require_once('../models/proyectModel');
class proyectController{
    public function createProyect($data){
        try{
            if(!isset($data['name'])){
                return false;
            }
            $model= new proyectModel;
            $create=$model->createProyect($data);
            if($create){
                return ["status"=>"true","message"=>"proyecto creado con exito","data"=>$create];
            }else{
                return ["status"=>"false","message"=>"error al crear proyecto", "data"=>false];
            }
        }catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }

    public function editProyect($data){
        try {
            if(!isset($data['id'])){
                return false;
            }
            $model= new proyectModel;
            $edit=$model->editProyect($data);
            if($edit){
                return ["status"=>"true","message"=>"proyecto editado con exito","data"=>$create];
            }else{
                return ["status"=>"false","message"=>"error al editar proyecto", "data"=>false];
            }
        }catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }

    public function GetProyectById($data){
        try {
        if (!isset($data['id'])) {
            return false;
        }
        $model=new projectModel;
        $getProy=$model->getById($data);
        if($getProy){
            return ["status"=>"true","message"=>"proyectos obtenidos con exito","data"=>$create];
        }else{
            return ["status"=>"false","message"=>"error al obtener proyectos", "data"=>false];
        }
    }catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }}
    public function getProyects(){
        try{
            $model=new proyectModel;
            $getProy=$model->getAll();
            if($getProy){
                return ["status"=>"true","message"=>"proyectos obtenidos con exito","data"=>$create];
            }else{
                return ["status"=>"false","message"=>"error al obtener proyectos", "data"=>false];
            }
        }catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }
    public function getProyectByName($data){
        try{
            if(!isset($data['name'])){
                return false;
            }
            $model= new proyectModel;
            $getProy= $model->getByName($data);
            if($getProy){
                echo json_encode(["status"=>"true","message"=>"proyectos obtenidos con exito","data"=>$getProy]);
            }else{
                echo json_encode(["status"=>"false","message"=>"error al obtener proyectos", "data"=>false]);
            }

        }
    }
    public function deleteProyect($data){
        try{
            if(!isset($data['id'])){
                return false;
            }
            $model= new proyectModel;
            $delProy=$model->deleteProyect($data);
            if($delProy){
                return ["status"=>"true","message"=>"proyecto borrado con exito","data"=>$delProy];
            }else{
                return ["status"=>"false","message"=>"error al borrar proyecto"];
            }

        }catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }
    public function getProyectByUser(){
        try{
            if (isset($_COOKIE['session_user'])) {
                $userId = $_COOKIE['session_user'];
            }else{
                return false;
            }
            $model= new proyectModel;
            $getProy=$model->getProyectByUser($userId);
            if($getProy){
                return ["status"=>"true","message"=>"proyectos obtenidos","data"=>$delProy];
            }else{
                return ["status"=>"false","message"=>"error al encontrar proyectos"];
            }
        }catch(Exception $e){
            return ["status"=> false, "message"=>"error al validar usuario", "data" =>"error"];
        }
    }
}