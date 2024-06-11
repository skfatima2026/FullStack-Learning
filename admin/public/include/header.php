<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php /* <title><?= $this->settings->project_name ?> </title>*/ ?>

    <!-- ================= Favicon ================== -->
    <!-- Standard -->
    <link rel="shortcut icon" href="http://placehold.it/64.png/000/fff">
    <!-- Retina iPad Touch Icon-->
    <link rel="apple-touch-icon" sizes="144x144" href="http://placehold.it/144.png/000/fff">
    <!-- Retina iPhone Touch Icon-->
    <link rel="apple-touch-icon" sizes="114x114" href="http://placehold.it/114.png/000/fff">
    <!-- Standard iPad Touch Icon-->
    <link rel="apple-touch-icon" sizes="72x72" href="http://placehold.it/72.png/000/fff">
    <!-- Standard iPhone Touch Icon-->
    <link rel="apple-touch-icon" sizes="57x57" href="http://placehold.it/57.png/000/fff">

    <!-- Styles -->
    <link href="<?php echo ASSETSPATH; ?>css\lib\font-awesome.min.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\Chart.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\custom.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\track.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\lib\themify-icons.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\lib\owl.carousel.min.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\lib\owl.theme.default.min.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\lib\weather-icons.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\lib\mmc-chat.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\lib\sidebar.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="<?php echo ASSETSPATH; ?>css\lib\unix.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\style1.css" rel="stylesheet">


    <link href="<?php echo ASSETSPATH; ?>css\lib\data-table\buttons.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\lib\sweetalert\sweetalert.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/css/bootstrap-timepicker.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/css/bootstrap-timepicker.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- <link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css" /> -->
    <!-- Load the Latest Bootstrap 5 Stylesheet -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/css/iconpicker/bootstrapicons-iconpicker.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous" /> -->
    <link href="<?php echo ASSETSPATH; ?>css\iconpicker\bootstrapicons-iconpicker.min.css" rel="stylesheet"/>
    
    <!-- Load the Latest Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" />
    <!-- Load the Icon Picker's Stylesheet -->
    <link href="<?php echo ASSETSPATH ?>css/bootstrapicons-iconpicker.css" rel="stylesheet" />
    <style>
        form .error {
            color: #FA001A;
        }

        .radio-custom label {
            position: absolute;
            top: 23px;
            left: 15px;
        }

        .date-custom label {
            width: 100%;
            position: absolute;
            top: 43px;
            left: 0;
        }

        .image-custom label {
            position: absolute;
            top: 32px;
            float: left;
            left: -550px;
            font-size: 14px;
            font-weight: 400;
            font-family: 'Montserrat', sans-serif;
        }

        .fileuploadvalid {
            display: none
        }

        /* Hide the browser's default checkbox */
        .container input {
            position: absolute;
            opacity: 0;
            height: 0;
            width: 0;
        }

        /* Create a custom checkbox */
        .checkmark {
            position: absolute;
            top: 0;
            left: 0;
            height: 25px;
            width: 25px;
            background-color: #eee;
        }

        /* On mouse-over, add a grey background color */
        .container:hover input~.checkmark {
            background-color: #ccc;
        }

        /* When the checkbox is checked, add a blue background */
        .container input:checked~.checkmark {
            background-color: #F87306;
        }

        /* Create the checkmark/indicator (hidden when not checked) */
        .checkmark:after {
            content: "";
            position: absolute;
            display: none;
        }

        /* Show the checkmark when checked */
        .container input:checked~.checkmark:after {
            display: block;
        }

        /* Style the checkmark/indicator */
        .container .checkmark:after {
            left: 10px;
            top: 6px;
            width: 5px;
            height: 10px;
            border: solid white;
            border-width: 0 3px 3px 0;
            -webkit-transform: rotate(45deg);
            -ms-transform: rotate(45deg);
            transform: rotate(45deg);
        }
    </style>

</head>

<body>
    <?php /*
    $success_message = $this->session->flashdata('success');
    $error_message = $this->session->flashdata('error');*/
    ?>