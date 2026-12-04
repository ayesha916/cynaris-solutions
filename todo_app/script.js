
const taskInput = document.querySelector("#taskInput");
const addBtn = document.querySelector("#addBtn");
const taskList = document.querySelector("#taskList");

// Load saved tasks
let tasks = JSON.parse(localStorage.getItem("tasks")) || [];

// Display tasks
const displayTasks = () => {
    taskList.innerHTML = "";

    tasks.forEach((task, index) => {
        const li = document.createElement("li");

        if (task.completed) {
            li.classList.add("completed");
        }

        li.innerHTML = `
            <span class="task-text">${task.text}</span>
            <button class="delete-btn" data-index="${index}">Delete</button>
        `;

        taskList.appendChild(li);
    });
};

// Save tasks in localStorage
const saveTasks = () => {
    localStorage.setItem("tasks", JSON.stringify(tasks));
};

// Add a new task
const addTask = () => {
    const text = taskInput.value.trim();

    if (text === "") {
        alert("Please enter a task!");
        return;
    }

    tasks.push({
        text: text,
        completed: false
    });

    taskInput.value = "";

    saveTasks();
    displayTasks();
};

// Add button event
addBtn.addEventListener("click", addTask);

// Event delegation for completing and deleting tasks
taskList.addEventListener("click", (event) => {
    const li = event.target.closest("li");

    if (!li) return;

    const index = Array.from(taskList.children).indexOf(li);

   if (event.target.classList.contains("delete-btn")) {
    taskList.removeChild(li);
    tasks.splice(index, 1);
} else {
    tasks[index].completed = !tasks[index].completed;
}

saveTasks();
displayTasks();
});

// Add task using Enter key
taskInput.addEventListener("keypress", (event) => {
    if (event.key === "Enter") {
        addTask();
    }
});

// Display saved tasks when page loads
displayTasks();
