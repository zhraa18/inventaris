<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - STE-TC</title>
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>
  <!-- Menambahkan Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      background: linear-gradient(135deg, #003366, #00509e);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .login-card {
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
      max-width: 400px;
      width: 100%;
      text-align: center;
      animation: fadeIn 0.7s ease-in-out;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    .logo-container {
      margin-bottom: 20px;
    }

    .logo {
      width: 80px;
      height: auto;
    }

    .title {
      font-size: 28px;
      font-weight: 700;
      color: #003366;
      margin-bottom: 8px;
    }

    .subtitle {
      font-size: 16px;
      color: #666;
      margin-bottom: 30px;
    }

    .form-group {
      text-align: left;
      margin-bottom: 20px;
      position: relative;
    }

    .form-group label {
      display: block;
      font-size: 14px;
      color: #333;
      margin-bottom: 6px;
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 14px;
      outline: none;
      transition: 0.3s;
    }

    .form-group input:focus {
      border-color: #00509e;
      box-shadow: 0 0 6px rgba(0, 80, 158, 0.3);
    }

    /* Toggle mata */
    .toggle-password {
      position: absolute;
      right: 12px;
      top: 37px;
      cursor: pointer;
      font-size: 16px;
      color: #666;
    }

    .btn {
      width: 100%;
      padding: 12px;
      background: linear-gradient(135deg, #00509e, #003366);
      color: white;
      font-weight: 600;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    .error-message {
      margin-top: 15px;
      font-size: 14px;
      color: #d9534f;
    }

    @media (max-width: 480px) {
      .login-card {
        padding: 25px;
      }
      .title {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="logo-container">
      <img src="/images/logo-kai.png" alt="Logo KAI" class="logo" />
    </div>
    <div class="title">STE-TC</div>
    <div class="subtitle">Selamat Datang Kembali</div>

    <form action="{{ route('login') }}" method="POST">
      @csrf
      <div class="form-group">
        <label for="nipp">NIPP</label>
        <input type="text" name="nipp" id="nipp" value="{{ old('nipp') }}" required />
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required />
        <span class="toggle-password" onclick="togglePassword()">👁️</span>
      </div>

      <button type="submit" class="btn">Login</button>

      @if ($errors->any())
        <div class="error-message">{{ $errors->first() }}</div>
      @endif
    </form>
  </div>

<script>
  function togglePassword() {
    const passwordField = document.getElementById("password");
    const toggleIcon = document.querySelector(".toggle-password");
    if (passwordField.type === "password") {
      passwordField.type = "text";
      toggleIcon.innerHTML = '<i class="fas fa-eye-slash"></i>';  // Mata tertutup dengan garis silang
    } else {
      passwordField.type = "password";
      toggleIcon.innerHTML = '<i class="fas fa-eye"></i>';  // Mata terbuka
    }
  }
</script>

</body>
</html>
