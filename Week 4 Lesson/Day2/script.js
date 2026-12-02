// const heading = document.querySelector("#title");
// heading.textContent = "Welcome to JavaScript !";

// heading.classList.add("active");//activate the CSS

// heading.classList.toggle("active");//If the class does not exist, it adds it. If the class already exists, it removes it.

// //console.log() displays text on browser
// //textContent displays text on actual webpage

// const paragraph = document.querySelector(".discription");
// paragraph.classList.remove("discription"); // remove CSS

// button.addEventListener("click" , () =>{
//     console.log("Button Clicked");
// });

const heading = document.querySelector("#title");
const button = document.querySelector("#themeButton");

button.addEventListener( "click" , () => {
    const isDarkMode = document.body.classList.toggle("dark-mode");

    if (isDarkMode){

        heading.textContent = "Welcome To Dark Mode !";

        button.textContent = "Switch To Light Mode";
    }
    else {

        heading.textContent = "Hello, World !";

        button.textContent = "Enable Dark Mode";
    }
});