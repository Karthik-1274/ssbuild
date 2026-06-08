<!-- <?php
$block = $_GET['block'] ?? 'krishna';
$type = $block . "typical";
$floor = $_GET['floor'] ?? '2';
?>

<script>
document.querySelectorAll("polygon").forEach(poly => {
  poly.addEventListener("click", function () {
    const flat = this.getAttribute("data-name");

    window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${flat}`;
  });
});
</script> -->

<?php
$block = $_GET['block'] ?? 'bhima';
$type = $block . "typical";
$floor = $_GET['floor'] ?? '2';
?>
<?php
function getOrdinal($num) {
  if ($num == 1) return "st";
  if ($num == 2) return "nd";
  if ($num == 3) return "rd";
  return "th";
}
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo ucfirst($block); ?> - Typical Floor</title>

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

  <!-- 🔥 TYPICAL FLOOR IMAGE -->
  <img src="BhimaAllFloors.png" alt="Typical Floor Plan">

  <!-- 🔥 SVG FLATS -->
  <svg class="overlay" viewBox="0 0 1600 900" preserveAspectRatio="none">
        <polygon points="237,30,184,29,168,8,158,107,139,107,150,132,146,174,131,176,150,206,146,252,163,275,369,272,372,238,383,61,370,33,257,35,243,8" data-name="10" data-apartments="3BHK | 1935 Sft" data-size="2300 Sft" data-flats="West Facing"></polygon>

        <polygon points="355,308,202,309,212,325,157,325,141,308,133,383,110,384,124,403,119,455,103,456,122,479,120,533,136,551,352,550,365,322" data-name="9" data-apartments="3BHK | 1760 Sft" data-size="2200 Sft" data-flats="West Facing"></polygon>

        <polygon points="336,594,178,594,187,607,131,607,113,593,105,679,81,680,95,694,88,759,72,762,95,776,89,844,106,854,205,855,201,885,291,884,295,853,334,854,348,604" data-name="8" data-apartments="3BHK | 1890 Sft" data-size="2300 Sft" data-flats="West Facing"></polygon>

        <polygon points="673,852,575,853,572,883,485,883,486,853,447,853,438,842,452,593,464,605,516,603,513,592,674,592,673,675,697,678,695,760,695,770,674,773" data-name="7" data-apartments="3BHK | 1890 Sft" data-size="2200 Sft" data-flats="East Facing"></polygon>

        <polygon points="702,546,461,547,452,529,465,292,635,293,633,357,704,358,704,449,680,449,678,460,702,461" data-name="6" data-apartments="3BHK | 1440 Sft" data-size="2100 Sft" data-flats="East Facing"></polygon>

        <polygon points="639,34,574,32,568,14,565,35,507,35,499,16,498,54,442,55,433,32,420,253,430,274,639,273,643,61" data-name="11" data-apartments="3BHK | 1875 Sft" data-size="2300 Sft" data-flats="North Facing"></polygon>

        <polygon points="906,32,834,34,835,13,834,35,769,35,766,14,767,52,704,52,700,32,698,249,700,271,912,270,912,247" data-name="12" data-apartments="3BHK | 1875 Sft" data-size="2200 Sft" data-flats="North Facing"></polygon>

        <polygon points="1176,32,1104,32,1102,13,1097,32,1039,34,1036,14,1028,40,1028,52,972,54,970,31,964,59,970,271,1184,271,1192,246" data-name="13" data-apartments="3BHK | 1875 Sft" data-size="2400 Sft" data-flats="North Facing"></polygon>

        <polygon points="1437,31,1306,31,1303,3,1293,24,1238,25,1233,6,1223,32,1238,270,1449,268,1463,247,1457,196,1474,171,1461,170,1454,127,1469,100,1447,102" data-name="1" data-apartments="3BHK | 1935 Sft" data-size="2500 Sft" data-flats="North Facing"></polygon>

        <polygon points="1469,304,1313,304,1305,321,1258,321,1255,304,1242,327,1259,543,1477,542,1491,525,1483,449,1507,451,1493,447,1484,401,1498,378,1476,375" data-name="2" data-apartments="3BHK | 1760 Sft" data-size="2400 Sft" data-flats="East Facing"></polygon>

        <polygon points="1498,590,1337,588,1324,600,1278,600,1276,587,1262,603,1281,851,1322,851,1323,881,1412,881,1415,875,1415,847,1504,848,1525,839,1517,755,1541,754,1525,750,1518,690,1531,675,1505,672" data-name="3" data-apartments="3BHK | 1890 Sft" data-size="2300 Sft" data-flats="East Facing"></polygon>

        <polygon points="1177,838,1162,592,1005,592,1001,602,944,602,941,591,937,602,939,675,922,674,919,687,919,770,941,770,943,849,1046,849,1045,883,1132,882,1132,851,1169,851" data-name="4" data-apartments="3BHK | 1890 Sft" data-size="2200 Sft" data-flats="West Facing"></polygon>

        <polygon points="1146,355,1025,355,1019,375,988,375,987,355,905,358,906,450,930,451,931,460,910,460,906,480,907,545,1146,543,1158,528" data-name="5" data-apartments="3BHK | 1440 Sft" data-size="2100 Sft" data-flats="West Facing"></polygon>
      </svg>
    <div class="info-box" id="infoBox"></div>
    
</div>
<div class="project-card" id="projectCard">

  <div class="card-header" onclick="toggleCard()">
    <h3 class="card-title">
      <?= ucfirst($block) ?> Block
    </h3>
    <button class="toggle-btn" id="toggleBtn">−</button>
  </div>

  <div class="card-content" id="cardContent">

    <div class="project-title">
      <?= $floor ?><?= getOrdinal($floor) ?> Floor Layout Details
    </div>

    <div class="project-stats">

      <div class="stat-item">
        <span class="stat-number">13</span>
        <div class="stat-label">Units</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">3 BHK</span>
        <div class="stat-label">Apartments</div>
      </div>

      <div class="stat-divider"></div>

      <div class="stat-item">
        <span class="stat-number">1440 - 1935</span>
        <div class="stat-label">Sft Range</div>
      </div>

    </div>

  </div>
</div>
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
</style>
<script>
// document.addEventListener("DOMContentLoaded", function () {
//   document.querySelectorAll("polygon").forEach(poly => {
//     poly.addEventListener("click", function () {
//       const flat = this.getAttribute("data-name");

//     //   window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${flat}`;
//     window.location.href = `details.php?type=<?php echo $type; ?>&floor=<?php echo $floor; ?>&unitName=${flat}`;
//     });
//   });
// });
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll("polygon").forEach(poly => {
    poly.addEventListener("click", function () {

      const flat = parseInt(this.getAttribute("data-name"));
      const floor = parseInt("<?php echo $floor; ?>");

      const fullFlatNumber = (floor * 100) + flat;

      window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${fullFlatNumber}`;

    });
  });
});
</script>
<script>
const flatData = {

  1: {
    apt: "3BHK | 1935 Sft",
    facing: "North Facing"
  },

  2: {
    apt: "3BHK | 1760 Sft",
    facing: "East Facing"
  },

  3: {
    apt: "3BHK | 1890 Sft",
    
    facing: "East Facing"
  },

  4: {
    apt: "3BHK | 1890 Sft",
    
    facing: "West Facing"
  },

  5: {
    apt: "3BHK | 1440 Sft",
   
    facing: "West Facing"
  },

  6: {
    apt: "3BHK | 1440 Sft",
   
    facing: "East Facing"
  },

  7: {
    apt: "3BHK | 1890 Sft",
   
    facing: "East Facing"
  },

  8: {
    apt: "3BHK | 1890 Sft",
  
    facing: "West Facing"
  },

  9: {
    apt: "3BHK | 1760 Sft",
   
    facing: "West Facing"
  },

  10: {
    apt: "3BHK | 1935 Sft",
   
    facing: "West Facing"
  },

  11: {
    apt: "3BHK | 1875 Sft",
  
    facing: "North Facing"
  },

  12: {
    apt: "3BHK | 1875 Sft",
    facing: "North Facing"
  },

  13: {
    apt: "3BHK | 1875 Sft",
    facing: "North Facing"
  }

};
document.addEventListener("DOMContentLoaded", function () {

  const infoBox = document.getElementById("infoBox");

  document.querySelectorAll("polygon").forEach(poly => {

    // 🔥 HOVER START
    poly.addEventListener("mousemove", function(e) {

      const baseFlat = parseInt(this.getAttribute("data-name"));
      const floor = parseInt("<?php echo $_GET['floor'] ?? 2; ?>");

      const fullFlat = (floor * 100) + baseFlat;

      const data = flatData[baseFlat];

      infoBox.style.display = "block";
      infoBox.style.left = (e.pageX + 15) + "px";
      infoBox.style.top = (e.pageY - 20) + "px";

      infoBox.innerHTML = `
        <div class="tooltip-card">
          <div class="flat-no">${fullFlat}</div>
          <div class="flat-info">${data.apt}</div>
          <div class="flat-facing">${data.facing}</div>
        </div>
      `;

      // 🔥 highlight polygon
    });

    poly.addEventListener("mouseleave", function() {
      infoBox.style.display = "none";

      this.style.fill = "rgba(255,255,255,0)";
    });

    // 🔥 CLICK (your existing logic)
    poly.addEventListener("click", function () {
      const flat = parseInt(this.getAttribute("data-name"));
      const floor = parseInt("<?php echo $_GET['floor'] ?? 2; ?>");

      const fullFlatNumber = (floor * 100) + flat;

      window.location.href = `details.php?type=<?php echo $type; ?>&unitName=${fullFlatNumber}`;
    });

  });
});
</script>
<script>
function toggleCard() {
  const content = document.getElementById("cardContent");
  const btn = document.getElementById("toggleBtn");

  content.classList.toggle("collapsed");

  btn.innerHTML = content.classList.contains("collapsed") ? "+" : "−";
}
</script>
<style>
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
<!-- <script type="text/javascript" src="https://ssbuilders.in/Indraprastha.ar/wp-content/themes/builderstheme/js/krishnatypicalfloordetails.js?ver=1" id="krishnatypicalfloordetails.js-js"></script> -->
</body>
</html>