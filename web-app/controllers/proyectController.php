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
        $create=$model->editProyect($data);
        if($create){
            echo json_encode(["status"=>"true","message"=>"proyecto editado con exito","data"=>$create]);
        }else{
            echo json_encode(["status"=>"false","message"=>"error al editar proyecto", "data"=>false]);
        }
    }

    public function GetProyectById(){
        
    }

}