<?php
Class Categorie{
    private int $id;
    private string $code;
    private string $nomCategorie;
    private string $description;
    public function __construct( int $id, string $code,string $description,string $nameCategorie){
        $this->id = $id;
        $this->code = $code;
        $this->nomCategorie = $nameCategorie;
        $this->description = $description;
    }
    public function getId(){
        return ($this->id);
    }    
    public function getNomCategorie(){
        return ($this->nomCategorie);
    }
    public function getDescription(){
        return ($this->description);
    }
    public function setNomCategorie(string $nom){
        $this->nomCategorie = $nom;
    }
    public function setDescription(string $description){
        $this->description = $description;
    }

}
















?>