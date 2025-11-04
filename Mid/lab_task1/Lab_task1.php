<!DOCTYPE html>
<html>
<head>
  <title>Clinic Patient Registration</title>
  <style>
  body{
      background-color: white;
      font-family: 'Times New Roman', Times, serif;
      align-items: center;
}

 form {
      background-color: #f9f9f9;
      border-radius: 8px;
      padding: 20px;
      margin-top: 20px;
      box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
      width: 450px;
      margin-left: auto;
      margin-right: auto;
}

table{
      margin-top: 5px;
      border: 2px solid white;
      padding: 10px;
      margin-left: auto;
      margin-right: auto;
      align-items: center;
}

td{
     display: block;
     padding-top: 10px;
}

input, select {
     width: 100%;
     padding: 5px;
     margin-top: 5px;
}

.submit-btn {
      width: 100%;
      padding: 10px;
      background-color: #003cff;
      color: white;
      border: none;
      border-radius: 5px;
      margin-top: 20px;
      font-size: 16px;
}

.submit-btn:hover {
      background-color: #002db3;
}
         
</style>
</head>

<body>
  <center>
    <h1 style="color:Blue;">Clinic Patient Registration</h1>
  </center>

  <form>

    <table>
      <tr>
        <td>Full Name:
        <input type="text"></td>
      </tr>

      <tr>
        <td>Age:
        <input type="text"></td>
      </tr>

      <tr>
        <td>Phone Number:
        <input type="text"></td>
      </tr>

      <tr>
        <td>Email Address:
        <input type="text"></td>
      </tr>

      <tr>
        <td>Insurance Provider:
          <select>
            <option>Select Provider</option>
            <option>Provider A</option>
            <option>Provider B</option>
            <option>Provider C</option>
          </select>
        </td>
      </tr>
    </table>

    <center>
      <h1 style="color:Blue;">Additional Information</h1>
    </center>

    <table>
      <tr>
        <td>User Name:
        <input type="text"></td>
      </tr>

      <tr>
        <td>Password:
        <input type="password"></td>
      </tr>

      <tr>
        <td>Confirm Password:
        <input type="password"></td>
      </tr>

      <tr>
        <td><button type="submit" class="submit-btn">Submit</button></td>
      </tr>
    </table>

  </form>

</body>
</html>
