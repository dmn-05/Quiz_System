<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Dashboard">
    <meta name="keyword" content="Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">

    <title>Admin-Quiz</title>

    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/font-awesome/css/font-awesome.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/zabuto_calendar.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/js/gritter/css/jquery.gritter.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/lineicons/style.css') }}">

    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/css/style-responsive.css') }}" rel="stylesheet">

    <script src="{{ asset('assets/js/chart-master/Chart.js') }}"></script>
</head>

<body>

    <section id="container">
        <!-- **********************************************************************************************************************************************************
      TOP BAR CONTENT & NOTIFICATIONS
      *********************************************************************************************************************************************************** -->
        <!--header start-->
        <header class="header black-bg">
            <div class="sidebar-toggle-box">
                <div class="fa fa-bars tooltips" data-placement="right"></div>
            </div>
            <!--logo start-->
            <a href="index.html" class="logo"><b>Quiz</b></a>
            <!--logo end-->
            <div class="top-menu">
                <ul class="nav pull-right top-menu">
                    <li><a class="logout" href="/logout">Đăng xuất</a></li>
                </ul>
            </div>
        </header>
        <!--header end-->

        <!-- **********************************************************************************************************************************************************
      MAIN SIDEBAR MENU
      *********************************************************************************************************************************************************** -->
        <!--sidebar start-->
        <aside>
            <div id="sidebar" class="nav-collapse ">
                <!-- sidebar menu start-->
                <ul class="sidebar-menu" id="nav-accordion">

                    <p class="centered"><a href="profile.html"><img src="{{ asset('assets/img/ui-sam.jpg') }}"
                                class="img-circle" width="60"></a></p>
                    <h5 class="centered">{{ Auth::user()->name}}</h5>

                    <li class="mt">
                        <a href="/admin">
                            <i class="fa fa-dashboard"></i>
                            <span>Home</span>
                        </a>
                    </li>

                    <li class="sub-menu">
                        <a href="{{ route('admin.quiz.index') }}">
                            <i class=" fa fa-bar-chart-o"></i>
                            <span>Quiz</span>
                        </a>

                    </li>
                    <li class="active" class="sub-menu">
                        <a href="{{ route('admin.question.index') }}">
                            <i class=" fa fa-bar-chart-o"></i>
                            <span>Question</span>
                        </a>
                    </li>
                    <li class="sub-menu">
                        <a href="{{ route('admin.attempt.index') }}">
                            <i class=" fa fa-bar-chart-o"></i>
                            <span>Attempt</span>
                        </a>
                    </li>
                    <li class="sub-menu">
                        <a href="{{ route('admin.user.index') }}">
                             <i class=" fa fa-bar-chart-o"></i>
                            <span>Account</span>
                        </a>
                    </li>
                    

                </ul>
                <!-- sidebar menu end-->
            </div>
        </aside>
        <!--sidebar end-->

        @yield('content')

        <!--main content end-->
    </section>


    <!-- js placed at the end of the document so the pages load faster -->
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-1.8.3.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

    <script src="{{ asset('assets/js/jquery.dcjqaccordion.2.7.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.scrollTo.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.nicescroll.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.sparkline.js') }}"></script>

    <script src="{{ asset('assets/js/common-scripts.js') }}"></script>

    <script src="{{ asset('assets/js/gritter/js/jquery.gritter.js') }}"></script>
    <script src="{{ asset('assets/js/gritter-conf.js') }}"></script>

    <script src="{{ asset('assets/js/sparkline-chart.js') }}"></script>
    <script src="{{ asset('assets/js/zabuto_calendar.js') }}"></script>
</body>

</html>
