<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h3>Register</h3>

<form id="registerForm">
    <input type="text" id="name" placeholder="Name" required><br><br>
    <input type="email" id="email" placeholder="Email" required><br><br>
    <input type="password" id="password" placeholder="Password" required><br><br>

    <button type="submit">Register</button>
</form>

<p id="msg"></p>

<script>
$(document).ready(function () {

    $('#registerForm').submit(function (e) {
        e.preventDefault(); // page reload stop

        var name = $('#name').val().trim();
        var email = $('#email').val().trim();
        var password = $('#password').val().trim();

        $.ajax({
            url: "/register",
            type: "POST",
            data: {
                name: name,
                email: email,
                password: password
            },
            success: function (response) {
                if (response.status === true) {
                    $('#msg').css('color','green').text(response.message);
                    $('#registerForm')[0].reset();
                } else {
                    $('#msg').css('color','red').text(response.message);
                }
            }
        });

    });

});
</script>

</body>
</html>
