<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Change Password</title>
    <link href="https://fonts.googleapis.com/css?family=Karla:400,700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.materialdesignicons.com/4.8.95/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= ASSETSPATH ?>css/register.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
        integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body cz-shortcut-listen="true">
    <main class="d-flex align-items-center min-vh-100 py-3 py-md-0">
        <div class="container justify-content-center">
            <div class="card login-card shadow-lg justify-content-center">
                <div class="row no-gutters justify-content-center">

                    <div class="col-md-6 justify-content-center">
                        <div class="card-body text-center  justify-content-center" style="width: 100%;">
                            
                            <h2><b>Change Password</b></h2>
                            <form id="regForm" action="" class="justify-content-center" style="height: 450px;">
                                <!-- One "tab" for each step in the form: -->
                                <div class="form-group">
                                    <div class="tab">
                                        <p class="text-left">Enter Your Email</p>
                                        <div class="input-group mb-0">
                                            <input type="text" class="form-control" placeholder="Enter Your Email"
                                                value="" oninput="this.className = ''">
                                            
                                        </div>
                                        <br>
                                        <input type="button"
                                            style="width:80px;background-color: #F87306;color:white;border-radius:20px;"
                                           onclick="send_otp" value="Get OTP" >
                                        <p class="text-left mt-3">Enter OTP</p>
                                        <input class="form-control" placeholder="Enter 6 Digit Code... "
                                            oninput="this.className = ''">
                                        <a class="button" style="color: #F87306;float: left;"><i
                                                class="fa fa-redo "></i> &nbsp;Send Again</a>
                                    </div>
                                </div>
                               

                                    <div class="form-group"></div>

                                    <div style="overflow:auto;">
                                        <div style="float:right;">
                                            <button class="mybtn" type="button" id="verifyBtn" >Verify</button>
                                               
                                           
                                        </div>
                                    </div>

                                    <!-- Circles which indicates the steps of the form: -->
                                    <div style="text-align:center;margin-top:40px;">
                                        <span class="step"></span>
                                        <span class="step"></span>

                                    </div>

                            </form>
                            
                        </div>
                    </div>
                </div>
            </div>

        </div>
    
</body>

</html>