<?php

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>

    <style>

        body{

            transition: all 3s;
            background: url(Images/PlaneSmall.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            background-position-x: center;
            padding-top: 5px;
            height: 100dvh;
        }
        form{
            display: block;
            justify-content: space-around;
            background: rgb(0, 0, 90, 0.9);
            padding: 4rem;
            width: 200px;
            margin: 2rem auto;

        }
        .form_content{
            display: block;
            
            

        }
        textarea{
            width: 190px;
            outline: none;
        }
        input {
            display: flex;
            margin-bottom: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            justify-self: center;
        }
        button{
            display: flex;
            border-radius: 7px;
            padding: 0.3rem 2rem;
            margin-left: 2rem;
            background: #393939;
            color: #ffff;
            outline: 0;

        }
    </style>
</head>
<body>

<form action="">
<div class="form__content">
    
    <input type="email" name="emai" placeholder="Enter your email address">
</form>
<textarea name="message"  cols="15" rows="10" placeholder="message"></textarea>
<button type="submit">Submit</button>
</div>
    
</body>
</html>