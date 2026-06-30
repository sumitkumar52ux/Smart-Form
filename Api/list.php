<?php

header("Content-Type: application/json");

$tips=[

"Practice PHP daily",

"Understand Forms",

"Learn Sessions",

"Use Try Catch",

"Build Small Projects"

];

echo json_encode([

"tips"=>$tips

]);

?>