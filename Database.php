<?php

  namespace App\core;
  use PDO;
  use PDOException;
  class  Database {
     private  $connexion;
     public function __construct(){
          $config = require '../confing/confing.php';
       
        try{
           $this->connexion =new PDO(
          ' mysql:host=$config[host];dbname=$config[dbname]',
        $config['user'] ,$config['password'] 
         
           );
              
         $this->connexion->setAttribute(PDO::MYSQL_ATTR_INIT_COMMAND,'SET NAMES utf8' );
         $this->connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
         $this->connexion->setAttribute(PDO:: ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  
        }catch(PDOException $e){
            die($e->getMessage());
        }
     }
     public function  getconnexion()
     {
       
       return $this->connexion;
     }
 }









?>