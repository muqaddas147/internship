
// STEP 1: Select HTML elements

const taskInput = document.querySelector("#taskInput");
const addButton = document.querySelector("#addButton");
const taskList = document.querySelector("#taskList");


// STEP 2: Create an empty array

let tasks = [];


// STEP 3: Save tasks in localStorage

function saveTasks() {

    localStorage.setItem("tasks", JSON.stringify(tasks));

}


// STEP 4: Load tasks from localStorage

function loadTasks() {

    const savedTasks = localStorage.getItem("tasks");

    if (savedTasks !== null) {

        tasks = JSON.parse(savedTasks);

    }

}


// STEP 5: Display tasks on the webpage

function render() {

    // Clear the existing list

    taskList.innerHTML = "";


    // Go through every task in the array

    tasks.forEach((task, index) => {

        const li = document.createElement("li");

        const span = document.createElement("span");


        // Display task text

        span.textContent = task.text;

        span.classList.add("task-text");


        // Check whether the task is completed

        if (task.done) {

            span.classList.add("completed");

        }


        // Create Done button

        const completeButton = document.createElement("button");

        completeButton.textContent = task.done ? "Undo" : "Done";

        completeButton.classList.add("complete-btn");


        // Complete or uncomplete a task

        completeButton.addEventListener("click", () => {

            tasks[index].done = !tasks[index].done;

            saveTasks();

            render();

        });


        // Create Delete button

        const deleteButton = document.createElement("button");

        deleteButton.textContent = "Delete";

        deleteButton.classList.add("delete-btn");


        // Delete a task

        deleteButton.addEventListener("click", () => {

            tasks.splice(index, 1);

            saveTasks();

            render();

        });


        // Create a container for buttons

        const actions = document.createElement("div");

        actions.classList.add("task-actions");


        // Put buttons inside actions container

        actions.appendChild(completeButton);

        actions.appendChild(deleteButton);


        // Put task text and buttons inside li

        li.appendChild(span);

        li.appendChild(actions);


        // Display li inside the ul

        taskList.appendChild(li);

    });

}


// STEP 6: Add a new task

function addTask() {

    const text = taskInput.value.trim();


    // Prevent empty tasks

    if (text === "") {

        alert("Please enter a task!");

        return;

    }


    // Create a new task object

    const newTask = {

        text: text,

        done: false

    };


    // Add the object to the array

    tasks.push(newTask);


    // Save the updated array

    saveTasks();


    // Clear the input field

    taskInput.value = "";


    // Update the webpage

    render();

}


// STEP 7: Connect Add Task button

addButton.addEventListener("click", addTask);


// STEP 8: Load saved tasks when page opens

loadTasks();


// STEP 9: Display saved tasks

render();
