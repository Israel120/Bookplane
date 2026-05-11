<?php
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       .nav_container{
            display: flex;
            flex-direction: column;
            background: tomato;
            justify-content: center;
            align-items: center;
            font-size: 1.2rem;
            align-content: center;
            padding: 0.50rem;
           
            
        }

         h2{
            display: block;
            justify-content: center;
            align-content: center;
            padding-left: 3rem;
            margin: 0;
            
            
            
        }

        .navigation_list, li{
            display: block;
            padding-left:1rem ;
            margin: 1rem;
           
          
           
        }

        li a{
             text-decoration: none;
             
        }
        li a:hover{
            color: yellow;
        }

        /* Footer  */
        footer{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100dvh;
            
        }
        .footer_content{
            background: tomato;
            width: 100%;
            text-align: center;
            align-self: flex-end;
            font-size: 1.3rem;
        }



        @media screen and (min-width:768px) {
            .nav_container{
                display: flex;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                padding: 1.3rem;
            }

            .navigation_list, li{
                display: inline;
            }
            li a{
                font-size: 1.5rem;
            }
            h2{
                padding-left: 0;
                
            }
            li a:hover{
                color: yellowgreen;
            }
        }


    </style>
</head>
<body>


    <section class="nav_container">
        <h2>Welcome</h2>
        <nav>
            <ul class="navigation_list">
                <li><a href="">Contact</a></li>
                <li><a href="">Home</a></li>
                <li><a href="">Book now</a></li>
                <li><a href="">Login</a></li>
            </ul>
        </nav>
        
    </section>

    <footer>
        <div class="footer_content">
            <p>&copy;2026 BookPlane.ng</p>
        </div>
    </footer>

    
</body>
</html>