@extends('layouts.login')

@section('title', 'Forgot Password')

@section('auth-content')
    <div class="col-lg-6 d-none d-lg-block bg-password-image"></div>
    <div class="col-lg-6">
        <div class="p-5">
            <div class="text-center">
                <h1 class="h4 text-gray-900 mb-2">Forgot Your Password?</h1>
                <p class="mb-4">We get it, stuff happens. Just enter your email address below
                    and we'll send you a link to reset your password!</p>
            </div>
           
            

             <form method="POST" action="{{ route('password.email') }}" class="sign-in-form">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-error" id="alert-message">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success" id="alert-message">
                        {{ session('status') }}
                    </div>
                @endif



                <div class="form-group">
                    <input type="email" name="email" class="form-control form-control-user" id="exampleInputEmail"
                        aria-describedby="emailHelp" placeholder="Enter Email Address..." required autofocus>
                </div>
                <a href="login.html" class="btn btn-primary btn-user btn-block">
                    Reset Password
                </a>
            </form>
            <hr>
          
            <div class="text-center">
                <a class="small" href="{{ route('show.login') }}">Already have an account? Login!</a>
            </div>
        </div>
    </div>
@endsection





              

                

