
<?php if(isset($_SESSION["message"])): ?>
    <div class="notification-container <?= isset($_SESSION["message"]) ? 'show' : '' ?>">
        <div class="notification <?= $_SESSION["msg_type"] ?>">
            <?= $_SESSION["message"] ?>
            <?php unset($_SESSION["message"]) ?>
        </div>
    </div>
<?php endif ?>  