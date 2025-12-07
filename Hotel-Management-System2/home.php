<?php

include 'config.php';
// session_start(); // Already started in config.php

// --- LANGUAGE TRANSLATION SETUP (START) ---
// Note: This array is duplicated in other files for full localization.
$translations = [
    'fr' => [
        'hotel_name' => 'Hotel Atlantic',
        'welcome_message' => 'Bienvenue à Hotel Atlantic',
        'home' => 'Accueil',
        'rooms' => 'Chambres',
        'facilities' => 'Équipements',
        'contact_us' => 'Contactez-nous',
        'reservation' => 'RÉSERVATION',
        'guest_info' => 'Informations du client',
        'full_name' => 'Nom complet',
        'email' => 'Email',
        'phone_no' => 'Numéro de téléphone',
        'reservation_info' => 'Informations de réservation',
        'room_type' => 'Type de Chambre',
        'bedding_type' => 'Type de Literie',
        'no_of_room' => 'Nb de Chambre',
        'meal' => 'Repas',
        'check_in' => 'Arrivée',
        'check_out' => 'Départ',
        'submit' => 'Soumettre',
        'fill_details_error' => 'Veuillez remplir les détails correctement',
        'reservation_success' => 'Réservation réussie',
        'something_wrong_error' => 'Quelque chose s\'est mal passé',
        'our_rooms' => '≼ Nos Chambres ≽',
        'book' => 'Réserver',
        'room_single' => 'Chambre Single',
        'room_double' => 'Chambre Double',
        'room_suite' => 'Suite',
        'room_guesthouse' => 'Maison d\'hôtes',// DB key for Guest House (removed from display)
        'room_single_db' => 'Chambre Single',  // DB key for Single Room
        'swimming_pool' => 'Piscine',
        'spa' => 'Spa',
        'restaurant' => 'Restaurants 24/7',
        'gym' => 'Salle de sport 24/7',
        'heli_service' => 'Service Héliport',
        'created_by' => 'Créé par @tushar',
    ],
    'en' => [
        'hotel_name' => 'Hotel Atlantic',
        'welcome_message' => 'Welcome to Hotel Atlantic',
        'home' => 'Home',
        'rooms' => 'Rooms',
        'facilities' => 'Facilities',
        'contact_us' => 'Contact us',
        'reservation' => 'RESERVATION',
        'guest_info' => 'Guest information',
        'full_name' => 'Enter Full name',
        'email' => 'Enter Email',
        'phone_no' => 'Enter Phoneno',
        'reservation_info' => 'Reservation information',
        'room_type' => 'Type Of Room',
        'bedding_type' => 'Bedding Type',
        'no_of_room' => 'No of Room',
        'meal' => 'Meal',
        'check_in' => 'Check-In',
        'check_out' => 'Check-Out',
        'submit' => 'Submit',
        'fill_details_error' => 'Fill the proper details',
        'reservation_success' => 'Reservation successful',
        'something_wrong_error' => 'Something went wrong',
        'our_rooms' => '≼ Our room ≽',
        'book' => 'Book',
        'room_single' => 'Single Room',
        'room_double' => 'Double Room',
        'room_suite' => 'Suite',
        'room_guesthouse' => 'Guest House',
        'room_single_db' => 'Single Room',
        'swimming_pool' => 'Swimming pool',
        'spa' => 'Spa',
        'restaurant' => '24*7 Restaurants',
        'gym' => '24*7 Gym',
        'heli_service' => 'Heli service',
        'created_by' => 'Created by @tushar',
    ],
    'ar' => [
        'hotel_name' => 'فندق أتلانتيك',
        'welcome_message' => 'أهلاً بكم في فندق أتلانتيك',
        'home' => 'الرئيسية',
        'rooms' => 'الغرف',
        'facilities' => 'المرافق',
        'contact_us' => 'اتصل بنا',
        'reservation' => 'الحجز',
        'guest_info' => 'معلومات الضيف',
        'full_name' => 'أدخل الاسم الكامل',
        'email' => 'أدخل البريد الإلكتروني',
        'phone_no' => 'أدخل رقم الهاتف',
        'reservation_info' => 'معلومات الحجز',
        'room_type' => 'نوع الغرفة',
        'bedding_type' => 'نوع السرير',
        'no_of_room' => 'عدد الغرف',
        'meal' => 'الوجبة',
        'check_in' => 'تسجيل الوصول',
        'check_out' => 'تسجيل المغادرة',
        'submit' => 'إرسال',
        'fill_details_error' => 'املأ التفاصيل الصحيحة',
        'reservation_success' => 'تم الحجز بنجاح',
        'something_wrong_error' => 'حدث خطأ ما',
        'our_rooms' => '≼ غرفنا ≽',
        'book' => 'احجز',
        'room_single' => 'غرفة فردية',
        'room_double' => 'غرفة مزدوجة',
        'room_suite' => 'جناح',
        'room_guesthouse' => 'بيت الضيافة',
        'room_single_db' => 'غرفة فردية',
        'swimming_pool' => 'مسبح',
        'spa' => 'سبا',
        'restaurant' => 'مطاعم 24/7',
        'gym' => 'صالة رياضية 24/7',
        'heli_service' => 'خدمة طائرات الهليكوبتر',
        'created_by' => 'تم الإنشاء بواسطة @tushar',
    ]
];

$lang = $_SESSION['lang'] ?? 'fr';
function T($key) {
    global $translations, $lang;
    return $translations[$lang][$key] ?? $translations['fr'][$key]; // Fallback to French
}

// Language switching logic
if (isset($_GET['lang'])) {
    $newLang = $_GET['lang'];
    if (array_key_exists($newLang, $translations)) {
        $_SESSION['lang'] = $newLang;
        // Redirect to clean up the URL parameter
        header("Location: home.php");
        exit();
    }
}
// --- LANGUAGE TRANSLATION SETUP (END) ---

// The user session check is removed to allow public access.
?>


<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/home.css">
    <title><?php echo T('hotel_name'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="./admin/css/roombook.css">
    <style>
      #guestdetailpanel{
        display: none;
      }
      #guestdetailpanel .middle{
        height: 450px;
      }
      /* Custom CSS for Video Cover and Animated Text */
      .carousel_section {
        position: relative;
        height: 100vh;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
      }
      .cover-video {
        position: absolute;
        top: 50%;
        left: 50%;
        min-width: 100%;
        min-height: 100%;
        width: auto;
        height: auto;
        z-index: 0;
        transform: translate(-50%, -50%);
        background-size: cover;
        opacity: 0.6; /* SET VIDEO OPACITY TO MEDIUM */
      }
      .welcomeline {
        position: relative;
        z-index: 1;
        /* The color is forced to white via inline style on h1, but confirmed here */
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        font-size: 3rem;
        font-weight: bold;
      }
      .welcometag {
        /* Simple Text Animation: Fade in over 2s */
        animation: welcomeFade 2s ease-out forwards;
        opacity: 0;
      }

      @keyframes welcomeFade {
        from {
          opacity: 0;
        }
        to {
          opacity: 1;
        }
      }
      
      /* Navigation Header Styles */
      nav {
        z-index: 1050; 
        position: fixed; /* Set to fixed */
        top: 0; /* Stick to the top */
        width: 100%;
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        padding: 10px 0; 
        /* UPDATED: White semi-transparent background (50% opacity) */
        background: rgba(255, 255, 255, 0.5); 
      }
      
      /* Updated: Logo size and setting colors to Navy for contrast against light header */
      nav .logo p {
          font-size: 1.5rem !important; /* Bigger logo text */
          font-weight: bold;
          color: rgb(0, 32, 96) !important; /* Navy color for contrast */
      }
      nav ul li a {
          color: rgb(0, 32, 96) !important; /* Navy color for contrast */
          text-decoration: none; /* Remove default underline */
          padding-bottom: 2px;
          border-bottom: 2px solid transparent; /* Prepare for hover/active line */
      }
      /* Hover effect for the link to show a white line underneath */
      nav ul li a:hover, nav ul li a.active {
          border-bottom: 2px solid white; /* Show white line on hover/active */
      }

      nav ul {
        list-style: none;
        display: flex;
        margin: 0;
        padding: 0;
        margin-left: auto; /* Pushes the ul block to the right, next to the logo */
        margin-right: 120px; /* Added margin to prevent overlap with lang-switcher */
      }
      nav ul li {
        margin: 0 15px;
      }
      /* Language Switcher Styling */
      .lang-switcher {
          position: absolute;
          top: 10px;
          right: 10px;
          z-index: 1051; 
      }
      .lang-switcher a {
          color: rgb(0, 32, 96); /* Navy color for contrast against light header */
          text-decoration: none;
          padding: 5px 10px;
          margin-left: 5px;
          border-radius: 5px;
          background-color: rgba(255, 255, 255, 0.4); /* Light background for switcher links */
      }
      .lang-switcher a.active {
          background-color: #007bff;
          color: white;
          font-weight: bold;
      }
      .lang-switcher a:hover {
          background-color: rgba(0, 32, 96, 0.1); /* Subtle hover effect */
      }
      /* Align Arabic text to right */
      <?php if ($lang == 'ar'): ?>
          body { direction: rtl; }
          nav ul { padding-right: 0; margin-left: auto; margin-right: 120px; }
          .lang-switcher { left: 10px; right: auto; }
      <?php endif; ?>
    </style>
</head>

<body>
  <nav>
    <div class="logo">
      <img class="bluebirdlogo" src="./image/bluebirdlogo.png" alt="logo">
      <p><?php echo T('hotel_name'); ?></p>
    </div>
    <ul>
      <li><a href="#firstsection"><?php echo T('home'); ?></a></li>
      <li><a href="#secondsection"><?php echo T('rooms'); ?></a></li>
      <li><a href="#thirdsection"><?php echo T('facilities'); ?></a></li>
      <li><a href="#contactus"><?php echo T('contact_us'); ?></a></li>
    </ul>
    <div class="lang-switcher">
        <a href="?lang=en" class="<?php echo ($lang == 'en' ? 'active' : ''); ?>">EN</a>
        <a href="?lang=fr" class="<?php echo ($lang == 'fr' ? 'active' : ''); ?>">FR</a>
        <a href="?lang=ar" class="<?php echo ($lang == 'ar' ? 'active' : ''); ?>">AR</a>
    </div>
  </nav>

  <section id="firstsection" class="carousel_section">
    <video autoplay loop muted class="cover-video">
        <source src="./image/cover.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    
    <div class="welcomeline">
      <h1 class="welcometag" style="color: white !important;"><?php echo T('welcome_message'); ?></h1>
    </div>

    <div id="guestdetailpanel">
      <form action="" method="POST" class="guestdetailpanelform">
          <div class="head">
              <h3><?php echo T('reservation'); ?></h3>
              <i class="fa-solid fa-circle-xmark" onclick="closebox()"></i>
          </div>
          <div class="middle">
              <div class="guestinfo">
                  <h4><?php echo T('guest_info'); ?></h4>
                  <input type="text" name="Name" placeholder="<?php echo T('full_name'); ?>">
                  <input type="email" name="Email" placeholder="<?php echo T('email'); ?>">

                  <?php
                  $countries = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");
                  ?>

                  <select name="Country" class="selectinput">
                      <option value selected >Sélectionnez votre pays</option>
                      <?php
                          foreach($countries as $key => $value):
                          echo '<option value="'.$value.'">'.$value.'</option>';
                          //close your tags!!
                          endforeach;
                      ?>
                  </select>
                  <input type="text" name="Phone" placeholder="<?php echo T('phone_no'); ?>">
              </div>

              <div class="line"></div>

              <div class="reservationinfo">
                  <h4><?php echo T('reservation_info'); ?></h4>
                  <select name="RoomType" class="selectinput">
                      <option value selected ><?php echo T('room_type'); ?></option>
                      <option value="<?php echo T('room_double'); ?>"><?php echo T('room_double'); ?></option>
                      <option value="<?php echo T('room_suite'); ?>"><?php echo T('room_suite'); ?></option>
                      <option value="<?php echo T('room_single'); ?>"><?php echo T('room_single'); ?></option>
                      </select>
                  <select name="Bed" class="selectinput">
                      <option value selected ><?php echo T('bedding_type'); ?></option>
                      <option value="Single">Simple</option>
                      <option value="Double">Double</option>
                      <option value="Triple">Triple</option>
                      <option value="Quad">Quad</option>
                      <option value="None">Aucun</option>
                  </select>
                  <select name="NoofRoom" class="selectinput">
                      <option value selected ><?php echo T('no_of_room'); ?></option>
                      <option value="1">1</option>
                  </select>
                  <select name="Meal" class="selectinput">
                      <option value selected ><?php echo T('meal'); ?></option>
                      <option value="Room only">Chambre seulement</option>
                      <option value="Breakfast">Petit-déjeuner</option>
                      <option value="Half Board">Demi-pension</option>
                      <option value="Full Board">Pension complète</option>
                  </select>
                  <div class="datesection">
                      <span>
                          <label for="cin"> <?php echo T('check_in'); ?></label>
                          <input name="cin" type ="date">
                      </span>
                      <span>
                          <label for="cin"> <?php echo T('check_out'); ?></label>
                          <input name="cout" type ="date">
                      </span>
                  </div>
              </div>
          </div>
          <div class="footer">
              <button class="btn btn-success" name="guestdetailsubmit"><?php echo T('submit'); ?></button>
          </div>
      </form>

      <?php       
          if (isset($_POST['guestdetailsubmit'])) {
              $Name = $_POST['Name'];
              $Email = $_POST['Email'];
              $Country = $_POST['Country'];
              $Phone = $_POST['Phone'];
              
              // Map old room values to new DB values (French names)
              $RoomType_map = [
                  'Superior Room' => T('room_double'),
                  'Deluxe Room' => T('room_suite'),
                  'Guest House' => T('room_guesthouse'),
                  'Single Room' => T('room_single_db'),
                  T('room_double') => T('room_double'), // New mapping
                  T('room_suite') => T('room_suite'),   // New mapping
                  T('room_single') => T('room_single_db'), // New mapping
                  // Fallback for any other value, though the select limits this
              ];

              $RoomType = $RoomType_map[$_POST['RoomType']] ?? $_POST['RoomType'];

              $Bed = $_POST['Bed'];
              $NoofRoom = $_POST['NoofRoom'];
              $Meal = $_POST['Meal'];
              $cin = $_POST['cin'];
              $cout = $_POST['cout'];

              if($Name == "" || $Email == "" || $Country == ""){
                  echo "<script>swal({
                      title: '".T('fill_details_error')."',
                      icon: 'error',
                  });
                  </script>";
              }
              else{
                  $sta = "NotConfirm";
                  $sql = "INSERT INTO roombook(Name,Email,Country,Phone,RoomType,Bed,NoofRoom,Meal,cin,cout,stat,nodays) VALUES ('$Name','$Email','$Country','$Phone','$RoomType','$Bed','$NoofRoom','$Meal','$cin','$cout','$sta',datediff('$cout','$cin'))";
                  $result = mysqli_query($conn, $sql);

                  
                      if ($result) {
                          echo "<script>swal({
                              title: '".T('reservation_success')."',
                              icon: 'success',
                          });
                      </script>";
                      } else {
                          echo "<script>swal({
                                  title: '".T('something_wrong_error')."',
                                  icon: 'error',
                              });
                      </script>";
                      }
              }
          }
          ?>
        </div>

  </section>
    
  <section id="secondsection"> 
    <img src="./image/homeanimatebg.svg">
    <div class="ourroom">
      <h1 class="head"><?php echo T('our_rooms'); ?></h1>
      <div class="roomselect">

        <div class="roombox">
          <div class="hotelphoto h1"></div>
          <div class="roomdata">
            <h2><?php echo T('room_double'); ?></h2>
            <div class="services">
              <i class="fa-solid fa-tv" title="TV"></i>
              <i class="fa-solid fa-wifi" title="WIFI"></i>
              <i class="fa-solid fa-snowflake" title="Air conditioner"></i>
              <i class="fa-solid fa-burger" title="Meals"></i>
              <i class="fa-solid fa-spa" title="Spa"></i>
              <i class="fa-solid fa-dumbbell" title="Gym"></i>
              <i class="fa-solid fa-person-swimming" title="Pool"></i>
            </div>
            <a href="room_detail.php?room_type=<?php echo urlencode(T('room_double')); ?>"><button class="btn btn-primary bookbtn"><?php echo T('book'); ?></button></a>
          </div>
        </div>

        <div class="roombox">
          <div class="hotelphoto h2"></div>
          <div class="roomdata">
            <h2><?php echo T('room_suite'); ?></h2>
            <div class="services">
              <i class="fa-solid fa-tv" title="TV"></i>
              <i class="fa-solid fa-wifi" title="WIFI"></i>
              <i class="fa-solid fa-snowflake" title="Air conditioner"></i>
              <i class="fa-solid fa-burger" title="Meals"></i>
              <i class="fa-solid fa-spa" title="Spa"></i>
              <i class="fa-solid fa-dumbbell" title="Gym"></i>
            </div>
            <a href="room_detail.php?room_type=<?php echo urlencode(T('room_suite')); ?>"><button class="btn btn-primary bookbtn"><?php echo T('book'); ?></button></a>
          </div>
        </div>

        <div class="roombox">
          <div class="hotelphoto h4"></div>
          <div class="roomdata">
            <h2><?php echo T('room_single'); ?></h2>
            <div class="services">
              <i class="fa-solid fa-tv" title="TV"></i>
              <i class="fa-solid fa-wifi" title="WIFI"></i>
              <i class="fa-solid fa-snowflake" title="Air conditioner"></i>
              <i class="fa-solid fa-burger" title="Meals"></i>
            </div>
            <a href="room_detail.php?room_type=<?php echo urlencode(T('room_single')); ?>"><button class="btn btn-primary bookbtn"><?php echo T('book'); ?></button></a>
          </div>
        </div>
        
        </div>
    </div>
  </section>

  <section id="thirdsection">
    <h1 class="head">≼ <?php echo T('facilities'); ?> ≽</h1>
    <div class="facility">
      <div class="box">
        <h2><?php echo T('swimming_pool'); ?></h2>
      </div>
      <div class="box">
        <h2><?php echo T('spa'); ?></h2>
      </div>
      <div class="box">
        <h2><?php echo T('restaurant'); ?></h2>
      </div>
      <div class="box">
        <h2><?php echo T('gym'); ?></h2>
      </div>
      <div class="box">
        <h2><?php T('heli_service'); ?></h2>
      </div>
    </div>
  </section>

  <section id="contactus">
    <div class="social">
      <i class="fa-brands fa-instagram"></i>
      <i class="fa-brands fa-facebook"></i>
      <i class="fa-solid fa-envelope"></i>
    </div>
    <div class="createdby">
      <h5><?php echo T('created_by'); ?></h5>
    </div>
  </section>
</body>

<script>

    var bookbox = document.getElementById("guestdetailpanel");

    openbookbox = () =>{
      bookbox.style.display = "flex";
    }
    closebox = () =>{
      bookbox.style.display = "none";
    }
</script>
</html>