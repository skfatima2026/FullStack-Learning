<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h3>Register</h3>

<input type="text" id="name" placeholder="Name" required><br><br>
<input type="email" id="email" placeholder="Email" required><br><br>
<input type="password" id="password" placeholder="Password" required><br><br>

<input type="submit" id="registerBtn" value="Register">

<p id="msg"></p>

<script>
$(document).ready(function () {

    $('#registerBtn').click(function () {

        let name = $('#name').val().trim();
        let email = $('#email').val().trim();
        let password = $('#password').val().trim();

        // // client-side validation
        // if (name === '' || email === '' || password === '') {
        //     $('#msg').css('color', 'red').text('All fields are required');
        //     return;
        // }

        $.ajax({
            url: "http://localhost/MyCI4/register
",
            type: "POST",
            data: {
                name: name,
                email: email,
                password: password
            },
            success: function (response) {
                if (response.status === true) {
                    $('#msg').css('color', 'green').text(response.message);
                    $('#name, #email, #password').val('');
                } else {
                    $('#msg').css('color', 'red').text(response.message);
                }
            }
        });

    });

});
</script>

</body>
</html>
