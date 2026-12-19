<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student registration</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
  <header><h1>Student registration</h1><p>All fields are required.</p></header>

  <form id="regForm" action="submit.php" method="post" novalidate>
    <label>Full name<input name="name" required maxlength="60"></label>
    <label>Email<input type="email" name="email" required></label>
    <div class="row">
      <label>Phone (10 digits)<input type="tel" name="phone" required pattern="[0-9]{10}"></label>
      <label>Date of birth<input type="date" name="dob" required></label>
    </div>
    <fieldset>
      <legend>Gender</legend>
      <label><input type="radio" name="gender" value="Female" required> Female</label>
      <label><input type="radio" name="gender" value="Male"> Male</label>
      <label><input type="radio" name="gender" value="Other"> Other</label>
    </fieldset>
    <label>Course
      <select name="course" required>
        <option value="">Select a course</option>
        <option>Computer Science</option>
        <option>Information Science</option>
        <option>AI and Machine Learning</option>
        <option>Electronics</option>
      </select>
    </label>
    <label>Address<textarea name="address" rows="3" required maxlength="250"></textarea></label>
    <p id="error" role="alert"></p>
    <button type="submit">Submit application</button>
  </form>

  <section id="result" hidden>
    <h2>Application received</h2>
    <table></table>
    <div class="actions">
      <button type="button" id="print">Print</button>
      <button type="button" id="again">New application</button>
    </div>
  </section>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
</body>
</html>
