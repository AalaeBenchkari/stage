<?php
namespace App\Models;
use PDO;

class Model {

    protected $db;
    protected $table;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function findAll() {
        $query = $this->db->query("SELECT * FROM " . $this->table);
        return $query->fetchAll();
    }
    public function findById($id){
    $query =$this->db->query("SLECET * FROM {$this->table} WHERE id=$id")->fetch();
        return $query; 
    }
    public function create(array $criteres){
        $key = array_keys($criteres);
        $values = array_values($criteres);
        $inter = implode(',',array_fill(0,count($criteres),'?'));
        $listekeys = implode(',',$key);
            $reqete= $this->db->prepare('INSERT INTO {$this->table}'. '('.$listekeys.')VALUES('.$inter.')'); 
            return $this->db->execute($reqete);
    }
}
?>