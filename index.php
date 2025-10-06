
<?php
include "partials/header.php";
include "config/Database.php";
include "classes/Task.php";


$database= new Database();
$db= $database->connect();

$todo= new Task($db);

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(isset($_POST["add_task"])){
        $todo->task = $_POST["task"];
        $todo->create();
        $_SESSION["message"]= "Task added successfully!";
        $_SESSION["msg_type"]= "add";
    }
    elseif(isset($_POST["complete_task"])){
        $todo->complete($_POST["id"]);
        $_SESSION["message"]= "Task marked completed!";
        $_SESSION["msg_type"]= "complete";
    }
    elseif(isset($_POST["undo_complete_task"])){
        $todo->undoComplete($_POST["id"]);
        $_SESSION["message"]= "Task marked incomplete!";
        $_SESSION["msg_type"]= "undo";
    }
    elseif(isset($_POST["delete_task"])){
        $todo->delete($_POST["id"]);
        $_SESSION["message"]= "Task deleted successfully!";
        $_SESSION["msg_type"]= "delete";
    }

}
?>


<?php include "partials/notification.php" ?>


<div class="container">
    <h1>Todo App ✅</h1>

    <form method="POST">
        <input type="text" name="task" placeholder="Enter a new task" required>
        <button type="submit" name="add_task">Add Task</button>
    </form>

    <ul>
        <?php $tasks= $todo->read() ?>
        <?php while($task= $tasks->fetch_assoc()): ?>
            <li>
                <span class="<?= $task["is_completed"] ? 'completed' : '' ?>"> <?=$task["task"]?> </span>
                <div>
                    <?php if(! $task["is_completed"]): ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $task["id"] ?>">
                            <button class="complete" type="submit" name="complete_task">Complete</button>
                        </form>
                    <?php else: ?>    
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $task["id"] ?>">
                            <button class="undo" type="submit" name="undo_complete_task">Undo</button>
                        </form>
                    <?php endif ?>
                    <form method="POST" style="display:inline;" onsubmit="return confirmDelete()">
                        <input type="hidden" name="id" value="<?= $task["id"] ?>">
                        <button class="delete" type="submit" name="delete_task">Delete</button>
                    </form>
                </div>
            </li>
        <?php endwhile ?>
    </ul>
</div>

<script>
    function confirmDelete(){
        return confirm("Are you sure you wanna delete the task ?")
    }
</script>


<?php include "partials/footer.php" ?>
