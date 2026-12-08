let name = "Fahim";
console.log("Hi " + name);
console.log(`Hi ${name}`);
const skills = ["PHP", "Laravel", "JavaScript"];
const project = { title: "To-do App", stars: 10 };
console.log(project.title);
skills.forEach((skill) => console.log(skill));

function greet(name) {
  return `Hi ${name}`;
}
console.log(greet("Fahim"));
class User {
  constructor(name) {
    this.name = name;
  }
}
const user = new User("Fahim");
console.log(user.name);

if (project.stars >= 50) {
  console.log("This is a famous project");
} else if (project.stars >= 10) {
  console.log("This is a popular project");
} else {
  console.log("This is a new project");
}

class Project {
  static create(title) {
    return "Created " + title;
  }
}
console.log(Project.create("Portfolio"));


function handle(path,callback){
    console.log(path + " -> "+callback());
    
}
handle("/",()=> "Home Page");