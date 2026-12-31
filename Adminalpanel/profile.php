<?php
include("../dbc.php");
session_start();
if(isset($_SESSION["username"])){
    $sql="select * from user where name='".$_SESSION["username"]."'";
    $res=$conn->query($sql);
    if($res->num_rows>0){
        while($row=mysqli_fetch_assoc($res)){
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | FireBun</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 15px;
            font-family: Arial, sans-serif;
            background: #f7f1e9;
            color: #302019;
        }

        .profile-card {
            max-width: 550px;
            margin: auto;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(60, 35, 20, 0.12);
        }

        .profile-header {
            background: #552b1b;
            color: white;
            text-align: center;
            padding: 35px 20px;
        }

        .avatar {
            width: 85px;
            height: 85px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: #f4a340;
            color: #552b1b;
            font-size: 36px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-header h2 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        .profile-header p {
            margin: 0;
            color: #f0d9c8;
            font-size: 14px;
        }

        .profile-body {
            padding: 28px;
        }

        .section-title {
            font-size: 18px;
            margin: 0 0 22px;
            color: #552b1b;
        }

        .info-row {
            padding: 16px 0;
            border-bottom: 1px solid #eee5dc;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-size: 13px;
            color: #8b817a;
            margin-bottom: 7px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .profile-footer {
            background: #fff8f0;
            padding: 18px;
            text-align: center;
            color: #8b5b3e;
            font-size: 13px;
        }

        @media (max-width: 480px) {
            body {
                padding: 20px 12px;
            }

            .profile-body {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="profile-card">

        <div class="profile-header">
            <div class="avatar">
                <?php echo strtoupper(substr($row["name"], 0, 1)); ?>
            </div>

            <h2><?php echo htmlspecialchars($row["name"]); ?></h2>
            <p>FireBun Customer Profile</p>
        </div>

        <div class="profile-body">

            <h3 class="section-title">Personal Information</h3>

            <div class="info-row">
                <div class="info-label">Full Name</div>
                <div class="info-value">
                    <?php echo htmlspecialchars($row["name"]); ?>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Email Address</div>
                <div class="info-value">
                    <?php echo htmlspecialchars($row["email"]); ?>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Delivery Address</div>
                <div class="info-value">
                    <?php echo htmlspecialchars($row["adress"]); ?>
                </div>
            </div>

        </div>

        <div class="profile-footer">
            Thank you for being a part of FireBun!
        </div>

    </div>

</body>
</html>

<?php
    } 
    }
}
?>