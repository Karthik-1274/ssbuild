<!-- <?php
$block = $_GET['block'] ?? 'dharma';
$type = $block . "1st";
?>

<!DOCTYPE html>
<html>
<head>
  <title><?php echo ucfirst($block); ?> - 1st Floor</title>

  <style>
    body {
      margin: 0;
      background: #000;
      font-family: Arial;
    }

    .image-container {
      position: relative;
      width: 100%;
      height: 100vh;
    }

    .image-container img {
      width: 100%;
      height: 100%;
      object-fit: fill;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
    }

    .overlay polygon {
      fill: rgba(255,255,255,0);
      cursor: pointer;
      transition: 0.2s;
    }

    .overlay polygon:hover {
      fill: rgba(199,167,133,0.5);
      stroke: #fff;
      stroke-width: 2;
    }
  </style>
</head>

<body>

<div class="image-container">


  <img src="Krishna-1st-floor.png" alt="1st Floor Plan">

 
  <svg class="overlay" viewBox="0 0 1600 900" preserveAspectRatio="none">

   
    <polygon 
      points="520,11,367,13,365,37,264,39,252,13,126,13,92,340,116,368,180,369,428,367,431,337,506,333,522,333,531,52"
      data-name="104">
    </polygon>

  
    <polygon 
      points="502,498,76,498,38,878,66,891,499,887,514,522"
      data-name="103">
    </polygon>

   
    <polygon 
      points="999,495,599,497,588,875,595,888,1002,885,1011,871"
      data-name="102">
    </polygon>


    <polygon 
      points="1487,490,1094,495,1083,521,1100,882,1534,882,1562,868,1529,584,1498,584,1494,566,1477,576,1473,515"
      data-name="101">
    </polygon>

    
    <polygon 
      points="728,97,606,97,599,429,601,458,996,454,982,94,975,119,873,118,871,94,835,95,837,119,729,121"
      data-name="105">
    </polygon>

  </svg>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll("polygon").forEach(poly => {
    poly.addEventListener("click", function () {
      const flat = this.getAttribute("data-name");

      window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${flat}`;
    });
  });
});
</script>

</body>
</html> -->

<?php
$block = $_GET['block'] ?? 'dharma';
$type = $block . "1st";
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo ucfirst($block); ?> - 1st Floor</title>

<style>
body {
  margin: 0;
  background-color: #f0e1d1;
  font-family: Arial;
}

.image-container {
  position: relative;
  width: 100%;
  height: 100vh;
}

.image-container img {
  width: 100%;
  height: 100%;
  object-fit: fill;
}

/* SVG */
.overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
}

.overlay polygon {
  fill: rgba(255,255,255,0);
  cursor: pointer;
  transition: 0.2s;
}

.overlay polygon:hover {
  fill: rgba(199,167,133,.35);
  stroke: #fff;
  stroke-width: 3;
}

/* 🔥 Tooltip */
/* .info-box {
  position: absolute;
  display: none;
  z-index: 1000;
  pointer-events: none;

  background: rgba(61,35,20,.95);
  color: #fff;
  padding: 10px;
  border-radius: 10px;
  border: 2px solid #c7a785;

  font-size: 13px;
} */

/* 🔥 Bottom Card */
.project-card {
  position: absolute;
  bottom: 20px;
  right: 20px;
  background: #1a0f08;
  color: #fff;
  border-radius: 10px;
  padding: 15px;
  border: 2px solid #c7a785;
  width: 280px;
}

.project-title {
  font-size: 18px;
  color: #c7a785;
  margin-bottom: 10px;
}

.project-stats {
  display: flex;
  gap: 10px;
}

.stat-item {
  font-size: 13px;
}

.stat-number {
  font-weight: bold;
}
</style>
</head>

<body>

<div class="image-container">

  <!-- IMAGE -->
  <img src="Dharma-First-Floor-Resize.png">

  <!-- SVG -->
  <!-- <svg class="overlay" viewBox="0 0 1600 900">

    <polygon points="520,11,367,13,365,37,264,39,252,13,126,13,92,340,116,368,180,369,428,367,431,337,506,333,522,333,531,52"
      data-name="104"
      data-apartments="3.5BHK | 2360 Sft"
      data-facing="West Facing"></polygon>

    <polygon points="502,498,76,498,38,878,66,891,499,887,514,522"
      data-name="103"
      data-apartments="3.5BHK | 2360 Sft"
      data-facing="East Facing"></polygon>

    <polygon points="999,495,599,497,588,875,595,888,1002,885,1011,871"
      data-name="102"
      data-apartments="3.5BHK | 2220 Sft"
      data-facing="East Facing"></polygon>

    <polygon points="1487,490,1094,495,1083,521,1100,882,1534,882,1562,868,1529,584,1498,584,1494,566,1477,576,1473,515"
      data-name="101"
      data-apartments="3.5BHK | 2260 Sft"
      data-facing="East Facing"></polygon>

    <polygon points="728,97,606,97,599,429,601,458,996,454,982,94,975,119,873,118,871,94,835,95,837,119,729,121"
      data-name="105"
      data-apartments="3.5BHK | 2220 Sft"
      data-facing="West Facing"></polygon>

  </svg> -->
    <svg class="overlay" viewBox="0 0 1600 900" preserveAspectRatio="none">
        <!-- ✅ YOUR EXACT 1ST FLOOR COORDINATES CONVERTED - 13 UNITS -->
        <polygon points="386,35,304,35,302,56,256,56,245,35,240,56,205,56,192,35,182,126,192,145,188,183,177,184,170,261,185,283,383,283,397,63" data-name="110" data-apartments="3BHK | 1785 Sft" data-flats="West Facing"></polygon>
        <polygon points="345,355,161,356,160,366,171,380,167,417,154,418,167,432,161,479,150,479,143,548,160,565,346,564,359,373" data-name="109" data-apartments="2BHK | 1250 Sft" data-flats="West Facing"></polygon>
        <polygon points="329,610,199,610,199,622,154,622,139,609,130,689,141,698,136,763,123,764,116,846,133,855,328,852,342,624" data-name="108" data-apartments="3BHK | 1400 Sft" data-flats="West Facing"></polygon>
        <polygon points="635,608,506,609,506,619,454,620,444,619,431,843,442,855,636,852,640,623" data-name="107" data-apartments="3BHK | 1400 Sft" data-flats="East Facing"></polygon>
        <polygon points="640,351,514,354,514,368,486,368,478,355,457,354,447,546,459,563,640,563,645,374" data-name="106" data-apartments="2BHK | 1250 Sft" data-flats="East Facing"></polygon>
        <polygon points="643,33,563,35,561,54,512,54,500,35,498,54,458,53,449,33,440,191,447,215,645,214,647,60" data-name="111" data-apartments="2BHK | 1265 Sft" data-flats="North Facing"></polygon>
        <polygon points="900,34,818,34,818,54,758,54,758,34,756,55,710,54,705,34,701,191,702,215,900,215,903,188" data-name="112" data-apartments="2BHK | 1265 Sft" data-flats="North Facing"></polygon>
        <polygon points="1155,32,1074,32,1069,52,1016,52,1012,32,1006,52,964,52,960,31,955,61,961,213,1159,212,1165,189" data-name="113" data-apartments="2BHK | 1265 Sft" data-flats="North Facing"></polygon>
        <polygon points="1412,32,1331,32,1322,52,1273,52,1271,30,1259,52,1223,52,1218,32,1206,59,1221,279,1419,279,1435,255,1429,179,1415,176,1411,146,1422,119" data-name="101" data-apartments="3BHK | 1785 Sft" data-flats="East Facing"></polygon>
        <polygon points="1445,350,1320,350,1310,365,1265,366,1262,350,1248,370,1264,559,1447,559,1464,541,1457,475,1445,475,1439,434,1452,414" data-name="102" data-apartments="2BHK | 1250 Sft" data-flats="East Facing"></polygon>
        <polygon points="1151,350,967,352,961,374,967,560,1148,562,1160,543" data-name="105" data-apartments="2BHK | 1250 Sft" data-flats="West Facing"></polygon>
        <polygon points="1165,608,1036,608,1030,618,980,620,975,607,968,624,975,850,1173,848,1179,836" data-name="104" data-apartments="3BHK | 1400 Sft" data-flats="West Facing"></polygon>
        <polygon points="1471,605,1343,605,1330,616,1285,617,1282,606,1266,619,1283,849,1481,849,1495,838,1487,757,1471,756,1464,695,1480,681" data-name="103" data-apartments="3BHK | 1400 Sft" data-flats="East Facing"></polygon>
      </svg>
  <!-- Tooltip -->
  <div class="info-box" id="infoBox"></div>

  <!-- Bottom Card -->
  <!-- <div class="project-card">
    <div class="project-title">1st Floor - Krishna Block</div>

    <div class="project-stats">
      <div class="stat-item"><b>5</b><br>Units</div>
      <div class="stat-item"><b>3.5BHK</b><br>Apartments</div>
      <div class="stat-item"><b>2220 - 2360</b><br>Sft</div>
    </div>
  </div> -->
<div class="project-card" id="projectCard">

  <div class="card-header" onclick="toggleCard()">
    <h3 class="card-title" id="floorTitle">1st Floor Layout</h3>
    <button class="toggle-btn" id="toggleBtn">−</button>
  </div>

  <div class="card-content" id="cardContent">

    <div class="project-title" id="floorName">
      1st Floor - Dharma Block
    </div>

    <div class="project-location">
      <span id="floorInfo">1st Floor Layout Details</span>
    </div>

    <div class="project-stats">

      <div class="stat-item">
        <span class="stat-number">13</span>
        <div class="stat-label">Units</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">3 & 2 BHK</span>
        <div class="stat-label">Apartments</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">1250 - 1785</span>
        <div class="stat-label">Sft Range</div>
      </div>

    </div>

  </div>
</div>
</div>

<script>
const infoBox = document.getElementById("infoBox");

document.querySelectorAll("polygon").forEach(poly => {

  // 🔥 HOVER
  poly.addEventListener("mousemove", function(e) {
    const name = this.dataset.name;
    const apt = this.dataset.apartments;
    const facing = this.dataset.flats;

    infoBox.style.display = "block";
    infoBox.style.left = (e.pageX + 15) + "px";
    infoBox.style.top = (e.pageY - 20) + "px";

    infoBox.innerHTML = `
      <div class="tooltip-card">
          <div class="flat-no">${name}</div>
          <div class="flat-info">${apt}</div>
          <div class="flat-facing">${facing}</div>
        </div>
      
    `;
  });

  poly.addEventListener("mouseleave", function() {
    infoBox.style.display = "none";
  });

  // 🔥 CLICK
  poly.addEventListener("click", function () {
    const flat = this.dataset.name;
    window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${flat}`;
  });

});
</script>
<style>
    .info-box {
  position: absolute;
  display: none;
  background: rgba(61,35,20,0.95);
  color: #fff;
  padding: 10px 14px;
  border-radius: 10px;
  border: 2px solid #c7a785;
  font-size: 14px;
  z-index: 9999;
  pointer-events: none;
}

.tooltip-card {
  line-height: 1.4;
}

.flat-no {
  font-size: 20px;
  font-weight: bold;
  color: #e5c9a3;
}

.flat-info {
  font-size: 13px;
}

.flat-facing {
  font-size: 13px;
  color: #ddd;
}
.project-card {
      position: fixed; /* Changed from absolute to fixed */
      bottom: 20px;    /* Bottom of viewport */
      right: 20px;     /* Right of viewport */
      background: linear-gradient(135deg, #2c1810 0%, #1a0f08 100%);
      color: #fff;
      border-radius: 20px;
      width: 400px;    /* Fixed width */
      font-family: 'Roboto';
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
      border: 2px solid #c7a785;
      z-index: 1002;
      overflow: hidden;
      transition: all 0.4s ease;
    }

    .card-header {
      background: linear-gradient(135deg, #c7a785 0%, #b8956f 100%);
      color: #2c1810;
      padding: 3px 10px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .card-header:hover {
      background: linear-gradient(135deg, #d4b893 0%, #c5a27d 100%);
    }

    .card-title {
      font-size: 1.1rem;
      font-weight: bold;
      margin: 0;
    }

    .toggle-btn {
      background: none;
      border: none;
      font-size: 1.5rem;
      color: #2c1810;
      cursor: pointer;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .toggle-btn:hover {
      background: rgba(44, 24, 16, 0.1);
      transform: scale(1.1);
    }

    .card-content {
      padding: 10px;
      transition: all 0.4s ease;
      max-height: 300px;
      opacity: 1;
    }

    .card-content.collapsed {
      max-height: 0;
      padding: 0 2rem;
      opacity: 0;
      overflow: hidden;
    }

    .project-title {
      font-size: 1.4rem;
      font-weight: bold;
      margin-bottom: 0.5rem;
      color: #c7a785;
    }

    .project-location {
      font-size: 1rem;
      margin-bottom: 0.8rem;
      color: #e6d4c1;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .location-icon {
      font-size: 0.9rem;
    }

    .project-tagline {
      font-size: 15px;
      font-style: italic;
      margin-bottom: 0.5rem;
      color: #d4b893;
      font-weight: 500;
    }

    .project-stats {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .stat-item {
      text-align: left;
      padding: 5px 15px;
    }

    .stat-number {
      font-size: 15px;
      font-weight: bold;
      color: #c7a785;
      display: block;
    }

    .stat-label {
      font-size: 15px;
      color: #b8a898;
      margin-top: 0.3rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .stat-divider {
      width: 1px;
      height: 45px;
      background: linear-gradient(to bottom, transparent, #c7a785, transparent);
      opacity: 0.6;
    }

    .card-footer {
      padding: 0 2rem 1.5rem;
      border-top: 1px solid rgba(199, 167, 133, 0.2);
      margin-top: 0.5rem;
      padding-top: 1rem;
    }

    .feature-pills {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
    }

    .pill {
      background: rgba(199, 167, 133, 0.2);
      color: #c7a785;
      padding: 0.3rem 0.8rem;
      border-radius: 15px;
      font-size: 0.75rem;
      border: 1px solid rgba(199, 167, 133, 0.3);
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 768px) {
      
      
      /* âœ… RESPONSIVE PROJECT CARD */
      .project-card {
        bottom: 10px;
        right: 10px;
        left: 10px;  /* Full width on mobile */
        width: auto; /* Auto width on mobile */
      }
      
      .card-content {
        padding: 1.5rem;
      }
      
      .project-stats {
        gap: 1rem;
      }
      
      .stat-number {
        font-size: 1.2rem;
      }
    }

    @media (max-width: 480px) {
      
      
      .project-title {
        font-size: 1.2rem;
      }
      
      .project-stats {
        flex-direction: column;
        gap: 1rem;
      }
      
      .stat-divider {
        width: 100%;
        height: 1px;
        background: linear-gradient(to right, transparent, #c7a785, transparent);
      }

      .card-content {
        padding: 1rem;
      }
    }
</style>
<script type="text/javascript" src="https://ssbuilders.in/Indraprastha.ar/wp-content/themes/builderstheme/js/krishna1stfloordetails.js?ver=1" id="krishna1stfloordetails.js-js"></script>
</body>
</html>