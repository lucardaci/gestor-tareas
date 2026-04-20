<?php 
require_once('../models/proyectModel');
class proyectController{
    public function createProyect(){
        $input=file_get_contents('php://input');
        $data=json_decode($input, true);
        $model= new proyectModel;
        $create=$model->createProyect($data);
        if($create){
            echo json_encode(["status"=>"true","message"=>"proyecto creado con exito","data"=>$create]);
        }else{
            echo json_encode(["status"=>"false","message"=>"error al crear proyecto", "data"=>false]);
        }
    }

    public function editProyect(){
        $input=file_get_contents('php://input');
        $data=json_decode($input, true);
        $model= new proyectModel;
        $edit=$model->editProyect($data);
        if($edit){
            echo json_encode(["status"=>"true","message"=>"proyecto editado con exito","data"=>$create]);
        }else{
            echo json_encode(["status"=>"false","message"=>"error al editar proyecto", "data"=>false]);
        }
    }

    public function GetProyectById(){
        $input=file_get_contents("php://input");
        $data=json_decode($input, True);
        $model=new projectModel;
        $getProy=$model->getById($data);
        if($getProy){
            echo json_encode(["status"=>"true","message"=>"proyectos obtenidos con exito","data"=>$create]);
        }else{
            echo json_encode(["status"=>"false","message"=>"error al obtener proyectos", "data"=>false]);
        }
    }
    public function getProyects(){
        $model=new proyectModel;
        $getProy=$model->getAll();
        if($getProy){
            echo json_encode(["status"=>"true","message"=>"proyectos obtenidos con exito","data"=>$create]);
        }else{
            echo json_encode(["status"=>"false","message"=>"error al obtener proyectos", "data"=>false]);
        }
    }
    public function getProyectByName(){
        $input=file_get_contents("php://input");
        $data=json_decode($input, True);
        $model= new proyectModel;
        $getProy= $model->getByName($data);
        if($getProy){
            echo json_encode(["status"=>"true","message"=>"proyectos obtenidos con exito","data"=>$getProy]);
        }else{
            echo json_encode(["status"=>"false","message"=>"error al obtener proyectos", "data"=>false]);
        }
    }
    public function deleteProyect(){
        $input=file_get_contents("php://input");
        $data=json_decode($input, True);
        $model= new proyectModel;
        $delProy=$model->deleteProyect($data);
        if($delProy){
            echo json_encode(["status"=>"true","message"=>"proyecto borrado con exito","data"=>$delProy]);
        }else{
            echo json_encode(["status"=>"false","message"=>"error al borrar proyecto"])
        }
    }
    public function getProyectByUser(){
        $input=file_get_contents("php://input");
        $data=json_decode($input, True);
        $model= new proyectModel;
        $getProy=$model->getProyectByUser($data);
        if($getProy){
            echo json_encode(["status"=>"true","message"=>"proyectos obtenidos","data"=>$delProy]);
        }else{
            echo json_encode(["status"=>"false","message"=>"error al encontrar proyectos"])
        }
    }
}