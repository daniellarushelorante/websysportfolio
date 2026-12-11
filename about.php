<?php
$today = date("l, F j, Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>About Daniella Rushel</title>
    <link rel="stylesheet"
          href="style.css">
</head>

<body>
<header class="navbar">
    <a href="index.html"
       class="logo">
        Daniella Rushel.
    </a>
    <nav>
        <a href="index.html">
            Home
        </a>
        <a href="about.php">
            About
        </a>
        <a href="index.html#hobbies">
            Hobbies
        </a>
        <a href="index.html#skills">
            Skills
        </a>
        <a href="contact.html">
            Contact
        </a>
    </nav>
</header>

<main>
<section class="section">
    <p class="small-title">
        ABOUT PAGE
    </p>
    <h1>
        More About Me
    </h1>

    <p>
        This page demonstrates
        <strong>PHP</strong> and
        <strong>JavaScript</strong>.
    </p>
    <br>
    <div class="info-card">
        <h3>
            Today's Date
        </h3>

        <p>
            <?php
            echo $today;
            ?>
        </p>
    </div>
</section>

<section class="section purple-section">
    <p class="small-title">
MY TO-DO LIST
    </p>
    <h2>
        My To-Do List
    </h2>
    <p>
    EAT
    SLEEP
    STUDY
</p>
    <br>
    <div class="info-card">
        <div class="todo-input">
            <input
                type="text"
                id="todoInput"
                placeholder="Enter a task"
            >
            <button
                onclick="addTask()"
                class="btn primary"
            >
                Add Task
            </button>
        </div>
        <ul id="todoList">
        </ul>
  </div>
</section>
</main>

<footer>
    <p>
        &copy; 2026 Daniella Rushel Orante
    </p>
</footer>
<script>

let tasks = [
    "Study our current lessons",
    "Practice web development",
    "Work on school projects",
    "Improve my UI/UX skills"
];

function displayTasks() {
    const list =
        document.getElementById("todoList");
    list.innerHTML = "";

    tasks.forEach(function(task, index) {
        const item =
            document.createElement("li");
        item.style.padding = "10px";

        item.innerHTML =
            task +
            " <button onclick='removeTask(" +
            index +
            ")'>Remove</button>";
        list.appendChild(item);
    });
}

function addTask() {
    const input =
        document.getElementById("todoInput");
    const task =
        input.value.trim();
    if (task === "") {
        alert("Please enter a task.");
        return;
 }

    tasks.push(task);
    input.value = "";
    displayTasks();
}

function removeTask(index) {
    tasks.splice(index, 1);
    displayTasks();
}

displayTasks();
</script>
</body>
</html>