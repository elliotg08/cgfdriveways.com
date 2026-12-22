<form method="POST" action="mail.php" onsubmit="return submitted()">
    <div class="inputBox">
        <select name="emailtype">
            <option disabled="" selected="" value="">Email type</option>
            <option value="info">Info</option>
            <option value="invoice">Invoice</option>
        </select>
        <input type="email" name="email" placeholder="Email">
    </div>
    <?php
        if (isset($_GET['success'])) {
            echo '<p>Sent successfully!</p>';
        }
        if (isset($_GET['error'])) {
            echo '<p>An error occurred, please try again.</p>';
        }
    ?>
    <input type="submit" value="Send" class="send-email">
</form>