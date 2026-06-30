<?php
session_start();

$data = [];
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);

    try {

        $url =$url = "http://localhost/Smart-Form/api/greet.php?name=" . urlencode($name);

        $response = @file_get_contents($url);

        if ($response === FALSE) {
            throw new Exception("Unable to connect to API.");
        }

        $result = json_decode($response, true);

        if (!$result) {
            throw new Exception("Invalid JSON received.");
        }

        $data = $result;

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<title>Mini API Project</title>

<link rel="stylesheet" href="style.css">

</head>

<body>




<!-- sumitkumar12th5698@gmail.com -->





<div class="container">

<h1>Mini API Project</h1>

<p class="subtitle">A simple PHP mini API with JSON endpoints</p>

<form method="POST">

    <input
        type="text"
        name="name"
        placeholder="Enter Your Name"
        required>

    <button type="submit">
        Call API
    </button>

</form>

<?php if(!empty($data)) { ?>

<div class="response-card">

<h2>📡 API Response</h2>

<div class="info">

<p><strong>👤 Name:</strong>
<?php echo htmlspecialchars($data['name']); ?>
</p>

<p><strong>💬 Message:</strong>
<?php echo htmlspecialchars($data['message']); ?>
</p>

<p><strong>🕒 Time:</strong>
<?php echo htmlspecialchars($data['time']); ?>
</p>

</div>

</div>

<?php } ?>

<hr>

<div class="tips-card">

<h2>⭐ Study Tips API</h2>

<?php

try{

$list=file_get_contents("http://localhost/Smart-Form/api/list.php");

$tips=json_decode($list,true);

echo "<ul>";

foreach($tips['tips'] as $tip){

echo "<li>".htmlspecialchars($tip)."</li>";

}

echo "</ul>";

}catch(Exception $e){

echo "Unable to load tips.";

}

?>

</div>

</div>

</body>
</html>