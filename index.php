<?php
include 'partials/header.php';
include 'partials/notification.php';
include 'config/Database.php';
include 'classes/Task.php';
session_start();

$database = new Database();
$db = $database->connect();

$todo = new Task($db);

if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST['add_task'])){
        $todo->task = $_POST['task'];
        $todo->create();
        $_SESSION['message'] = 'Task added successfully!';
        $_SESSION['msg_type'] = 'success';
    }else if(isset($_POST['complete_task'])){
        $id = $_POST['id'];
        $todo->complete($id);
        $_SESSION['message'] = 'Task marked completed successfully!';
        $_SESSION['msg_type'] = 'success';
    }else if(isset($_POST['undo_complete_task'])){
        $id = $_POST['id'];
        $todo->undoComplete($id);
        $_SESSION['message'] = 'Task unmarked successfully!';
        $_SESSION['msg_type'] = 'success';
    }else if(isset($_POST['delete_task'])){
        $id = $_POST['id'];
        $todo->delete($id);
        $_SESSION['message'] = 'Task deleted successfully!';
        $_SESSION['msg_type'] = 'success';
    }
}

$tasks = $todo->read();
?>
<!-- Notification container -->
<?php if(isset($_SESSION['message'])): ?>
<div class="notification-container <?php echo isset($_SESSION['message'])?'show':'' ?>">
    <div class="notification <?php echo $_SESSION['msg_type']; ?>">
        <?php echo $_SESSION['message']; ?>
        <?php unset($_SESSION['message']); unset($_SESSION['msg_type']); ?>
    </div>
</div>
<?php endif; ?>
<!-- Main Content Container -->
<div class="container">
    <h1>Todo App</h1>

    <!-- Add Task Form -->
    <form method="POST">
        <input type="text" name="task" placeholder="Enter a new task" required>
        <button type="submit" name="add_task">Add Task</button>
    </form>

    <!-- Display Tasks -->
    <ul>
        <?php
        while($task = $tasks->fetch_assoc()):
        ?>
        <li class="completed">
            <span class="<?php echo $task['is_completed']?'completed':'' ?>"><?php echo $task['task'] ?></span>
            <div>
                <?php if(!$task['is_completed']): ?>
                <!-- Complete Task -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                    <button class="complete" type="submit" name="complete_task">Complete</button>
                </form>
                <?php else: ?>
                <!-- Undo Completed Task -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                    <button class="undo" type="submit" name="undo_complete_task">Undo</button>
                </form>
                <?php endif; ?>

                <!-- Delete Task -->
                <form onsubmit="return confirmDelete();" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                    <button class="delete" type="submit" name="delete_task">Delete</button>
                </form>
            </div>
        </li>
        <?php
        endwhile;
        ?>
    </ul>
</div>
<script>
    function  confirmDelete(){
        return confirm("Are you sure to delete this task?");
    }
</script>
<?php
include 'partials/footer.php';
?>