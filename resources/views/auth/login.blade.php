<!DOCTYPE html>
<html lang="en">
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="utf-8">
    <title>YETE MALI | ADMINISTRATEUR</title>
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
<div class="account-page"  style="background-image: url("{{asset('assets/img/bg_yetemali.png')}}");
    width: 100%;
    min-height: 100vh;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    padding: 15px;
    background-repeat: no-repeat;
    background-position: center;
    background-size: cover;
    position: relative;
    z-index: 1;">
    <div class="container">
        <h3 class="account-title text-white">Login</h3>
        <div class="account-box">
            <div class="account-wrapper">
                <div class="account-logo">
                    <a href="{{ route('dashboard') }}"><h3>CPECG YETE-MALI</h3></a>
                </div>
                 <form method="POST" action="{{ route('login') }}">
                     @csrf
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Mot de passe</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="form-group text-center custom-mt-form-group">
                        <button class="btn btn-primary btn-block account-btn" type="submit">Se connecter</button>
                    </div>
                   
                </form>
            </div>
        </div>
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