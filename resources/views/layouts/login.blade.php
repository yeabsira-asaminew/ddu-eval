
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <title>@yield('title') | DDUDCB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Yeabsira A." name="Developer" />
    <link rel="shortcut icon" href="{{ asset('assets/favicon/favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>

    <!-- Styles / Scripts -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">

    @vite([
    'resources/css/sb-admin-2.min.css',
    'resources/css/vendor/fontawesome-free/css/all.min.css',
    'resources/js/app.js',            
    'resources/js/sb-admin-2.min.js',
    'resources/js/vendor/jquery.min.js',
    'resources/js/vendor/bootstrap.bundle.min.js',
    'resources/js/vendor/jquery.easing.min.js'
])


</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            @yield('content-auth')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--
     <script>
         // Toggle password visibility
         document.addEventListener("DOMContentLoaded", function() {
             const togglePassword = document.getElementById("togglePassword");
             const passwordInput = document.getElementById("password");

             togglePassword.addEventListener("click", function() {
                 const isPassword = passwordInput.type === "password";
                 passwordInput.type = isPassword ? "text" : "password";

                 // Toggle Font Awesome classes
                 togglePassword.classList.toggle("fa-eye");
                 togglePassword.classList.toggle("fa-eye-slash");
             });
         });
     </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alertBox = document.getElementById('alert-message');
            if (alertBox) {
                setTimeout(() => {
                    alertBox.style.animation = 'fadeOut 0.3s ease-in-out forwards';
                    setTimeout(() => alertBox.remove(), 300); // remove after fade-out
                }, 3000);
            }
        });
    </script>
-->

</body>

</html>
 

 
