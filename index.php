<?php

require 'vendor/autoload.php';

$faker = Faker\Factory::create();

echo "<h1>Composer radi ✅</h1>";
echo "Ime: " . $faker->name() . "<br>";
echo "Email: " . $faker->email() . "<br>";
echo "Adresa: " . $faker->address() . "<br>";
