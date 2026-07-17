<?php
session_start();
include("database.php");

// Protect Page
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Admin cannot edit profile
if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin')
{
    echo "<script>
    alert('Admin cannot edit profile');
    window.location.href='dashboard.php';
    </script>";
    exit();
}

// Fetch User Data
$query = mysqli_query($conn,
"SELECT * FROM users WHERE id='$user_id'");

$user = mysqli_fetch_assoc($query);

$dashboard = "users.php";

// Create uploads folder automatically
if(!is_dir("uploads"))
{
    mkdir("uploads",0777,true);
}

// Update Profile
if(isset($_POST['update']))
{
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $gamer_name = $_POST['gamer_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $bio = $_POST['bio'];

    $photo_name = $user['profile_photo'];

    if(isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0)
    {
        $file_name = $_FILES['profile_photo']['name'];
        $tmp_name = $_FILES['profile_photo']['tmp_name'];

        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed = array("jpg","jpeg","png");

        if(in_array($file_ext,$allowed))
        {
            $photo_name = time().'_'.$file_name;

            if(!move_uploaded_file($tmp_name, "uploads/".$photo_name))
            {
                echo "<script>alert('Image upload failed');</script>";
            }
        }
        else
        {
            echo "<script>alert('Only JPG JPEG PNG allowed');</script>";
        }
    }
    if(strlen($phone) != 10 || !is_numeric($phone))
{
    echo "<script>
    alert('Phone number must be exactly 10 digits');
    window.location.href='profile.php';
    </script>";
    exit();
}

    $update = mysqli_query($conn,
    "UPDATE users SET
    fullname='$fullname',
    username='$username',
    gamer_name='$gamer_name',
    email='$email',
    phone='$phone',
    dob='$dob',
    address='$address',
    bio='$bio',
    profile_photo='$photo_name'
    WHERE id='$user_id'");

    if($update)
    {
        echo "<script>
        alert('Gamer Profile Updated!');
        window.location.href='profile.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Gamer Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Poppins:wght@300;400;600;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    color:white;
    font-family:'Poppins',sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:105px 18px 42px;
    overflow-x:hidden;
    background:
       
    linear-gradient(rgba(3,7,18,.80),rgba(3,7,18,.93)),
    radial-gradient(circle at 18% 18%, rgba(0,245,255,.26), transparent 32%),
    radial-gradient(circle at 84% 12%, rgba(255,0,168,.26), transparent 30%),
    radial-gradient(circle at 60% 95%, rgba(255,230,0,.12), transparent 34%),
    url('https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1600&q=80');
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}

body::before{
    content:"";
    position:fixed;
    inset:0;
    background-image:
        linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
    background-size:48px 48px;
    animation:gridMove 18s linear infinite;
    pointer-events:none;
    opacity:.55;
}

body::after{
    content:"";
    position:fixed;
    inset:0;
    background:linear-gradient(120deg, transparent 0%, rgba(0,245,255,.08) 45%, transparent 60%);
    animation:scan 5s ease-in-out infinite;
    pointer-events:none;
}

@keyframes gridMove{
    from{ background-position:0 0; }
    to{ background-position:48px 48px; }
}

@keyframes scan{
    0%,100%{ transform:translateX(-100%); }
    50%{ transform:translateX(100%); }
}

/* Top Buttons */
.top-buttons{
    position:fixed;
    top:22px;
    left:22px;
    display:flex;
    gap:14px;
    z-index:20;
}

.nav-btn{
    text-decoration:none;
    border:none;
    color:white;
    padding:11px 20px;
    border-radius:999px;
    font-weight:900;
    letter-spacing:.4px;
    background:linear-gradient(135deg,#ff005c,#7a00ff);
    box-shadow:0 0 18px rgba(255,0,120,.55);
    transition:.25s ease;
    cursor:pointer;
}

.nav-btn:hover{
    color:white;
    transform:translateY(-3px) scale(1.04);
    box-shadow:0 0 30px rgba(255,0,120,.9);
}

.home-btn{
    background:linear-gradient(135deg,#00d4ff,#005dff);
    box-shadow:0 0 18px rgba(0,212,255,.6);
}

.home-btn:hover{
    box-shadow:0 0 30px rgba(0,212,255,.95);
}

/* Card */
.profile-card{
    position:relative;
    z-index:2;
    width:540px;
    max-width:96vw;
    padding:36px;
    border-radius:26px;
    border:2px solid transparent;
    background:
        linear-gradient(rgba(17,23,42,.92),rgba(17,23,42,.92)) padding-box,
        linear-gradient(135deg,#00f5ff,#ff00a8,#ffe600) border-box;
    backdrop-filter:blur(16px);
    box-shadow:
        0 0 35px rgba(0,245,255,.24),
        0 0 70px rgba(255,0,168,.18),
        0 24px 75px rgba(0,0,0,.65);
    overflow:hidden;
}

.profile-card::before{
    content:"";
    position:absolute;
    inset:-2px;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,.16),transparent);
    transform:translateX(-130%);
    animation:shine 3.8s ease-in-out infinite;
}

@keyframes shine{
    0%,45%{ transform:translateX(-130%); }
    75%,100%{ transform:translateX(130%); }
}

.profile-card h2{
    position:relative;
    text-align:center;
    font-family:'Orbitron',sans-serif;
    font-size:32px;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:1.5px;
    margin-bottom:20px;
    background:linear-gradient(90deg,#00f5ff,#ff00a8,#ffe600);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.profile-img{
    position:relative;
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
    display:block;
    margin:0 auto 22px;
    border:4px solid #00f5ff;
    box-shadow:
        0 0 0 8px rgba(0,245,255,.08),
        0 0 35px rgba(0,245,255,.8),
        0 0 60px rgba(255,0,168,.35);
}

label{
    position:relative;
    display:block;
    margin-bottom:8px;
    font-size:13px;
    color:#9ff9ff;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:.7px;
}

.form-control{
    position:relative;
    background:#0b1020;
    border:1px solid rgba(0,245,255,.32);
    color:white;
    padding:13px 14px;
    border-radius:14px;
    font-weight:600;
    transition:.25s ease;
}

.form-control:focus{
    background:#0b1020;
    color:white;
    border-color:#ff00a8;
    box-shadow:0 0 20px rgba(255,0,168,.38);
}

.form-control::file-selector-button{
    border:none;
    border-radius:10px;
    margin-right:12px;
    padding:9px 14px;
    background:linear-gradient(135deg,#00d4ff,#005dff);
    color:white;
    font-weight:900;
    cursor:pointer;
}

textarea.form-control{
    min-height:92px;
    resize:vertical;
}

.btn-custom{
    position:relative;
    background:linear-gradient(135deg,#ff005c,#ff7a00);
    border:none;
    padding:14px;
    font-weight:1000;
    border-radius:16px;
    transition:.25s ease;
    color:white;
    text-transform:uppercase;
    letter-spacing:.8px;
    box-shadow:0 0 24px rgba(255,0,92,.52);
}

.btn-custom:hover{
    color:white;
    transform:translateY(-3px) scale(1.02);
    background:linear-gradient(135deg,#ff7a00,#ff005c);
    box-shadow:0 0 34px rgba(255,122,0,.75);
}

.back-btn{
    position:relative;
    background:linear-gradient(135deg,#00d4ff,#005dff);
    border:none;
    padding:14px;
    font-weight:1000;
    border-radius:16px;
    transition:.25s ease;
    text-decoration:none;
    color:white;
    display:block;
    text-align:center;
    text-transform:uppercase;
    letter-spacing:.8px;
    box-shadow:0 0 22px rgba(0,212,255,.52);
}

.back-btn:hover{
    color:white;
    transform:translateY(-3px) scale(1.02);
    box-shadow:0 0 34px rgba(0,212,255,.85);
}

hr{
    position:relative;
    border:none;
    height:2px;
    opacity:1;
    background:linear-gradient(90deg,transparent,#00f5ff,#ff00a8,transparent);
    margin-bottom:25px;
}

@media(max-width:600px){
    body{
        padding:110px 12px 24px;
        align-items:flex-start;
    }

    .top-buttons{
        left:50%;
        transform:translateX(-50%);
        justify-content:center;
        flex-wrap:wrap;
        width:calc(100% - 24px);
    }

    .profile-card{
        padding:28px 20px;
    }

    .profile-card h2{
        font-size:25px;
    }

    .profile-img{
        width:125px;
        height:125px;
    }
}
</style>

</head>

<body>

<div class="top-buttons">
    <button onclick="history.back()" class="nav-btn">
        ← Back
    </button>

    <a href="<?php echo $dashboard; ?>" class="nav-btn home-btn">
        Dashboard
    </a>
</div>

<div class="profile-card">

<div class="text-center mb-4">

<?php
if(!empty($user['profile_photo']) && file_exists("uploads/".$user['profile_photo']))
{
?>

<img src="uploads/<?php echo $user['profile_photo']; ?>?v=<?php echo time(); ?>" class="profile-img">

<?php
}
else
{
?>

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="profile-img">

<?php } ?>

</div>

<h2>Gamer Profile</h2>

<hr>

<form method="POST" enctype="multipart/form-data">

<div class="mb-4">
    <label>Upload Profile Photo</label>
    <input type="file" name="profile_photo" class="form-control" accept=".jpg,.jpeg,.png">
</div>

<div class="mb-3">
    <label>Full Name</label>
    <input type="text" name="fullname" class="form-control" value="<?php echo $user['fullname']; ?>">
</div>

<div class="mb-3">
    <label>Username</label>
    <input type="text" name="username" class="form-control" value="<?php echo $user['username']; ?>" required>
</div>

<div class="mb-3">
    <label>Gaming Name</label>
    <input type="text" name="gamer_name" class="form-control" value="<?php echo $user['gamer_name']; ?>">
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
</div>

<div class="mb-3">
    <label>Phone Number</label>
    <input type="number"   pattern="[0-9]{10}"
       maxlength="10"
       minlength="10"
       required
       title="Phone number must contain exactly 10 digits"name="phone" class="form-control" value="<?php echo $user['phone']; ?>">
</div>

<div class="mb-3">
    <label>Date of Birth</label>
    <input type="date" name="dob" class="form-control" value="<?php echo $user['dob']; ?>">
</div>

<div class="mb-3">
    <label>Address</label>
    <textarea name="address" class="form-control"><?php echo $user['address']; ?></textarea>
</div>

<div class="mb-4">
    <label>Bio</label>
    <textarea name="bio" class="form-control"><?php echo $user['bio']; ?></textarea>
</div>

<button type="submit" name="update" class="btn btn-custom w-100">
    Update Gamer Profile
</button>

</form>

<div class="mt-3">
    <a href="<?php echo $dashboard; ?>" class="back-btn">
        Back Dashboard
    </a>
</div>

</div>

</body>
</html>