
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
    <meta charset="utf-8">
    <title>Yètè Mali | NTIC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('assets/img/yetemali.jpeg')}}">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/datetimepicker/css/tempusdominus-bootstrap-4.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/fullcalendar/fullcalendar.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/c3-chart/c3.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/summernote/dist/summernote-bs4.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/dragula/css/dragula.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/fullcalendar.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/twitter-bootstrap-wizard/form-wizard.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/lightbox/glightbox.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/icons/feather/feather.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/icons/flags/flags.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/icons/ionic/ionicons.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/material/materialdesignicons.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/icons/pe7/pe-icon-7.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/simpleline/simple-line-icons.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/icons/themify/themify.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/icons/typicons/typicons.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/icons/weather/weathericons.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/morris/morris.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/alertify/alertify.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/ion-rangeslider/css/ion.rangeSlider.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/scrollbar/scroll.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/stickynote/sticky.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/toastr/toatr.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
</head>

<div class="main-wrapper">

    <div class="header-outer">
        <div class="header" style="border: 2px yellow solid">
            <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar"><i class="fas fa-bars"
                    aria-hidden="true"></i></a>
            <a id="toggle_btn" class="float-left" href="javascript:void(0);">
                <img src="{{asset('assets/img/sidebar/icon-21.png')}}" alt="">
            </a>

            <ul class="nav float-left">
                <li>
                    <a href="index.html" class="mobile-logo d-md-block d-lg-none d-block"><img
                            src="{{asset('assets/img/yetemali.jpeg')}}" alt="" width="30" height="30"></a>
                </li>
            </ul>

            <ul class="nav user-menu float-right">
                
                <li class="nav-item dropdown has-arrow" style="background: yellow">
                    <a href="#" class=" nav-link user-link" data-toggle="dropdown" style="background: white">
                        <span class="user-img"><img class="rounded-circle" src="{{asset('assets/img/user.jpg')}}" width="30"
                                alt="Admin">
                            <span class="status online"></span></span>
                        <span style="font-weight: bold">Admin</span>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href=""> Profil</a>
                         <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                                    this.closest('form').submit();"> Deconnexion</a>
                            </form>
                        
                    </div>
                </li>
            </ul>
            <div class="dropdown mobile-user-menu float-right">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i
                        class="fas fa-ellipsis-v"></i></a>
                <div class="dropdown-menu dropdown-menu-right">
                   <a class="dropdown-item" href=""> Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                            this.closest('form').submit();"> Deconnexion</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-inner slimscroll">
            <div id="sidebar-menu" class="sidebar-menu">
                <div class="header-left" style="background: yellow">
                    <a href="" class="logo">
                        <img src="{{asset('assets/img/yetemali.jpeg')}}" class="rounded-circle" width="40" height="40" alt="">
                        <span class="text-uppercase" style="color: black">ADMIN-PRESENCE</span>
                    </a>
                </div>
                <ul class="sidebar-ul">
                    <li >
                        <a href="{{route('dashboard')}}"><img src="{{asset('assets/img/sidebar/icon-1.png')}}"
                                alt="icon"><span style="color: black;font-weight: bold">Tableau de bord</span></a>
                    </li>
                    <li class="submenu" style="box-shadow: 5px;border-radius: 3px 3px 3px black">
                        <a href="#"><img src="{{asset('assets/img/sidebar/icon-2.png')}}" alt="icon"> <span style="color: black;font-weight: bold"> GESTION EMPLOYES</span> <span
                                class="menu-arrow" style="color: rounded-circle"></span></a>
                        <ul class="list-unstyled" style="display: none;">
                            <li><a class="" href="{{ route('employes.create') }}"><span>NOUVEL EMPLOYE</span></a></li>
                            <li><a class="" href="{{ route('employes.index') }}"><span>LISTE EMPLOYES</span></a></li>
                        </ul>
                    </li>
                    <li class="submenu" style="box-shadow: 5px;border-radius: 3px 3px 3px black">
                        <a href="#"><img src="{{asset('assets/img/sidebar/icon-1.png')}}" alt="icon"> <span style="color: black;font-weight: bold"> GESTION DIRECTIONS</span> <span
                                class="menu-arrow" style="color: rounded-circle"></span></a>
                        <ul class="list-unstyled" style="display: none;">
                            <li><a class="" href="{{ route('agences.create') }}"><span>NOUVELLE DIRECTION</span></a></li>
                            <li><a class="" href="{{ route('agences.index') }}"><span>LISTE DIRECTION</span></a></li>
                        </ul>
                    </li>
                    <li class="submenu" style="box-shadow: 5px;border-radius: 3px 3px 3px black">
                        <a href="#"><img src="{{asset('assets/img/sidebar/icon-19.png')}}" alt="icon"> <span style="color: black;font-weight: bold"> GESTION SERVICES</span> <span
                                class="menu-arrow" style="color: rounded-circle"></span></a>
                        <ul class="list-unstyled" style="display: none;">
                            <li><a class="" href="{{ route('services.create') }}"><span>NOUVEAU SERVICE</span></a></li>
                            <li><a class="" href="{{ route('services.index') }}"><span>LISTE SERVICE</span></a></li>
                        </ul>
                    </li>
                    <li class="submenu" style="box-shadow: 5px;border-radius: 3px 3px 3px black">
                        <a href="#"><img src="{{asset('assets/img/sidebar/icon-1.png')}}" alt="icon"> <span style="color: black;font-weight: bold"> GESTION PRESENCE</span> <span
                                class="menu-arrow" style="color: rounded-circle"></span></a>
                        <ul class="list-unstyled" style="display: none;">
                            <li><a class="" href="{{ route('presences.scanner') }}"><span>SCANNE</span></a></li>
                            <li><a class="" href="{{ route('presences.index') }}"><span>LISTE PRESENCE</span></a></li>
                        </ul>
                    </li>
                    <li class="submenu" style="box-shadow: 5px;border-radius: 3px 3px 3px black">
                        <a href="#"><img src="{{asset('assets/img/sidebar/icon-3.png')}}" alt="icon"> <span style="color: black;font-weight: bold"> GESTION UTILISATEUR</span> <span
                                class="menu-arrow" style="color: rounded-circle"></span></a>
                        <ul class="list-unstyled" style="display: none;">
                            <li><a class="" href="{{ route('users.create') }}"><span>NOUVEL</span></a></li>
                            <li><a class="" href="{{ route('users.index') }}"><span>LISTE PRESENCE</span></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>



    <div class="page-wrapper">
        <div class="content container-fluid">

            <div class="page-header" style="border:2px solid rgb(38, 2, 72)">
                <div class="row">
                    <div class="col-md-6">
                        <h3 class="page-title mb-0">Tableau de bord</h3>
                    </div>
                    <div class="col-md-6">
                        <ul class="breadcrumb mb-0 p-0 float-right">
                            <li class="breadcrumb-item" style="font-weight:bold"><a href=""><i class="fas fa-home"></i> Accueil</a></li>
                            <li class="breadcrumb-item" style="font-weight:bold"><span style="font-weight:bold">Administration</span></li>
                        </ul>
                    </div>
                </div>
            </div>

            @yield("contenu")
            
           
        </div>
    </div>

</div>
<script src="{{asset('assets/js/jquery-3.6.0.min.js')}}"></script>
<script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('assets/js/jquery.slimscroll.js')}}"></script>
<script src="{{asset('assets/js/moment.min.js')}}"></script>
<script src="{{asset('assets/plugins/datetimepicker/js/tempusdominus-bootstrap-4.min.js')}}"></script>
<script src="{{asset('assets/plugins/theia-sticky-sidebar/ResizeSensor.js')}}"></script>
<script src="{{asset('assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js')}}"></script>
<script src="{{asset('assets/js/apexcharts.js')}}"></script>
<script src="{{asset('assets/js/chart-data.js')}}"></script>
<script src="{{asset('assets/plugins/morris/raphael-min.js')}}"></script>
<script src="{{asset('assets/plugins/morris/morris.min.js')}}"></script>
<script src="{{asset('assets/plugins/clipboard/clipboard.min.js')}}"></script>
<script src="{{asset('assets/plugins/countup/jquery.counterup.min.js')}}"></script>
<script src="{{asset('assets/plugins/countup/jquery.waypoints.min.js')}}"></script>
<script src="{{asset('assets/plugins/countup/jquery.missofis-countdown.js')}}"></script>
<script src="{{asset('assets/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/plugins/dragula/js/dragula.min.js')}}"></script>
<script src="{{asset('assets/plugins/dragula/js/drag-drop.min.js')}}"></script>
<script src="{{asset('assets/js/tagsinput.js')}}"></script>
<script src="{{asset('assets/plugins/fileupload/fileupload.min.js')}}"></script>
<script src="{{asset('assets/js/form-validation.js')}}"></script>
<script src="{{asset('assets/plugins/twitter-bootstrap-wizard/jquery.bootstrap.wizard.min.js')}}"></script>
<script src="{{asset('assets/plugins/twitter-bootstrap-wizard/prettify.js')}}"></script>
<script src="{{asset('assets/plugins/twitter-bootstrap-wizard/form-wizard.js')}}"></script>
<script src="{{asset('assets/plugins/lightbox/glightbox.min.js')}}"></script>
<script src="{{asset('assets/plugins/lightbox/lightbox.js')}}"></script>
<script src="{{asset('assets/plugins/timeline/horizontal-timeline.js')}}"></script>
<script src="{{asset('assets/js/fullcalendar.min.js')}}"></script>
<script src="{{asset('assets/js/jquery.fullcalendar.js')}}"></script>
<script src="{{asset('assets/plugins/ion-rangeslider/js/ion.rangeSlider.min.js')}}"></script>
<script src="{{asset('assets/plugins/ion-rangeslider/js/custom-rangeslider.js')}}"></script>
<script src="{{asset('assets/plugins/raty/jquery.raty.js')}}"></script>
<script src="{{asset('assets/plugins/raty/custom.raty.js')}}"></script>
<script src="{{asset('assets/plugins/scrollbar/scrollbar.min.js')}}"></script>
<script src="{{asset('assets/plugins/scrollbar/custom-scroll.js')}}"></script>
<script src="{{asset('assets/js/jquery-ui.min.js')}}"></script>
<script src="{{asset('assets/plugins/stickynote/sticky.js')}}"></script>
<script src="{{asset('assets/plugins/sweetalert/sweetalert2.all.min.js')}}"></script>
<script src="{{asset('assets/plugins/sweetalert/sweetalerts.min.js')}}"></script>
<script src="{{asset('assets/plugins/summernote/summernote-bs4.min.js')}}"></script>
<script src="{{asset('assets/plugins/toastr/toastr.min.js')}}"></script>
<script src="{{asset('assets/plugins/toastr/toastr.js')}}"></script>
<script src="{{asset('assets/js/app.js')}}"></script>
</body>

</html>