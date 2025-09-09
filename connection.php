<?php 

class Connection {
    private $hostname = "localhost";
    private $username = "rai";   
    private $password = "ray11";       
    private $dbname   = "daftar_sekolah"; 

    public function connect(){
        return new mysqli($this->hostname,$this->username,$this->password,$this->dbname);
    }
}

?>
