<!DOCTYPE html>
<html>
<head>
  <title>Student & Course Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 30px;
      background-color: #ebe5f1ff;
    }

    h2 {
      text-align: center;
      color: #010810ff;
    }

    form {
      background-color: #ffffff;
      padding: 20px;
      border-radius: 10px;
      width: 350px;
      margin: 0 auto 30px auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    input, button {
      width: 100%;
      padding: 8px;
      margin-top: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      background-color: #5035eaff;
      color: white;
      cursor: pointer;
      width: 50%;
    }

    button:hover {
      background-color:#0c37e1ff;
    }

    #output, #courseOutput {
      text-align: center;
      margin-top: 15px;
      color: #0c37e1ff;
      font-size: 16px;
    }

    #error, #courseError {
      margin-top: 10px;
      color: red;
      text-align: center;
    }
  </style>
</head>

<body>

  <h2>Student Registration</h2>

  <form onsubmit="return handleRegister()">
    <label>Full Name:</label>
    <input type="text" id="name" placeholder="Full Name">

    <label>Email:</label>
    <input type="text" id="email" placeholder="email">

    <label>Password:</label>
    <input type="password" id="password" placeholder="password">

    <label>Confirm Password:</label>
    <input type="password" id="confirmPassword" placeholder="confirmPassword">

    <button type="submit">Register</button>
    

    <div id="error"></div>
    <div id="output"></div>
  </form>

  <h2>Course Registration</h2>

  <form onsubmit="return addCourse()">
    <label>Course Name:</label>
    <input type="text" id="courseName">

    <button type="submit">Add Course</button>
    
    <div id="courseError"></div>
    <div id="courseOutput"></div>

  </form>

<script>
  function handleRegister() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();
    let confirmPassword = document.getElementById("confirmPassword").value.trim();

    let errorDiv = document.getElementById("error");
    let outputDiv = document.getElementById("output");

    errorDiv.innerHTML = "";
    outputDiv.innerHTML = "";

    if (name === "" || email === "" || password === "" || confirmPassword === "") {
      alert("Please fill up all the fields.");
      return false;
    }

    if (password !== confirmPassword) {
      alert("Passwords do not match.");
      return false;
    }

    outputDiv.innerHTML = `
      <strong>Registration Successful!</strong><br><br>
      Name: ${name}<br>
      Email: ${email}<br>
    `;
    return false;
  }

  function addCourse() {
    let course = document.getElementById("courseName").value.trim();
    let courseError = document.getElementById("courseError");
    let courseOutput = document.getElementById("courseOutput");

    courseError.innerHTML = "";
    courseOutput.innerHTML = "";

    if (course === "") {
      alert("Please enter a course name.");
      return false;
    }

    courseOutput.innerHTML = `
      <strong>Course Added:</strong> ${course}
    `;
    return false;
  }
</script>

</body>
</html>
