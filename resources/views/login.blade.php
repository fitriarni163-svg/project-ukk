<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #f2f4f8;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .login-container {
      width: 850px;
      height: 500px;
      display: flex;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      background: #fff;
    }

    .left-side {
      flex: 1;
      background: #fff;
      color: #1e3a8a;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }

    .left-side img {
      width: 100%;
      max-width: 350px;
      margin-bottom: 20px;
    }

    .left-side h2 {
      font-size: 26px;
      margin-bottom: 10px;
    }

    .left-side p {
      color: #4b5563;
      text-align: center;
    }

    .right-side {
      flex: 1.2;
      background: linear-gradient(180deg, #1e40af 0%, #2563eb 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    .form-box {
      width: 80%;
      background: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 10px;
      text-align: center;
    }

    .form-box h3 {
      margin-bottom: 20px;
      color: #1e3a8a;
      font-weight: 600;
    }

    .input-field {
      width: 100%;
      padding: 12px 15px;
      margin: 10px 0;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      outline: none;
    }

    .login-btn {
      width: 100%;
      background: #22c55e;
      border: none;
      color: white;
      padding: 12px;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
      transition: 0.3s;
    }

    .login-btn:hover {
      background: #16a34a;
    }

    .form-box a {
      display: block;
      margin-top: 15px;
      color: #2563eb;
      text-decoration: none;
      font-size: 14px;
    }

    .error-message {
      color: red;
      font-size: 14px;
      margin-bottom: 10px;
    }

    footer {
      position: absolute;
      bottom: 10px;
      width: 100%;
      text-align: center;
      color: #9ca3af;
      font-size: 13px;
    }
  </style>
</head>

<body>
  <div class="login-container">
    <div class="left-side">
      <img src="{{ asset('images/loginn.jpg') }}" alt="Ilustrasi Login">
      <h2>WELCOME BACK!</h2>
      <p>Enter your ID and Password to continue</p>
    </div>

    <div class="right-side">
    <form class="form-box" method="POST" action="{{ route('login.post') }}">
  @csrf

  <h3>SIGN IN TO ACCESS THE PORTAL</h3>

  @error('login_error')
    <div class="error-message">{{ $message }}</div>
  @enderror

  <input type="text" name="username" value="{{ old('username') }}" placeholder="Enter User Name Here" class="input-field" required>
  <input type="password" name="password" placeholder="Enter Password" class="input-field" required>
  <button type="submit" class="login-btn">Login</button>
</form>



      <footer>Copyright © 2022 CommLink Info Tech Ltd. All rights reserved.</footer>
    </div>
  </div>
</body>
</html>
