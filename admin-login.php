<?php
 if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $id = $_POST['admin-id'];
    $passcode = $_POST['passcode'];
    require_once('includes/formValidator.php');
    $validate = new UserValidation();
    $validate->loginFormValidation($id, $passcode);
 }
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/sign-in.css" />
  </head>
  <body class="">
    <div
      class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle"
    >
      <button
        class="btn btn-bd-primary py-2 dropdown-toggle d-flex align-items-center"
        id="bd-theme"
        type="button"
        aria-expanded="false"
        data-bs-toggle="dropdown"
        aria-label="Toggle theme (auto)"
      >
        <svg class="bi my-1 theme-icon-active" width="1em" height="1em">
          <use href="#circle-half"></use>
        </svg>
        <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
      </button>
      <ul
        class="dropdown-menu dropdown-menu-end shadow"
        aria-labelledby="bd-theme-text"
      >
        <li>
          <button
            type="button"
            class="dropdown-item d-flex align-items-center"
            data-bs-theme-value="light"
            aria-pressed="false"
          >
            <svg class="bi me-2 opacity-50" width="1em" height="1em">
              <use href="#sun-fill"></use>
            </svg>
            Light
            <svg class="bi ms-auto d-none" width="1em" height="1em">
              <use href="#check2"></use>
            </svg>
          </button>
        </li>
        <li>
          <button
            type="button"
            class="dropdown-item d-flex align-items-center"
            data-bs-theme-value="dark"
            aria-pressed="false"
          >
            <svg class="bi me-2 opacity-50" width="1em" height="1em">
              <use href="#moon-stars-fill"></use>
            </svg>
            Dark
            <svg class="bi ms-auto d-none" width="1em" height="1em">
              <use href="#check2"></use>
            </svg>
          </button>
        </li>
        <li>
          <button
            type="button"
            class="dropdown-item d-flex align-items-center active"
            data-bs-theme-value="auto"
            aria-pressed="true"
          >
            <svg class="bi me-2 opacity-50" width="1em" height="1em">
              <use href="#circle-half"></use>
            </svg>
            Auto
            <svg class="bi ms-auto d-none" width="1em" height="1em">
              <use href="#check2"></use>
            </svg>
          </button>
        </li>
      </ul>
    </div>
    <header>
      <div class="container">
        <header class="d-flex justify-content-center py-3">
          <ul class="nav nav-pills">
            <li class="nav-item">
              <a href="admin-cover.php" class="nav-link active" aria-current="page">Home</a>
            </li>
            <li class="nav-item"><a href="../teacher.fusis.com/staffLogin.php" class="nav-link">Staff Lofin</a></li>
            <li class="nav-item"><a href="admin-cover.php" class="nav-link">Admin Home</a></li>
            <li class="nav-item"><a href="#" class="nav-link">FAQs</a></li>
          </ul>
        </header>
      </div>
    </header>
    <main class="align-items-center py-4">
      <div class="form-signin w-75 m-auto">
        <form action="" method="post">
            <div class="text-center sign-imgs">
                <img  src="utilities/images/mainlogo.jpg" style="mix-blend-mode: multiply;" alt="" class="h-25 w-25" />          
                <h1 class="h3 mb-3 bmw fw-normal">Please sign in</h1>
            </div>

          <div class="form-floating">
            <input
              type="text"
              class="form-control"
              id="floatingInput"
              name="admin-id"
              placeholder="name@example.com"
            />
            <label for="floatingInput">Email address</label>
          </div>
          <div class="form-floating">
            <input
              type="password"
              class="form-control"
              id="floatingPassword"
              name="passcode"
              placeholder="Password"
            />
            <label for="floatingPassword">Password</label>
          </div>

          <div class="form-check text-start my-3">
            <input
              class="form-check-input"
              type="checkbox"
              value="remember-me"
              id="flexCheckDefault"
            />
            <label class="form-check-label" for="flexCheckDefault">
              Remember me
            </label>
          </div>
          <button class="btn btn-primary w-100 py-2" name="login" type="submit">
            Sign in
          </button>
        </form>
      </div>
    </main>
    <footer
      class="footer mt-auto py-3 border-top-1 bg-body-tertiary position-fixed bottom-0 mb-0 w-100"
    >
      <div class="container">
        <div class="row">
          <div class="col-6">
            <h3 class="text-secondary my-2">The Company</h3>
          </div>
          <div class="col-6">
            <div class="text-end">
              <p class="my-2 text-body-secondary">&copy; 2017–2024</p>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </body>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="js/color-modes.js"></script>
</html>
