<?php
namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    // الصفحة الرئيسية
    public function index()
    {
        // تمرير بيانات للعرض في view
        $data = [
            'title' => 'Home Page',
            'message' => 'Welcome to my MVC project!'
        ];

        return $this->view('home', $data);
    }

    // مثال: عرض مستخدم حسب ID (دعم dynamic routing)
    public function showUser($id)
    {
        // عادة هنا تجلب بيانات المستخدم من الـ Model
        // مثال مؤقت:
        $user = [
            'id' => $id,
            'name' => 'User ' . $id
        ];

        return $this->view('user', ['user' => $user]);
    }
}
