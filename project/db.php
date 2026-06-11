<?php
try{
$conn = new PDO("sqlite:" . __DIR__ . "/lokean_db.db");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
    die("Connection Failed: " . $e->getMessage());

}

?>