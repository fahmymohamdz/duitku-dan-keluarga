<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
$userId=current_user_id();
if ($_SERVER['REQUEST_METHOD']==='GET') {
 $stmt=$pdo->prepare('SELECT id,name,type,icon,color FROM categories WHERE user_id=? ORDER BY type,name');
 $stmt->execute([$userId]); json_response(['data'=>$stmt->fetchAll()]);
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $data=json_decode(file_get_contents('php://input'),true)??$_POST;
 $name=trim($data['name']??'');$type=$data['type']??'';
 if($name===''||!in_array($type,['income','expense'],true))json_response(['error'=>'Data kategori tidak valid.'],422);
 try{$stmt=$pdo->prepare('INSERT INTO categories(user_id,name,type,icon,color) VALUES(?,?,?,?,?)');$stmt->execute([$userId,$name,$type,$data['icon']??null,$data['color']??'sage']);json_response(['message'=>'Kategori berhasil ditambahkan.','id'=>(int)$pdo->lastInsertId()],201);}
 catch(PDOException $e){json_response(['error'=>'Kategori tersebut sudah ada.'],409);}
}
json_response(['error'=>'Method tidak diizinkan.'],405);
