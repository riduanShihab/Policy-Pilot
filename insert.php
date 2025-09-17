<form method="POST" action="insert.php">
  <input type="text" name="name" placeholder="Full Name" required><br>
  <input type="email" name="email" placeholder="Email" required><br>
  <input type="text" name="phone" placeholder="Phone" required><br>
  <select name="gender" required>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
    <option value="Other">Other</option>
  </select><br>
  <input type="number" name="age" placeholder="Age" required><br>
  <button type="submit">Submit</button>
</form>
<?php ?>