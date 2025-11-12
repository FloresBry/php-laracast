<?php
require 'function.php';
require 'Database.php';
//require 'router.php';
//connect to our MySQl database.

$config=require('config.php');
$db=new Database($config['database']);
$id= $_GET['id'];
$query ="select id,title from posts where id >= :id";
$posts=$db->query($query,[':id' =>$id])->fetchAll();

dd($posts);
