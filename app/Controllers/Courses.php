<?php

namespace App\Controllers;

class Courses extends BaseController
{

    public function index()
    {

    }

    public function view_courses(){

    }

    public function create_course(){

    }

    public function student_courses(){
        $data = [];
        return view('layout/header').view('courses/student_courses',$data).view('layout/footer');
    }

}