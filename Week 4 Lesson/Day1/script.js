console.log("Hello Muqaddas!");

/**************************/ 

let name = "Muqaddas";
let age = "20";

console.log(name);
console.log(age);

/************Changable Value************/ 

let score = "50";
console.log(score);
score="80";
console.log(score);

/************Unchangable Value************/ 

const state = "Kashmir";
console.log(state);

// state = "....";
// console.log(state);
//usually gives error 

/************String************/ 

let firstName = "Muqaddas";
let lastName = "Khizar";

console.log(firstName +" "+lastName);

/************Numbers************/ 

let a = 75;
let b = 5;

console.log(a+b);
console.log(a-b);
console.log(a*b);
console.log(a/b);
console.log(a%b);//reminder
console.log(a**b);//power 

/************Boolean************/

let isStudent = true ;
let isGraduated = false ;

console.log(isStudent);
console.log(isGraduated);

/************Array************/

const students = ["Ali","Ali Akbar","Ali Asghar"];
console.log(students);

//index= position of an element 

console.log(students[0]);
console.log(students[1]);
console.log(students[2]);

//length = number of elements 

console.log(students.length);

//add element to existing array 

students.push("Hussain");

/************Object************/

const user = {
    name:" Muqaddas" ,
    age : 20 ,
    learning : "JS "
};

console.log(user.name);
console.log(user.age);//both  methods are true 
console.log(user["learning"]);

/************Check Value Type************/

console.log(typeof "Kashmir");
console.log(typeof 20);
console.log(typeof false);

/************Comparison Operators************/

console.log(10>5);
console.log(10<5);
console.log(10===10);
console.log(10!==5);

// == , === , !==

let height = 5.2 ;// assign value 

console.log(height === 5.2); //check datatype and vaue both (Compare Two Values & Both)


console.log(5 == "5");//true ...conversion
console.log(5 === "5");//false strictly check no conversion 

/************FUNCTION************/

function greet(name){
    console.log("Hello! " + name  );
}

greet("Alpha");
greet("Xene");

// return

function add(x , y){
    return x+y;
}
 let result = add (9 , 7);
 console.log (result);

//  console.log() displays information in the console.

// return gives a value back to the code that called the function.

function calculatePercentage (obtain , total){
    return (obtain/total)*100 ;
}
const percentage = calculatePercentage(988 , 1100);
console.log(percentage);
//or minimize it as 
console.log(percentage.toFixed(2));

/************CONDITIONS************/

if (age >= 18 ){
    console.log("Your an Adult");
    
}
else{
    console.log("Your under 18");
}


let marks = 85 ; 

if (marks >=90){
    console.log("Grade A+");
}
else if (marks >=80){
    console.log("Grade A");
}
else if (marks >=70){
    console.log("Grade B");
}
else if (marks >=50){
    console.log("Grade c");
}
else{
    console.log("Fail");
}

//Logical Operator

let Age = 21;
let hasId = true;

if (age >=18 && hasId === true){
    console.log("Entry Allowed");
}

let hasEmail = false ;
let hasPhone = true ;

if (hasEmail === true || hasPhone === true ){
    console.log("You can register");
}

let isLoggedIn = false;
console.log(!isLoggedIn);

/************For Loop************/

for (i=1 ; i<=5 ; i++){
    console.log(i);
}

for ( i=5 ; i >=1 ; i--){
    console.log(i);
}

const grades = ["A","B","C","D"]
for (const grade of grades) {
    console.log("You got " + grade + " grade.");
}

/************Puzzle************/

let sum = 0 ;
for (let i = 0 ; i <=10 ; i ++){
    sum = sum + i ;
}
console.log(sum);



for (i = 1 ;  i <=10 ; i++){
    if (i%2 === 0){
        console.log(i);
    }
}
/************Question************/
function checkEvenOdd( number ) {
    if (number % 2 === 0) {
        return "Even";
    } else {
        return "Odd";
    }
}

console.log(checkEvenOdd(8));
console.log(checkEvenOdd(7));
console.log(checkEvenOdd(27));