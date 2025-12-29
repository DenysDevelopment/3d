<?php

$name = $_POST['name'];
$email = $_POST['email'];
$tel = $_POST['tel'];

// $url = "https://www.google.com/recaptcha/api/siteverify";
// $key = "6Leq6ngiAAAAAJiZuTCNr7dUcZpX0iiP2yGhagEh";
// $query = $url.'?secret='.$key.'&response='.$_POST['g-recaptcha-response']."&remoteip=".$_SERVER['REMOTE_ADDR'];

// if(!$_POST['g-recaptcha-response']) {
//   header("Location: /#form");
//   $_SESSION['recaptcha'] = 'captcha nie przeszedł';
//   exit();
// }

// $data = json_decode(file_get_contents($query));
// if($data->success == false) {
//   header("Location: /#form");
//   $_SESSION['recaptcha'] = 'captcha nie przeszedł';
//   exit();
// }

// $_SESSION['recaptcha'] = "";
$token = "8094676855:AAExvY13eI5wC1wjqtHH3bc7Rz-Y1_Ay7pk";
$chat_id = "-4730501457";
$arr = array(
  '<b>Imię:</b> ' => $name,
  '<b>Email:</b> ' => $email,
  '<b>Tel:</b> ' => $tel,
  '' => "",
  '<b>------------------</b>' => "",
  '<b>Created by: <a href="t.me/denys_maksymuck">Denys</a></b>' => "",
);

foreach($arr as $key => $value) {
  $txt .= "<b>".$key."</b> ".$value."%0A";
};

$sendToTelegram = fopen("https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&parse_mode=html&text={$txt}","r");

header("Location: /");

?>