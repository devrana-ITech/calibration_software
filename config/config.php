<?php
function encryptor($action, $string) {
    $output = false;
    $encrypt_method = "AES-256-CBC";
    
    $secret_key = 'Turret Global';
    $secret_iv = 'masud_al@yahoo.com';

   
    $key = hash('sha256', $secret_key);
    
   
    $iv = substr(hash('sha256', $secret_iv), 0, 16);

    
    if( $action == 'encrypt' ) 
    {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
    }
    else if( $action == 'decrypt' )
    {
    	
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0,      $iv);
    }

    return $output;
}
?>
<?php
//Created by Md. Masud Ali Reza Copyright 2023.
$baseref='https://tgn24.com/tucal/';
$imageref='https://tgn24.com/reezraiyan/';
$adminref='https://tgn24.com/tucal/';


//emails
$accounts_email="masud_al@yahoo.com";
$administration_email="masud_al@yahoo.com";
$main_email="masud_al@yahoo.com";
$support_email="masud_al@yahoo.com";

?>
