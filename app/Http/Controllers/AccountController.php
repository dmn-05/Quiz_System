<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class AccountController extends Controller
{
  // public function register()
  // {
  //   if ($_SERVER["REQUEST_METHOD"] == "POST") {

  //     $name = trim($_POST["name"]);
  //     $email = trim($_POST["email"]);
  //     $password = $_POST["password"];
  //     $confirmPassword = $_POST["confirm_password"];

  //     $errors = [];

  //     if (empty($name)) {
  //       $errors[] = "Tên không được để trống";
  //     }

  //     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  //       $errors[] = "Email không đúng định dạng";
  //     }

  //     if (strlen($password) < 6) {
  //       $errors[] = "Mật khẩu phải ít nhất 6 ký tự";
  //     }

  //     // kiểm tra confirm password
  //     if ($password !== $confirmPassword) {
  //       $errors[] = "Mật khẩu nhập lại không khớp";
  //     }

  //     $userModel = new User();

  //     if ($userModel->findByEmail($email)) {
  //       $errors[] = "Email đã tồn tại";
  //     }

  //     if (!empty($errors)) {
  //       foreach ($errors as $err) {
  //         echo "<p style='color:red'>$err</p>";
  //       }
  //       return;
  //     }

  //     $passwordHash = password_hash($password, PASSWORD_DEFAULT);

  //     $userModel->create($name, $email, $passwordHash);

  //     header("Location: index.php?action=login");
  //   }

  //   require "../views/register.php";
  // }

  public function login(Request $request)
  {
    $email = $request->email;
    $password = $request->password;

    $user = User::where('email', $email)->first();

    if ($user && $password == $user->password) {

      Auth::login($user); // Laravel tự lưu session

      if ($user->role == 'admin') {
        return redirect('/admin/quizzes');
      }

      return redirect('/');
    }

    return back()->with('error', 'Sai email hoặc mật khẩu');
  }

  public function loginForm()
  {
    if (Auth::check()) {
      return redirect('/');
    }
    return view('login');
  }

  public function registerForm()
  {
    return view('register');
  }
  // Đăng xuất
  public function logout()
  {
    Auth::logout();
    return redirect('/login');
  }
}
