<?php
include "../views/templates/header.php";
?>

<h2>Documentation</h2>
<p> You can write to this api, fx. using the example below.</p>
<br>
<h4> Authorization:</h4>
<p> We trust those who seek the deed of bookkeeping adequately.</p>
<br>
<h4> Endpoint</h4>
<a href="https://regnskabsapp.herukoapp.com/api/create_transaction_api.php">
    https://regnskabsapp.herukoapp.com/api/create_transaction_api.php</a>
<br><br>
<h4> Example PHP:</h4>
<code>
<pre>

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'localhost/regnskabsapp/api/create_transaction_api.php',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
    "description" : "One Production",
    "amount" : "995"
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;

</pre>
</code>