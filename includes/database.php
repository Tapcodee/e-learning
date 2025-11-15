<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}


function getAll($sql)
{
    global $conn;
    $stm = $conn->prepare($sql);
    $stm->execute();
    $result = $stm->fetchAll(PDO::FETCH_ASSOC);

    return $result;
}

//dem so dong
function getRows($sql)
{
    global $conn;
    $stm = $conn->prepare($sql);
    $stm->execute();
    $result = $stm->rowCount();
    return $result;
}


function getOne($sql)
{
    global $conn;
    $stm = $conn->prepare($sql);
    $stm->execute();
    $result = $stm->fetch(PDO::FETCH_ASSOC);
    return $result;
}


function insert($table, $data)
{
    global $conn;
    $sql = "INSERT INTO $table";
    $cot = implode(",", array_keys($data));
    $values = ":" . implode(",:", array_keys($data));

    $sql .= "($cot) VALUES ($values)";
    $stm = $conn->prepare($sql);
    $rel = $stm->execute($data);
    return $rel;
}

function update($table, $data, $where)
{
    global $conn;
    $sql = "UPDATE $table SET ";
    $set = "";
    foreach ($data as $key => $value) {
        $set .= $key . "=:" . $key . ",";
    }
    $set = trim($set, ',');
    if (!empty($where)) {
        $sql .= $set . " WHERE " . $where;
    } else $sql .= $set;
    $stm = $conn->prepare($sql);
    $rel = $stm->execute($data);
    return $rel;
}


function delete($table, $where)
{
    global $conn;
    $sql = "DELETE FROM $table";
    if (!empty($where)) {
        $sql .= " WHERE " . $where;
    }
    $stm = $conn->prepare($sql);
    $rel = $stm->execute();
    return $rel;
}

//lay id du lieu moi nhat insert
function getLastID()
{
    global $conn;
    return $conn->lastInsertId();
}
