<?php
$name = "Fahim";
echo "Hi " . $name . "\n";
echo "Hi $name";

$skills = ["PHP", "Laravel", "JavaScript"];
$project = ["title" => "To-do App", "stars" => 10];
echo $project["title"] . "\n";

foreach ($skills as $skill) {
    echo $skill . "\n";
}
function greet($name)
{
    return "Hello " . $name;
}
echo greet("Fahim"."\n" );
class User{
    public function __construct(public $name)
    {

    }

}
$user = new User("Fahim");
echo $user->name . "\n";


?>