<?php
session_start();

if(isset($_GET['add'])) $_SESSION["newsession"]='1';
var_dump($_SESSION);
