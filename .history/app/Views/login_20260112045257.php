<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Login</h2>

<input type="email" id="email" placeholder="Email" required><br><br>
<input type="password" id="password" placeholder="Password" required><br><br>

<input type="submit" id="loginBtn" value="Login">

<p id="msg"></p>

<script>
$('#loginBtn').click(function () {

    // 1️⃣ input values read karo
    let email = $('#email').val();
    let password = $('#password').val();

    // 2️⃣ simple validation
    // if (email === '' || password === '') {
    //     $('#msg').html('All fields required');
    //     return;
    // }

    // 3️⃣ AJAX call
    $.ajax({
        url: "http://localhost/MyCI4/login-check",
        type: "POST",
        data: {
            email: email,
            password: password
        },
        success: function (response) {

            let res = JSON.parse(response);

if (res.status === 'success') {

    // token store
    localStorage.setItem('token', res.token);

    $('#msg').html('Login successful');

    console.log('Stored token:', localStorage.getItem('token'));
}
 else {
                $('#msg').html(res.message);
            }
        }
    });
});
</script>

</body>
</html>
