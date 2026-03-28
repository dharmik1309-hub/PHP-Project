
<?php
include_once('hms/include/config.php');
$symptomResult = null;
if(isset($_POST['submit']))
{
$name=$_POST['fullname'];
$email=$_POST['emailid'];
$mobileno=$_POST['mobileno'];
$descrption=$_POST['description'];
$query=mysqli_query($con,"insert into tblcontactus(fullname,email,contactno,message) value('$name','$email','$mobileno','$descrption')");
echo "<script>alert('Your information succesfully submitted');</script>";
echo "<script>window.location.href ='index.php'</script>";

}

if(isset($_POST['symptom_submit']))
{
    $symptomInput = trim($_POST['symptoms'] ?? '');
    $symptomText = strtolower($symptomInput);
    $matchedConditions = array();

    $triageRules = array(
        array(
            'condition' => 'Common Cold / Viral Flu',
            'department' => 'General Medicine',
            'keywords' => array('fever', 'cough', 'cold', 'sore throat', 'runny nose', 'body ache')
        ),
        array(
            'condition' => 'Migraine / Tension Headache',
            'department' => 'Neurology',
            'keywords' => array('headache', 'nausea', 'light sensitivity', 'dizziness')
        ),
        array(
            'condition' => 'Gastritis / Acid Reflux',
            'department' => 'Gastroenterology',
            'keywords' => array('stomach pain', 'acidity', 'bloating', 'heartburn', 'vomiting')
        ),
        array(
            'condition' => 'Cardiac Concern',
            'department' => 'Cardiology',
            'keywords' => array('chest pain', 'shortness of breath', 'palpitations', 'pressure in chest')
        ),
        array(
            'condition' => 'Allergy / Skin Irritation',
            'department' => 'Dermatology',
            'keywords' => array('rash', 'itching', 'allergy', 'redness', 'swelling')
        ),
        array(
            'condition' => 'Joint or Muscle Inflammation',
            'department' => 'Orthopedics',
            'keywords' => array('joint pain', 'knee pain', 'back pain', 'swelling in joint', 'stiffness')
        ),
        array(
            'condition' => 'Dental Infection / Tooth Issue',
            'department' => 'Dental',
            'keywords' => array('toothache', 'gum pain', 'bleeding gums', 'jaw pain')
        ),
        array(
            'condition' => 'Respiratory Infection / Asthma Trigger',
            'department' => 'Pulmonology',
            'keywords' => array('wheezing', 'breathing difficulty', 'persistent cough', 'tight chest')
        )
    );

    foreach ($triageRules as $rule) {
        $score = 0;
        foreach ($rule['keywords'] as $keyword) {
            if (strpos($symptomText, $keyword) !== false) {
                $score++;
            }
        }

        if ($score > 0) {
            $matchedConditions[] = array(
                'condition' => $rule['condition'],
                'department' => $rule['department'],
                'score' => $score
            );
        }
    }

    usort($matchedConditions, function($a, $b) {
        return $b['score'] - $a['score'];
    });

    $symptomResult = array(
        'input' => htmlspecialchars($symptomInput, ENT_QUOTES, 'UTF-8'),
        'matches' => array_slice($matchedConditions, 0, 3)
    );
}
 ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Docmed</title>
    <link href="assets/fonts/font-awsome/css/all.css" type="text/css" rel="stylesheet">
    <link href="assets/fonts/font-awsome/css/fontawesome.css" type="text/css" rel="stylesheet">
    <link href="assets/css/jquery-ui.min.css" type="text/css" rel="stylesheet">
    <link href="assets/css/swiper-bundle.min.css" type="text/css" rel="stylesheet">
    <link href="assets/css/style1.css" type="text/css" rel="stylesheet">
    <link href="assets/fonts/Sansita/stylesheet.css" type="text/css" rel="stylesheet">
    <link href="assets/fonts/poppins/stylesheet.css" type="text/css" rel="stylesheet">
    <link href="assets/fonts/playfair/stylesheet.css" type="text/css" rel="stylesheet">
    <link href="assets/fonts/philosopher/stylesheet.css" type="text/css" rel="stylesheet">
    <link href="assets/fonts/Rubik/stylesheet.css" type="text/css" rel="stylesheet">
    <link href="assets/fonts/Mirza/stylesheet.css" type="text/css" rel="stylesheet">
    <link href="assets/fonts/Roboto/stylesheet.css" type="text/css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="assets/css/scpop.css" type="text/css" rel="stylesheet">
    <link href="assets/css/medias.css" type="text/css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://unpkg.com/lenis@1.0.35/dist/lenis.min.js"></script>
    <style>
        .booking-chatbot-toggle {
            position: fixed;
            right: 22px;
            bottom: 24px;
            width: 58px;
            height: 58px;
            border: none;
            border-radius: 50%;
            background: #0f61ef;
            color: #fff;
            font-size: 22px;
            cursor: pointer;
            box-shadow: 0 12px 24px rgba(15, 97, 239, 0.35);
            z-index: 9999;
        }

        .booking-chatbot {
            position: fixed;
            right: 22px;
            bottom: 92px;
            width: 340px;
            max-width: calc(100vw - 24px);
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e6e9f3;
            box-shadow: 0 18px 38px rgba(0, 0, 0, 0.16);
            display: none;
            z-index: 9999;
            overflow: hidden;
        }

        .booking-chatbot.open {
            display: block;
        }

        .booking-chatbot-header {
            padding: 12px 14px;
            background: #0f61ef;
            color: #fff;
            font-weight: 600;
            font-size: 15px;
        }

        .booking-chatbot-messages {
            height: 300px;
            overflow-y: auto;
            padding: 12px;
            background: #f7f9ff;
        }

        .booking-chatbot-msg {
            margin-bottom: 10px;
            max-width: 90%;
            line-height: 1.4;
            font-size: 14px;
            padding: 9px 11px;
            border-radius: 10px;
            word-wrap: break-word;
        }

        .booking-chatbot-msg.bot {
            background: #e9efff;
            color: #25324a;
        }

        .booking-chatbot-msg.user {
            background: #0f61ef;
            color: #fff;
            margin-left: auto;
        }

        .booking-chatbot-quick {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 10px 12px;
            border-top: 1px solid #eceef5;
        }

        .booking-chatbot-quick button {
            border: 1px solid #ced8ff;
            background: #fff;
            color: #1d3f8f;
            border-radius: 999px;
            padding: 7px 10px;
            font-size: 12px;
            cursor: pointer;
        }

        .booking-chatbot-input {
            border-top: 1px solid #eceef5;
            padding: 10px 12px;
            display: flex;
            gap: 8px;
            background: #fff;
        }

        .booking-chatbot-input input {
            flex: 1;
            border: 1px solid #d5ddef;
            border-radius: 8px;
            padding: 9px 10px;
            font-size: 14px;
            outline: none;
        }

        .booking-chatbot-input button {
            border: none;
            background: #0f61ef;
            color: #fff;
            border-radius: 8px;
            padding: 8px 12px;
            cursor: pointer;
        }
    </style>

</head>

<body>

<!-- TOP TRADEMARK BADGE - NEW -->
<body>
    <div class="page-transition"></div>
    <div class="cursor"></div>
    <div class="cursor-follower"></div>

    <div class="loder-bg">
        <div class="loder"></div>
    </div>   
    <!-- header -->
    
    <header class="sticky">
        <div class="container">
            <div class="navbar d-flex align-center justify-bitween">
                <div class="d-flex align-center">
                    <div class="logo d-flex align-center">
                        <div class="icon">
                            <img src="assets/images/logo.png" alt="logo">
                        </div>
                        <div class="name">
                            <h1>DOCMED</h1>
                            <p>healthcare</p>
                        </div>
                   </div>
                    <nav>
                        <ul class="d-flex">
                            <li><a href="#" class="active">Home</a></li>
                            <li><a href="#about">About</a></li>
                            <li><a href="#services">Services</a></li>
                            <li><a href="#gallary">Gallery</a></li>
                            <li><a href="#contact">Contact</a></li>
                            <li><a class="submenu">Login ⮟</a>
                                <ul id="dropdown-menu">
                                    <li>
                                        <a href="hms/user-login.php">Patient</a>
                                    </li>
                                    <li>
                                        <a href="hms/doctor">Doctor</a>
                                    </li>
                                    <li>
                                        <a href="hms/admin">Admin</a>
                                    </li>
                                    <li>
                                        <a href="hms/receptionist-login.php">Receptionist</a>
                                    </li>
                                </ul>
                            </li>
                           
                             
                        </ul>
                    </nav>
                </div>
               <div class="justify-bitween d-flex align-center">
               <div class="toggle">
                    <i class="fa-solid fa-bars"></i>
                </div>
               <div class="darkbtn">
                    <input type="checkbox" onclick="darkmode()" class="checkbox">
                    <i class="fa-solid fa-sun sun"></i>
                    <i class="fa-solid fa-moon moon"></i>
                </div>
               </div> 
            </div>
        </div>

    </header>

    <!-- main -->

    <main>

        <!-- banner -->

        <section class="banner">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide banner-bg-1">
                        <div class="banner-cantent text-sm-center">
                            <h2>Your Most Trusted </h2>
                            <h3>Health Partner</h3>
                            <p>You can get the care you need 24/7 – be it online or in person. You will be treated by caring specialist doctors.</p>
                            <div class="btn">
                                <a href="hms/user-login.php">Book an Appointment</a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide banner-bg-2">
                        <div class="banner-cantent text-sm-center">
                            <h2>Health Care About</h2>
                            <h3>For Whole Family</h3>
                            <p>You can get the care you need 24/7 – be it online or in person. You will be treated by caring specialist doctors.</p>
                            <div class="btn">
                                <a href="hms/user-login.php">Book an Appointment</a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide banner-bg-3">
                        <div class="banner-cantent text-sm-center">
                            <h2>Take World's Best</h2>
                            <h3>Quality Treatment</h3>
                            <p>You can get the care you need 24/7 – be it online or in person. You will be treated by caring specialist doctors.</p>
                            <div class="btn">
                                <a href="hms/user-login.php">Book an Appointment</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </section>

        <!-- about -->

        <section class="about" id="about">
            <div class="container">
                <div class="row">
                    <div class="w-2 w-md-1">
                        <div class="row">
                            <div class="w-2">
                                <div class="image">
                                    <img src="assets/images/about-img1.jpg" alt="about-img1">
                                </div>
                            </div>
                            <div class="w-2">
                                <div class="image">
                                    <img src="assets/images/about-img2.jpg" alt="about-img2">
                                </div>
                            </div>
                            <div class="w-1">
                                <div class="image-3">
                                    <img src="assets/images/about-img3.jpg" alt="about-img3">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-2 w-md-1">
                        <div class="title">
                            <h4>ABOUT US</h4>
                            <h2>Welcome to Our <span>Docmed</span></h2>
                        </div>
                        <div class="about-cantent">
                            <p>Our hospital services started from since 2015. Our hospital provides treatment and healthcare services independently of the NHS. Treatment can be covered by medical insurance policies or by paying directly for the treatments you want. Our hospital is provided multipal department for humen tretment. Humen tretment is give by best multispecialist doctors and nurses in our hospital. Our hospital also provides more space and flexibility for visitors, with fewer restrictions.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="up-icon">
                <a href="#"><i class="fa-solid fa-angles-up"></i></a>
            </div>
        </section>

        <!-- services -->

        <section class="services" id="services">
            <div class="container">
                <div class="title text-center">
                    <h4>SERVICES</h4>
                    <h2>Our Medical <span>Services</span></h2>
                </div>
                <div class="service-contant">
                    <div class="row">
                        <div class="w-3 w-md-2 w-sm-1 w-xs-1">
                            <div class="service-card">
                                <div class="card">
                                    <div class="image d-flex align-center">
                                        <img src="assets/images/service-icon1.png" alt="service-icon1">
                                        <h2>Dental Care</h2>
                                    </div>
                                    <div class="card-body">
                                        <p>Our Hospital offers a Dental department for dental tretment.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="w-3 w-md-2 w-sm-1 w-xs-1">
                            <div class="service-card">
                                <div class="card">
                                    <div class="image d-flex align-center">
                                        <img src="assets/images/service-icon2.png" alt="service-icon2">
                                        <h2>Heart Disease</h2>
                                    </div>
                                    <div class="card-body">
                                        <p>You will be give the best Heart tretment in our Hospital.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="w-3 w-md-2 w-sm-1 w-xs-1">
                            <div class="service-card">
                                <div class="card">
                                    <div class="image d-flex align-center">
                                        <img src="assets/images/service-icon3.png" alt="service-icon3">
                                        <h2>Neurology Sargery</h2>
                                    </div>
                                    <div class="card-body">
                                        <p>We provide best Neurologist doctor for Neurology Patient.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="w-3 w-md-2 w-sm-1 w-xs-1">
                            <div class="service-card">
                                <div class="card">
                                    <div class="image d-flex align-center">
                                        <img src="assets/images/service-icon4.png" alt="service-icon4">
                                        <h2>Cardiac Sargery</h2>
                                    </div>
                                    <div class="card-body">
                                        <p>Our Hospital offers a Cardiology department for Cardiac tretment. </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="w-3 w-md-2 w-sm-1 w-xs-1">
                            <div class="service-card">
                                <div class="card">
                                    <div class="image d-flex align-center">
                                        <img src="assets/images/service-icon5.png" alt="service-icon5">
                                        <h2>Orthopaedic Sargery</h2>
                                    </div>
                                    <div class="card-body">
                                        <p>World's best doctor bones tretment provides In Our Hospital .</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="w-3 w-md-2 w-sm-1 w-xs-1">
                            <div class="service-card">
                                <div class="card">
                                    <div class="image d-flex align-center">
                                        <img src="assets/images/service-icon7.png" alt="service-icon6">
                                        <h2>Blood Sreening</h2>
                                    </div>
                                    <div class="card-body">
                                        <p>Blood test and Daily Chackup is also Done In Our Hospital.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- symptom checker -->
        <section class="contact" id="symptom-checker">
            <div class="container">
                <div class="title text-center">
                    <h4>AI TRIAGE</h4>
                    <h2>Symptom <span>Checker</span></h2>
                </div>
                <div class="contact-contant">
                    <div class="row">
                        <div class="w-2 w-sm-1">
                            <div class="image">
                                <img src="assets/images/contact-img1.png" alt="symptom-checker">
                            </div>
                        </div>
                        <div class="contact-form">
                            <div class="form-title">
                                <h2>Describe Your Symptoms</h2>
                                <p style="margin-top:8px;">Example: fever, cough, sore throat, body ache</p>
                            </div>
                            <form method="post" action="#symptom-checker">
                               <div class="input-box" style="position: relative;">
                            <textarea class="input" name="symptoms" id="symptomInput"
                                placeholder="Type symptoms... (e.g. 'fe' for fever)"
                                required autocomplete="off"><?php echo isset($symptomResult['input']) ? $symptomResult['input'] : ''; ?></textarea>
                 <div id="symptomDropdown" style="
                    display: none;
                    position: absolute;
                    top: 100%;
                    left: 0;
                     right: 0;
                      background: #fff;
                     border: 1px solid #ced8ff;
                     border-top: none;
                     border-radius: 0 0 8px 8px;
                     z-index:10000;
                     max-height: 200px;
                     overflow-y: auto;
                     box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                     "></div>
</div>
                                <div class="btn">
                                    <button type="submit" name="symptom_submit">CHECK SYMPTOMS</button>
                                </div>
                            </form>

                            <?php if($symptomResult !== null) { ?>
                                <div style="margin-top:20px; padding:16px; border:1px solid #d9e3ff; border-radius:10px; background:#f7faff;">
                                    <h3 style="margin-bottom:12px;">Possible Conditions</h3>
                                    <?php if(!empty($symptomResult['matches'])) { ?>
                                        <ul style="margin-left:18px;">
                                            <?php foreach($symptomResult['matches'] as $match) { ?>
                                                <li style="margin-bottom:10px;">
                                                    <strong><?php echo htmlspecialchars($match['condition'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                                                    Suggested Department: <?php echo htmlspecialchars($match['department'], ENT_QUOTES, 'UTF-8'); ?>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    <?php } else { ?>
                                        <p>No strong match found. Suggested Department: <strong>General Medicine</strong></p>
                                    <?php } ?>
                                    <p style="margin-top:10px; font-size:14px; color:#4a4a4a;">
                                        Note: This is an assistive checker, not a medical diagnosis. Please consult a doctor for proper evaluation.
                                    </p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- gallary -->

        <section class="gallary" id="gallary">
            <div class="container">
                <div class="title text-center">
                    <h4>Our Gellary</h4>
                    <h2>Our Medical <span>Camp</span></h2>
                </div>
                <div class="gallary-contant">
                    <div class="row">
                        <div class="w-2">
                            <div class="w-1">
                                <div class="myGallery">
                                    <div class="image-1">
                                        <a href="assets/images/gellary-img1.jpg"><img src="assets/images/gellary-img1.jpg" alt="gellary-img1"></a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="w-2">
                                    <div class="myGallery">
                                        <div class="image-2">
                                            <a href="assets/images/gellary-img2.jpg"><img src="assets/images/gellary-img2.jpg" alt="gellary-img2"></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-2">
                                    <div class="myGallery">
                                        <div class="image-3">
                                            <a href="assets/images/gellary-img3.jpg"><img src="assets/images/gellary-img3.jpg" alt="gellary-img3"></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="w-2">
                            <div class="row">
                                <div class="w-2">
                                    <div class="myGallery">
                                        <div class="image-4">
                                            <a href="assets/images/gellary-img4.jpg"><img src="assets/images/gellary-img4.jpg" alt="gellary-img4"></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-2">
                                    <div class="myGallery">
                                        <div class="image-5">
                                            <a href="assets/images/gellary-img5.jpg"><img src="assets/images/gellary-img5.jpg" alt="gellary-img5"></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-1">
                                    <div class="myGallery">
                                        <div class="image-6">
                                            <a href="assets/images/gellary-img6.jpg"><img src="assets/images/gellary-img6.jpg" alt="gellary-img6"></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- bgvideo -->

        <section class="bgvideo">
            <div class="box">
                <video autoplay loop muted plays-inline class="bagroundvideo" >
                    <source  src="assets/videos/bgvideo.mp4" type="video/mp4">
                </video>
                <div class="bgvideo-title text-center">
                    <h2>Your Health, Our Priority</h2>
                    <div class="btn">
                        <a href="hms/user-login.php">Book an Appointment</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- doctors -->

        <section class="doctors">
            <div class="container">
                <div class="title text-center">
                    <h4>Our Team</h4>
                    <h2>Our Expert <span>Doctors</span></h2>
                </div>
                <div class="doctors-content">
                    <div class="swiper doctorSwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="card">
                                    <div class="image">
                                        <img src="assets/images/doctors-img1.jpg" alt="doctors-img1">
                                    </div>
                                    <div class="body text-center">
                                        <h3>Sneh Parmar</h3>
                                        <p>Cardiologist</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card">
                                    <div class="image">
                                        <img src="assets/images/doctors-img2.jpg" alt="doctors-img2">
                                    </div>
                                    <div class="body text-center">
                                        <h3>Ishani Mehta</h3>
                                        <p>Neurologist</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card">
                                    <div class="image">
                                        <img src="assets/images/doctors-img3.jpg" alt="doctors-img3">
                                    </div>
                                    <div class="body text-center">
                                        <h3>Rajesh Shah</h3>
                                        <p>Dentist</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card">
                                    <div class="image">
                                        <img src="assets/images/doctors-img4.jpg" alt="doctors-img4">
                                    </div>
                                    <div class="body text-center">
                                        <h3>Anika Patel</h3>
                                        <p>Radiologist</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card">
                                    <div class="image">
                                        <img src="assets/images/doctors-img5.jpg" alt="doctors-img5">
                                    </div>
                                    <div class="body text-center">
                                        <h3>Amit Shrama</h3>
                                        <p>Orthopedic</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="card">
                                    <div class="image">
                                        <img src="assets/images/doctors-img6.jpg" alt="doctors-img6">
                                    </div>
                                    <div class="body text-center">
                                        <h3>Aarohi Agrawal</h3>
                                        <p>Surgeon</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </section>

        <!-- contact -->

        <section class="contact" id="contact">
            <div class="container">
                <div class="title text-center">
                    <h4>CONTACT US</h4>
                    <h2>Contact For Any <span>Query</span></h2>
                </div>
                <div class="contact-contant">
                    <div class="row">
                        <div class="w-2 w-sm-1">
                            <div class="image">
                                <img src="assets/images/contact-img1.png" alt="contact-img">
                            </div>
                        </div>
                        <div class="contact-form">
                            <div class="form-title">
                                <h2>Get In Touch</h2>
                            </div>
                            <form method="post">
                                <div class="input-box">
                                    <input type="text" class="input" name="fullname" placeholder="Your Name" required>
                                </div>
                                <div class="input-box">
                                    <input type="text" class="input" name="mobileno" placeholder="Your Mobile Number" required>
                                </div>
                                <div class="input-box">
                                    <input type="email" class="input" name="emailid" placeholder="Your Email" required>
                                </div>
                                <div class="input-box">
                                    <textarea class="input" name="description" placeholder="Message" required></textarea>
                                </div>
                                <div class="btn">
                                    <button type="submit" name="submit">SEND A QUERY</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- footer -->

    <footer>

        <div class="footer">
            <div class="container">
                <div class="row">
                    <div class="w-4 w-md-2 w-xs-1">
                        <div class="logo d-flex">
                            <div class="footer-logo">
                                <img src="assets/images/logo.png" alt="logo">
                            </div>
                            <div class="logo-name">
                                <h1>DOCMED</h1>
                                <p>healthcare</p>
                            </div>
                        </div>
                        <div class="logo-content">
                            <p>You can get the care you need 24/7 – be it online or in person. You will be treated by caring specialist doctors.</p>
                            <div class="icon">
                                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                                <a href="#"><i class="fa-brands fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="w-4 w-md-2 w-xs-1">
                        <div class="links">
                            <h2>Page Links</h2>
                            <div class="menu">
                                <ul>
                                    <li><i class="fa-solid fa-arrow-right"></i><a href="#">Home</a></li>
                                    <li><i class="fa-solid fa-arrow-right"></i><a href="#">About</a></li>
                                    <li><i class="fa-solid fa-arrow-right"></i><a href="#">Services</a></li>
                                    <li><i class="fa-solid fa-arrow-right"></i><a href="#">Gallery</a></li>
                                    <li><i class="fa-solid fa-arrow-right"></i><a href="#">Contact</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="w-4 w-md-2 w-xs-1">
                        <div class="department">
                            <h2>Departments</h2>
                            <div class="menu">
                                <ul>
                                    <li><i class="fa-solid fa-angles-right"></i>Eye Care</li>
                                    <li><i class="fa-solid fa-angles-right"></i>Skin Care</li>
                                    <li><i class="fa-solid fa-angles-right"></i>Pathology</li>
                                    <li><i class="fa-solid fa-angles-right"></i>Medicine</li>
                                    <li><i class="fa-solid fa-angles-right"></i>Dental</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="w-4 w-md-2 w-xs-1">
                        <div class="location">
                            <h2>Contact</h2>
                            <div class="menu">
                                <div class="icon d-flex align-center">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <p>B-121, Apple Palaza, opp. Hopewell Junction, Allen st Road, Gujarat-405001.</p>
                                </div>
                                <div class="icon d-flex align-center">
                                    <i class="fa-solid fa-clock"></i>
                                    <p>Sun-Sat 24/7 Opened</p>
                                </div>
                                <div class="icon d-flex align-center">
                                    <i class="fa-solid fa-envelope"></i>
                                    <a href="mailto: docmedhc@gmail.com">docmedhc@gmail.com</a>
                                </div>
                                <div class="icon d-flex align-center">
                                    <i class="fa-solid fa-phone"></i>
                                    <p>91+ 97888 43555</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="copyright">
                    © Copyright 2026 Restly All Rights Reserved <a href="#"></a>
                </div>
                <div class="trademark d-flex align-center justify-end">
    <span>Built by <strong>Dharmik Barot</strong> & <strong>Parth Bhingradiya</strong></span>
</div>
            </div>
        </div>

    </footer>


    <script src="assets/js/jquery-3.6.4.min.js" type="text/javascript"></script>
    <script src="assets/js/swiper-bundle.min.js" type="text/javascript"></script>
    <script src="assets/js/jquery-ui.min.js" type="text/javascript"></script>
    <script src="assets/js/scpop.js" type="text/javascript"></script>
    <script src="assets/js/scrollreveal.js" type="text/javascript"></script>
    <button class="booking-chatbot-toggle" id="bookingChatToggle" aria-label="Open booking assistant">
        <i class="fa-solid fa-comments"></i>
    </button>
    <div class="booking-chatbot" id="bookingChatbot">
        <div class="booking-chatbot-header">Appointment Booking Assistant</div>
        <div class="booking-chatbot-messages" id="bookingChatMessages"></div>
        <div class="booking-chatbot-quick" id="bookingQuickActions">
            <button type="button" data-msg="Book appointment">Book Appointment</button>
            <button type="button" data-msg="Cardiology">Cardiology</button>
            <button type="button" data-msg="Neurology">Neurology</button>
            <button type="button" data-msg="General Medicine">General Medicine</button>
        </div>
        <div class="booking-chatbot-input">
            <input type="text" id="bookingChatInput" placeholder="Type message..." />
            <button type="button" id="bookingChatSend">Send</button>
        </div>
    </div>
    
    <script>

        setTimeout(function(){
            $('.loder-bg').fadeToggle();
        },1800);

        function darkmode(){
            var element = document.body;
            element.classList.toggle('dark-mode');
        }

        $(document).ready(function(){
            $(".toggle").click(function(){
                $("ul").slideToggle(200)
            })
        })

        $(window).scroll(function(){
            var sticky = $('.sticky'),
            scroll = $(window).scrollTop();

        if (scroll >= 100) sticky.addClass('fixed');
        else sticky.removeClass('fixed');
        });

        $(document).ready(function(){
            $(".submenu").click(function(){
                $("#dropdown-menu").slideToggle(200);
            })
        })

        $(document).ready(function(){
            $('a').click(function() {
            $("ul li a.active").removeClass("active");
            $(this).addClass('active');
            });
        });

        $(document).ready(function(){
            $('a').click(function() {
            $("ul li a i.active").removeClass("active");
            $(this).addClass('active');
            });
        });

        $(document).ready(function(){
            $('a').click(function() {
            $("ul li ul li a.active").removeClass("active");
            $(this).addClass('active');
            });
        });

        var swiper = new Swiper(".mySwiper", {
        loop: true,
        //effect: "fade",
        speed: 500,
        autoplay: {
        delay: 4500,
        disableOnInteraction: false,
        },
        pagination: {
        el: ".swiper-pagination",
        clickable: true,
        }
        });

        var swiper = new Swiper(".doctorSwiper", {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        speed: 1500,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        breakpoints: {
            640: {
            slidesPerView: 1,
            },
            768: {
            slidesPerView: 2,
            },
            1024: {
            slidesPerView: 3,
            },
        }
        });

        window.addEventListener('load', function(){
            scpopLoad('.myGallery');
        });

        ScrollReveal().reveal('.about .image', { delay: 500, easing: 'ease-in-out', distance: '100px', scale: 1.2, interval: 200});
        ScrollReveal().reveal('.about .image-3', { delay: 900, easing: 'ease-in-out', distance: '100px', scale: 1.2, interval: 200});
        ScrollReveal().reveal('.about .title', { delay: 1000, origin: 'right', easing: 'ease-in-out', distance: '100px'});
        ScrollReveal().reveal('.about .about-cantent', { delay: 1000, origin: 'right', easing: 'ease-in-out', distance: '100px'});
        ScrollReveal().reveal('.services .service-contant .service-card', { delay: 700, easing: 'ease-in-out', distance: '100px', scale: 1.2, interval: 200});
        ScrollReveal().reveal('.gallary .gallary-contant .myGallery', { delay: 700, easing: 'ease-in-out', distance: '100px', scale: 0.2, interval: 400});
        ScrollReveal().reveal('.doctors .swiper', { delay: 700, origin: 'top', easing: 'ease-in-out', distance: '100px'});
        ScrollReveal().reveal('.contact .contact-contant .image', { delay: 700, origin: 'left', easing: 'ease-in-out', distance: '200px'});
        ScrollReveal().reveal('.contact .contact-contant .contact-form', { delay: 700, origin: 'right', easing: 'ease-in-out', distance: '100px'});



  window.addEventListener('DOMContentLoaded', () => {
    const cursor = document.querySelector('.cursor');
    const follower = document.querySelector('.cursor-follower');

    // 1. Movement Logic
    gsap.set([cursor, follower], {xPercent: -50, yPercent: -50});

    document.addEventListener('mousemove', (e) => {
        gsap.to(cursor, { duration: 0, x: e.clientX, y: e.clientY });
        gsap.to(follower, { duration: 0.3, x: e.clientX, y: e.clientY, ease: "power2.out" });
    });

    // 2. Right Click Animation (Diagnostic Scan)
    document.addEventListener('contextmenu', (e) => {
        e.preventDefault(); // Optional: keeps the medical vibe by hiding default menu
        
        let tl = gsap.timeline();
        tl.to(follower, { scale: 2.5, rotation: 180, duration: 0.2, ease: "back.out(2)" })
          .to(follower, { scale: 1, rotation: 0, duration: 0.4, ease: "power2.inOut" });
        
        createRipple(e.clientX, e.clientY);
    });

    // 3. Left Click Animation (Selection Mode)
    document.addEventListener('mousedown', () => {
        gsap.to(cursor, { scale: 0.5, duration: 0.1 });
        gsap.to(follower, { scale: 1.3, duration: 0.1, border: "1px solid rgba(255,43,43,0.5)", borderRadius: "50%" });
    });

    document.addEventListener('mouseup', () => {
        gsap.to(cursor, { scale: 1, duration: 0.2 });
        gsap.to(follower, { scale: 1, duration: 0.2, border: "none" });
    });

    // 4. Ripple Generator Function
    function createRipple(x, y) {
        const ripple = document.createElement('div');
        ripple.className = 'click-ripple';
        document.body.appendChild(ripple);
        
        gsap.set(ripple, { x: x, y: y });
        gsap.to(ripple, {
            scale: 5,
            opacity: 0,
            duration: 0.6,
            ease: "power2.out",
            onComplete: () => ripple.remove()
        });
    }

    // 5. Hover Effects for Links/Buttons
    const links = document.querySelectorAll('a, button, .card, .service-card');
    links.forEach(link => {
        link.addEventListener('mouseenter', () => {
            gsap.to(follower, { scale: 1.8, rotation: 45, duration: 0.3, backgroundColor: "rgba(255,43,43,0.1)" });
        });
        link.addEventListener('mouseleave', () => {
            gsap.to(follower, { scale: 1, rotation: 0, duration: 0.3, backgroundColor: "transparent" });
        });
    });
});
// FORM INTERACTION LOGIC
const inputs = document.querySelectorAll('.contact-form .input');

inputs.forEach(input => {
    // 1. Focus Effect (Scale parent slightly)
    input.addEventListener('focus', () => {
        gsap.to(input.parentElement, { scale: 1.02, duration: 0.3 });
    });

    input.addEventListener('blur', () => {
        gsap.to(input.parentElement, { scale: 1, duration: 0.3 });
        
        // Validation Check (Slight Red Shake if empty)
        if (input.value === "") {
            gsap.to(input, { x: 10, repeat: 3, yoyo: true, duration: 0.05, clearProps: "x" });
            input.style.borderColor = "rgba(255, 43, 43, 0.5)";
        } else {
            input.style.borderColor = "#0f61ef";
        }
    });

    // 2. Typing Ripple (Micro-feedback)
    input.addEventListener('input', () => {
        if(input.value.length > 0) {
            gsap.to(input, { borderLeft: "5px solid #ff2b2b", duration: 0.2 });
        } else {
            gsap.to(input, { borderLeft: "1px solid #0f61ef", duration: 0.2 });
        }
    });
});

// 3. Submit Button "Processing" state
const submitBtn = document.querySelector('.contact-form form .btn button');
submitBtn.addEventListener('click', function(e) {
    // Only animate if form is valid (basic check)
    gsap.to(this, { scale: 0.95, duration: 0.1, yoyo: true, repeat: 1 });
    
    // Create a pulse effect on the button
    const circle = document.createElement('span');
    this.appendChild(circle);
    // (CSS for this handled by the ::before tag above)
});
// LINK INTERACTION LOGIC
const navLinks = document.querySelectorAll('header .navbar nav ul li a, .footer a');

navLinks.forEach(link => {
    // 1. Subtle "Lift" on Hover
    link.addEventListener('mouseenter', () => {
        gsap.to(link, { y: -2, duration: 0.3, ease: "power2.out" });
    });

    link.addEventListener('mouseleave', () => {
        gsap.to(link, { y: 0, duration: 0.3, ease: "power2.in" });
    });

    // 2. "Digital Snap" on Click
    link.addEventListener('mousedown', () => {
        gsap.to(link, { scale: 0.9, duration: 0.1 });
    });

    link.addEventListener('mouseup', () => {
        gsap.to(link, { scale: 1, duration: 0.2 });
    });
});

// 3. Dropdown Menu Animation (Login ⮟)
const loginMenu = document.querySelector('.submenu');
const dropdown = document.querySelector('#dropdown-menu');

if(loginMenu) {
    loginMenu.addEventListener('mouseenter', () => {
        gsap.fromTo(dropdown, 
            { opacity: 0, y: 20, display: 'none' }, 
            { opacity: 1, y: 0, display: 'block', duration: 0.4, ease: "back.out(1.7)" }
        );
    });
}

// IMAGE DIAGNOSTIC ANIMATIONS
const galleryItems = document.querySelectorAll('.myGallery, .service-card .card');

galleryItems.forEach(item => {
    item.addEventListener('mouseenter', () => {
        // Subtle tilt toward the mouse
        gsap.to(item, {
            scale: 1.02,
            duration: 0.4,
            ease: "power2.out",
            boxShadow: "0 20px 40px rgba(255, 43, 43, 0.15)"
        });
        
        // Let the cursor-follower know we are in "Detail Mode"
        if(typeof follower !== 'undefined') {
            gsap.to(follower, { 
                width: 60, 
                height: 60, 
                duration: 0.3,
                border: "1px solid #ff2b2b",
                backgroundColor: "rgba(255, 43, 43, 0.05)"
            });
        }
    });

    item.addEventListener('mouseleave', () => {
        gsap.to(item, {
            scale: 1,
            duration: 0.4,
            ease: "power2.inOut",
            boxShadow: "0 2px 10px rgba(0, 0, 0, 0.1)"
        });

        if(typeof follower !== 'undefined') {
            gsap.to(follower, { 
                width: 40, 
                height: 40, 
                duration: 0.3,
                border: "none",
                backgroundColor: "transparent"
            });
        }
    });
});

const bookingChatToggle = document.getElementById('bookingChatToggle');
const bookingChatbot = document.getElementById('bookingChatbot');
const bookingChatMessages = document.getElementById('bookingChatMessages');
const bookingChatInput = document.getElementById('bookingChatInput');
const bookingChatSend = document.getElementById('bookingChatSend');
const bookingQuickActions = document.getElementById('bookingQuickActions');
const bookingUrl = 'hms/user-login.php';

let chatStarted = false;

function addBookingMessage(text, sender) {
    const msg = document.createElement('div');
    msg.className = 'booking-chatbot-msg ' + sender;
    msg.textContent = text;
    bookingChatMessages.appendChild(msg);
    bookingChatMessages.scrollTop = bookingChatMessages.scrollHeight;
}

function addBookingCta(departmentLabel) {
    const msg = document.createElement('div');
    msg.className = 'booking-chatbot-msg bot';

    const text = document.createElement('div');
    text.textContent = 'Suggested Department: ' + departmentLabel;

    const cta = document.createElement('a');
    cta.href = new URL(bookingUrl, window.location.href).href;
    cta.textContent = 'Book Now';
    cta.style.display = 'inline-block';
    cta.style.marginTop = '8px';
    cta.style.padding = '7px 11px';
    cta.style.borderRadius = '8px';
    cta.style.background = '#0f61ef';
    cta.style.color = '#fff';
    cta.style.textDecoration = 'none';
    cta.style.fontSize = '13px';

    msg.appendChild(text);
    msg.appendChild(cta);
    bookingChatMessages.appendChild(msg);
    bookingChatMessages.scrollTop = bookingChatMessages.scrollHeight;
}

function botReply(userTextRaw) {
    const userText = userTextRaw.toLowerCase().trim();
    if (!userText) {
        return;
    }

    if (userText.includes('book') || userText.includes('appointment')) {
        addBookingMessage('Sure. Please tell me the department you need (e.g., Cardiology, Neurology, Dental, Orthopedics, General Medicine).', 'bot');
        return;
    }

    if (userText.includes('cardio') || userText.includes('heart')) {
        addBookingMessage('Great choice. Cardiology is recommended.', 'bot');
        addBookingCta('Cardiology');
        return;
    }

    if (userText.includes('neuro') || userText.includes('headache') || userText.includes('dizziness')) {
        addBookingMessage('Based on your message, Neurology is suitable.', 'bot');
        addBookingCta('Neurology');
        return;
    }

    if (userText.includes('dental') || userText.includes('tooth')) {
        addBookingMessage('You should book with the Dental department.', 'bot');
        addBookingCta('Dental');
        return;
    }

    if (userText.includes('ortho') || userText.includes('joint') || userText.includes('knee') || userText.includes('back pain')) {
        addBookingMessage('Orthopedics would be the right department.', 'bot');
        addBookingCta('Orthopedics');
        return;
    }

    if (userText.includes('general') || userText.includes('fever') || userText.includes('cold') || userText.includes('cough')) {
        addBookingMessage('For these symptoms, General Medicine is a good first step.', 'bot');
        addBookingCta('General Medicine');
        return;
    }

    if (userText.includes('time') || userText.includes('available') || userText.includes('slot')) {
        addBookingMessage('After login, available doctor slots are shown during appointment booking.', 'bot');
        return;
    }

    addBookingMessage('I can help with appointment booking. Tell me your symptoms or department, and I will suggest where to book.', 'bot');
}

function submitBookingChatMessage(message) {
    const trimmed = (message || '').trim();
    if (!trimmed) {
        return;
    }
    addBookingMessage(trimmed, 'user');
    botReply(trimmed);
}

if (bookingChatToggle && bookingChatbot) {
    bookingChatToggle.addEventListener('click', () => {
        bookingChatbot.classList.toggle('open');
        if (!chatStarted) {
            addBookingMessage('Hi! I am your booking assistant. Type "Book appointment" to get started.', 'bot');
            chatStarted = true;
        }
    });
}

if (bookingChatSend) {
    bookingChatSend.addEventListener('click', () => {
        submitBookingChatMessage(bookingChatInput.value);
        bookingChatInput.value = '';
    });
}

if (bookingChatInput) {
    bookingChatInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            submitBookingChatMessage(bookingChatInput.value);
            bookingChatInput.value = '';
        }
    });
}

if (bookingQuickActions) {
    bookingQuickActions.addEventListener('click', function(e) {
        const target = e.target;
        if (target && target.dataset && target.dataset.msg) {
            submitBookingChatMessage(target.dataset.msg);
        }
    });
}
//1. SMOOTH SCROLL (SUPER PREMIUM FEEL)



const lenis = new Lenis({
  duration: 1.2,
  smooth: true
});

function raf(time) {
  lenis.raf(time);
  requestAnimationFrame(raf);
}

requestAnimationFrame(raf);

//2.Mouse Effects
document.addEventListener("mousemove", (e) => {
    let x = (window.innerWidth - e.pageX * 2) / 100;
    let y = (window.innerHeight - e.pageY * 2) / 100;

    document.querySelectorAll(".parallax").forEach(el => {
        el.style.transform = `translate(${x}px, ${y}px)`;
    });
});
//Chatbot
function typeEffect(element, text, speed = 40) {
    let i = 0;
    function typing() {
        if (i < text.length) {
            element.innerHTML += text.charAt(i);
            i++;
            setTimeout(typing, speed);
        }
    }
    element.innerHTML = "";
    typing();
}

// Example usage
const chatText = document.querySelector(".chat-text");
if(chatText){
    typeEffect(chatText, "Hello! How can I help you today?");
}

    </script>


<script>
    //page transition
const transition = document.querySelector(".page-transition");

// Animate on page load
window.addEventListener("load", () => {
    transition.classList.add("exit");

    setTimeout(() => {
        transition.style.display = "none";
    }, 600);
});

// Handle link clicks
document.querySelectorAll("a").forEach(link => {
    link.addEventListener("click", function(e) {
        const href = this.getAttribute("href");

        // ignore empty or anchor links
        if (!href || href.startsWith("#")) return;

        e.preventDefault();

        transition.style.display = "block";
        transition.classList.remove("exit");
        transition.classList.add("active");

        setTimeout(() => {
            window.location.href = href;
        }, 600);
    });
});
//Recommed or autocomplete text
textarea.addEventListener('input', function() {
    const val = this.value;
    const parts = val.split(',');
    const currentQuery = parts[parts.length - 1].trim().toLowerCase();

    // Clear previous results
    dropdown.innerHTML = '';

    if (currentQuery.length < 1) {
        dropdown.style.display = 'none';
        return;
    }

    // Use .filter to get ALL matches, not just the first one
    const matches = symptomList.filter(s => s.toLowerCase().includes(currentQuery));

    if (matches.length > 0) {
        matches.forEach(match => {
            const div = document.createElement('div');
            div.className = 'symptom-item';
            div.innerHTML = match; // Use innerHTML to ensure it renders text
            
            div.addEventListener('mousedown', function(e) {
                e.preventDefault();
                parts[parts.length - 1] = ' ' + match;
                textarea.value = parts.join(', ').trim() + ', ';
                dropdown.style.display = 'none';
                textarea.focus();
            });
            dropdown.appendChild(div);
        });
        dropdown.style.display = 'block'; // Show the box now that it has items
    } else {
        dropdown.style.display = 'none';
    }
});
</script>


</body>
</html>