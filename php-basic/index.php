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
if ($project["stars"] >= 50) {
    echo "This project is famous project" . "\n";
} else if ($project["stars"] >= 10) {
    echo "This project is popular" . "\n";
} else {
    echo "This project is a new project" . "\n";
}

class Project{
    public static function create($title)
    {
        return "Created " . $title;
    }
}
echo Project::create("Portfolio") . "\n";

function handle($path, $callback)
{
    echo ($path . " -> ". $callback());
}
 handle("/", function () {
    return "Home Page";
});

?>