<?php
    if(!defined('_TAP'))
    {   
        die('truy cập không hợp lệ');
    }


    try {
        if(class_exists('PDO'))
        {
            $opptions = array(
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            );
            $dsn= _DRIVER.":host="._HOST.";dbname="._DB;
            $conn = new PDO($dsn,_USER,_PASS, $opptions);
        }
        else
        {
            die("PDO not supported");
        }
    }
    catch(PDOException $e)
    {
        require_once './moduels/errors/db.php';
        die();
    }
?>