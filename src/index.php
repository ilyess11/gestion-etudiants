<?php

$etudiants = [
    ["nom" => "Ahmed", "age" => 20],
    ["nom" => "Youssef", "age" => 21],
    ["nom" => "Sara", "age" => 19]
];

foreach ($etudiants as $etudiant) {
    echo "Nom: " . $etudiant["nom"];
    echo " - Age: " . $etudiant["age"] . "<br>";
}